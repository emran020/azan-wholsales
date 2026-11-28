<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Contracts\FileManagerServiceInterface;
use App\Contracts\S3UploadServiceInterface;
use App\Models\File;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class MigrateProductDocumentsToS3 extends Command
{
    protected $signature = 'products:migrate-documents-to-s3
        {--product-id=* : Only migrate one or more product IDs}
        {--source=column : Migration source: "column" (products table column) or "images" (product_images table)}
        {--column=manual : products table column to read from (used when --source=column)}
        {--field=manual : files.entity_field value to save as}
        {--limit= : Maximum number of records to scan}
        {--dry-run : Preview work without writing anything}
        {--force : Required to actually upload/import}
        {--replace : Delete existing files records before re-importing}
        {--delete-local : Delete local file after successful S3 upload}';

    protected $description = 'Migrate legacy product files and images to S3 and the files table.';

    private FileManagerServiceInterface $fileManager;
    private S3UploadServiceInterface $uploader;

    private array $stats = [
        'scanned'          => 0,
        'uploaded'         => 0,
        'imported_s3'      => 0,
        'skipped_existing' => 0,
        'missing'          => 0,
        'failed'           => 0,
        'dry_run_ready'    => 0,
    ];

    public function handle(FileManagerServiceInterface $fileManager, S3UploadServiceInterface $storage): int
    {
        $this->fileManager = $fileManager;
        $this->uploader    = $storage;

        $dryRun = (bool) $this->option('dry-run') || ! (bool) $this->option('force');

        if ($dryRun) {
            $this->warn('Dry-run mode: no files will be uploaded/imported. Use --force to execute.');
        }

        if ($this->option('source') === 'images') {
            $this->migrateFromImagesTable($dryRun);
        } else {
            $this->migrateFromColumn($dryRun);
        }

        $this->newLine();
        $this->table(
            ['Metric', 'Count'],
            collect($this->stats)->map(fn ($v, $k) => [$k, $v])->all()
        );

        return $this->stats['failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }

    // ─── SOURCE: product_images table ────────────────────────────────────────

    private function migrateFromImagesTable(bool $dryRun): void
    {
        $field       = 'image';
        $replace     = (bool) $this->option('replace');
        $deleteLocal = (bool) $this->option('delete-local');
        $productIds  = array_filter((array) $this->option('product-id'));

        $this->info("Scanning product_images table → uploading 3 formats (image, large_image, image_thumb) per image row with is_default and sort_order.");

        $productIdsQuery = DB::table('product_images')
            ->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->whereNotNull('image')->where('image', '!=', '');
                })->orWhere(function ($sub) {
                    $sub->whereNotNull('large_image')->where('large_image', '!=', '');
                })->orWhere(function ($sub) {
                    $sub->whereNotNull('image_thumb')->where('image_thumb', '!=', '');
                });
            })
            ->select('product_id')
            ->distinct();

        if ($productIds !== []) {
            $productIdsQuery->whereIn('product_id', $productIds);
        }

        if ($this->option('limit') !== null) {
            $productIdsQuery->limit((int) $this->option('limit'));
        }

        $productIdsQuery->orderBy('product_id')->chunk(50, function ($chunk) use ($field, $dryRun, $replace, $deleteLocal): void {
            foreach ($chunk as $pRecord) {
                $product = Product::find($pRecord->product_id);

                if (! $product instanceof Product) {
                    $this->stats['missing']++;
                    $this->warn("MISSING-PRODUCT  product_id={$pRecord->product_id} (deleted or not found)");
                    continue;
                }

                $rows = DB::table('product_images')
                    ->where('product_id', $product->id)
                    ->where(function ($q) {
                        $q->where(function ($sub) {
                            $sub->whereNotNull('image')->where('image', '!=', '');
                        })->orWhere(function ($sub) {
                            $sub->whereNotNull('large_image')->where('large_image', '!=', '');
                        })->orWhere(function ($sub) {
                            $sub->whereNotNull('image_thumb')->where('image_thumb', '!=', '');
                        });
                    })
                    ->orderByRaw('is_default DESC, priority ASC, id ASC')
                    ->get();

                if ($rows->isEmpty()) {
                    continue;
                }

                if ($replace && ! $dryRun) {
                    File::query()
                        ->where('entity_type', $product->getMorphClass())
                        ->where('entity_id', $product->getKey())
                        ->where('entity_field', $field)
                        ->delete();
                }

                $hasDefault = $rows->contains(fn ($r) => (int) ($r->is_default ?? 0) === 1);

                foreach ($rows as $index => $row) {
                    $sortOrder = $index;
                    $isDefault = ((int) ($row->is_default ?? 0) === 1) || (! $hasDefault && $index === 0);

                    foreach (['image', 'large_image', 'image_thumb'] as $format) {
                        $legacyPath = trim((string) ($row->$format ?? ''));

                        if ($legacyPath === '') {
                            continue;
                        }

                        $this->stats['scanned']++;

                        if (! $replace && $this->formatAlreadyMigrated($product, $field, $sortOrder, $format)) {
                            $this->stats['skipped_existing']++;
                            $this->line("SKIP  product={$product->id}  sort={$sortOrder}  format={$format}  {$legacyPath}");
                            continue;
                        }

                        if ($this->isUrl($legacyPath)) {
                            $this->migrateUrlValue($product, $field, $legacyPath, $dryRun, $replace, $sortOrder, $format, $isDefault);
                            continue;
                        }

                        $localPath = $this->resolveImageLocalPath($legacyPath);

                        if ($localPath === null) {
                            $this->stats['missing']++;
                            $this->warn("MISSING  product={$product->id}  row_id={$row->id}  sort={$sortOrder}  format={$format}  path={$legacyPath}");
                            continue;
                        }

                        if ($dryRun) {
                            $this->stats['dry_run_ready']++;
                            $this->line("READY  product={$product->id}  sort={$sortOrder}  is_default=" . ($isDefault ? '1' : '0') . "  format={$format}  {$localPath}");
                            continue;
                        }

                        try {
                            $uploadedFile = new UploadedFile(
                                $localPath,
                                basename($localPath),
                                mime_content_type($localPath) ?: null,
                                null,
                                true
                            );

                            // Folder: staging/public/products/{id}/gallery
                            $folder     = $this->resolveFolder($product, $field);
                            $disk       = (string) config('file-manager.default_disk', 's3');
                            $visibility = (string) config('file-manager.default_visibility', 'private');

                            $metadata = $this->uploader->upload($uploadedFile, $folder, $disk, $visibility);

                            File::query()->create([
                                'entity_type'  => $product->getMorphClass(),
                                'entity_id'    => $product->getKey(),
                                'entity_field' => $field,
                                'file_format'  => $format,
                                'sort_order'   => $sortOrder,
                                'is_default'   => $isDefault ? 1 : 0,
                                ...$metadata,
                            ]);

                            if ($deleteLocal) {
                                @unlink($localPath);
                            }

                            $this->stats['uploaded']++;
                            $this->info("UPLOADED  product={$product->id}  sort={$sortOrder}  is_default=" . ($isDefault ? '1' : '0') . "  format={$format}  {$localPath}");

                        } catch (Throwable $e) {
                            $this->stats['failed']++;
                            $this->error("FAILED  product={$product->id}  sort={$sortOrder}  format={$format}  {$legacyPath}  ({$e->getMessage()})");
                        }
                    }
                }
            }
        });
    }

    private function formatAlreadyMigrated(Product $product, string $field, int $sortOrder, string $format): bool
    {
        return File::query()
            ->where('entity_type', $product->getMorphClass())
            ->where('entity_id', $product->getKey())
            ->where('entity_field', $field)
            ->where('sort_order', $sortOrder)
            ->where('file_format', $format)
            ->exists();
    }

    /**
     * product_images.image stores paths like "storage/images/product/normal--xxx.jpg".
     * Try known local disk locations.
     */
    private function resolveImageLocalPath(string $legacyPath): ?string
    {
        $path     = parse_url($legacyPath, PHP_URL_PATH) ?: $legacyPath;
        $path     = ltrim(rawurldecode((string) $path), '/');
        $path     = str_replace(['//', '\\'], '/', $path);
        $fileName = basename($path);
        $storageRelative = (string) preg_replace('#^storage/#', '', $path);
        $imagesRelative  = (string) preg_replace('#^(storage/)?images/#', '', $path);

        $candidates = array_values(array_unique(array_filter([
            base_path($path),
            public_path($path),
            public_path('storage/' . $path),
            public_path('storage/' . $storageRelative),
            public_path('storage/images/' . $fileName),
            public_path('storage/images/product/' . $fileName),
            public_path('images/' . $fileName),
            public_path('images/product/' . $fileName),
            public_path($fileName),
            storage_path('app/public/' . $path),
            storage_path('app/public/' . $storageRelative),
            storage_path('app/public/images/' . $imagesRelative),
            storage_path('app/public/images/' . $fileName),
            storage_path('app/public/images/product/' . $fileName),
            storage_path('app/public/product/' . $fileName),
            storage_path('app/public/' . $fileName),
            storage_path('app/' . $fileName),
        ])));

        foreach ($candidates as $candidate) {
            if (is_file($candidate) && is_readable($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    // ─── SOURCE: products table column ───────────────────────────────────────

    private function migrateFromColumn(bool $dryRun): void
    {
        $column      = (string) $this->option('column');
        $field       = (string) $this->option('field');
        $replace     = (bool) $this->option('replace');
        $deleteLocal = (bool) $this->option('delete-local');
        $productIds  = array_filter((array) $this->option('product-id'));

        $this->info("Scanning products table. column={$column}, field={$field}");

        $query = Product::query()
            ->whereNotNull($column)
            ->where($column, '!=', '')
            ->orderBy('id');

        if ($productIds !== []) {
            $query->whereIn('id', $productIds);
        }

        if ($this->option('limit') !== null) {
            $query->limit((int) $this->option('limit'));
        }

        $query->chunkById(100, function ($products) use ($column, $field, $dryRun, $replace, $deleteLocal): void {
            foreach ($products as $product) {
                $this->stats['scanned']++;
                $legacyValue = trim((string) $product->{$column});

                if ($legacyValue === '') {
                    continue;
                }

                if (! $replace && $this->hasExistingFileRecord($product, $field)) {
                    $this->stats['skipped_existing']++;
                    $this->line("SKIP  product={$product->id}: files record already exists.");
                    continue;
                }

                if ($this->isUrl($legacyValue)) {
                    $this->migrateUrlValue($product, $field, $legacyValue, $dryRun, $replace);
                    continue;
                }

                $localPath = $this->resolveLocalPath($legacyValue, $column);

                if ($localPath === null) {
                    $this->stats['missing']++;
                    $this->warn("MISSING  product={$product->id}: {$legacyValue}");
                    continue;
                }

                if ($dryRun) {
                    $this->stats['dry_run_ready']++;
                    $this->line("READY  product={$product->id}: {$localPath}");
                    continue;
                }

                try {
                    $uploadedFile = new UploadedFile(
                        $localPath,
                        basename($localPath),
                        mime_content_type($localPath) ?: null,
                        null,
                        true
                    );

                    if ($replace) {
                        $this->fileManager->deleteFiles($product, $field);
                    }

                    $metadata = $this->uploader->upload(
                        $uploadedFile,
                        $this->resolveFolder($product, $field),
                        (string) config('file-manager.default_disk', 's3'),
                        (string) config('file-manager.default_visibility', 'private')
                    );

                    File::query()->create([
                        'entity_type'  => $product->getMorphClass(),
                        'entity_id'    => $product->getKey(),
                        'entity_field' => $field,
                        'file_format'  => $this->defaultFileFormat($product, $field),
                        'sort_order'   => $this->nextSortOrder($product, $field),
                        ...$metadata,
                    ]);

                    if ($deleteLocal) {
                        @unlink($localPath);
                    }

                    $this->stats['uploaded']++;
                    $this->info("UPLOADED  product={$product->id}: {$legacyValue}");

                } catch (Throwable $e) {
                    $this->stats['failed']++;
                    $this->error("FAILED  product={$product->id}: {$legacyValue}  ({$e->getMessage()})");
                }
            }
        });
    }

    // ─── Shared helpers ───────────────────────────────────────────────────────

    private function hasExistingFileRecord(Product $product, string $field): bool
    {
        return File::query()
            ->where('entity_type', $product->getMorphClass())
            ->where('entity_id', $product->getKey())
            ->where('entity_field', $field)
            ->exists();
    }

    private function migrateUrlValue(
        Product $product,
        string $field,
        string $url,
        bool $dryRun,
        bool $replace,
        int $sortOrder = 0,
        ?string $format = null,
        bool $isDefault = false
    ): void {
        $key = $this->s3KeyFromUrl($url);

        if ($key === null) {
            $this->stats['missing']++;
            $this->warn("SKIP-URL  product={$product->id}: URL is not from configured S3 bucket.");
            return;
        }

        if (! Storage::disk('s3')->exists($key)) {
            $this->stats['missing']++;
            $this->warn("MISSING-S3  product={$product->id}: {$key}");
            return;
        }

        if ($dryRun) {
            $this->stats['dry_run_ready']++;
            $this->line("READY-S3  product={$product->id}  sort={$sortOrder}  format={$format}: {$key}");
            return;
        }

        try {
            if ($replace) {
                $this->fileManager->deleteFiles($product, $field);
            }

            File::query()->firstOrCreate(
                [
                    'entity_type'  => $product->getMorphClass(),
                    'entity_id'    => $product->getKey(),
                    'entity_field' => $field,
                    'file_format'  => $format ?? $this->defaultFileFormat($product, $field),
                    'sort_order'   => $sortOrder,
                ],
                [
                    'file_name'   => basename($key),
                    's3_key'      => $key,
                    'mime_type'   => $this->mimeTypeFromExtension(pathinfo($key, PATHINFO_EXTENSION)),
                    'file_size'   => Storage::disk('s3')->size($key),
                    'disk'        => 's3',
                    'is_default'  => $isDefault ? 1 : 0,
                ]
            );

            $this->stats['imported_s3']++;
            $this->info("IMPORTED-S3  product={$product->id}  sort={$sortOrder}  format={$format}: {$key}");

        } catch (Throwable $e) {
            $this->stats['failed']++;
            $this->error("FAILED-S3  product={$product->id}: {$key}  ({$e->getMessage()})");
        }
    }

    private function s3KeyFromUrl(string $url): ?string
    {
        $path = parse_url($url, PHP_URL_PATH);

        if (! is_string($path) || $path === '') {
            return null;
        }

        $host   = parse_url($url, PHP_URL_HOST);
        $bucket = (string) config('filesystems.disks.s3.bucket');

        if (is_string($host) && $host !== '' && ! str_contains($host, $bucket)) {
            return null;
        }

        return ltrim(rawurldecode($path), '/');
    }

    private function isUrl(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    private function resolveLocalPath(string $legacyValue, string $column): ?string
    {
        $path     = parse_url($legacyValue, PHP_URL_PATH) ?: $legacyValue;
        $path     = ltrim(rawurldecode((string) $path), '/');
        $fileName = basename($path);

        $candidates = array_values(array_unique(array_filter([
            base_path($path),
            public_path($path),
            public_path('storage/' . $path),
            storage_path('app/public/' . $path),
            storage_path('app/public/' . $column . '/' . $fileName),
            storage_path('app/public/files/' . $fileName),
            storage_path('app/public/images/' . $fileName),
            public_path('storage/' . $column . '/' . $fileName),
            public_path('storage/files/' . $fileName),
            public_path('storage/images/' . $fileName),
            public_path('images/' . $fileName),
        ])));

        foreach ($candidates as $candidate) {
            if (is_file($candidate) && is_readable($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Resolves the S3 upload folder using Product::$uploadFields — same logic as HasS3Upload/FileManagerService.
     * Example for 'image' field: staging/public/products/15030/gallery
     */
    private function resolveFolder(Product $product, string $field): string
    {
        $fields = method_exists($product, 'getUploadFields') ? $product->getUploadFields() : [];
        $folder = (string) ($fields[$field]['folder'] ?? "private/products/{id}/{$field}");

        $folder = strtr($folder, [
            '{id}'    => (string) $product->getKey(),
            '{model}' => Str::kebab(class_basename($product)),
            '{table}' => $product->getTable(),
        ]);

        $basePath = $this->normalizePath((string) config('file-manager.base_path', ''));
        $folder   = $this->normalizePath($folder);

        return $basePath === '' ? $folder : $basePath . '/' . $folder;
    }

    private function nextSortOrder(Product $product, string $field): int
    {
        $maxSortOrder = File::query()
            ->where('entity_type', $product->getMorphClass())
            ->where('entity_id', $product->getKey())
            ->where('entity_field', $field)
            ->max('sort_order');

        return $maxSortOrder === null ? 0 : ((int) $maxSortOrder + 1);
    }

    /**
     * Mirrors FileManagerService::defaultFormat() — fields configured with
     * `variants` (image/feature_image) store 4 rows per logical upload, and
     * getFiles()/getFile() default to the "image" format. Legacy imports
     * must tag the same format or they become invisible to that default.
     */
    private function defaultFileFormat(Product $product, string $field): ?string
    {
        $fields = method_exists($product, 'getUploadFields') ? $product->getUploadFields() : [];
        $variants = $fields[$field]['variants'] ?? null;

        return is_array($variants) && $variants !== [] ? 'image' : null;
    }

    private function mimeTypeFromExtension(string $ext): ?string
    {
        return match (strtolower($ext)) {
            'jpg', 'jpeg', 'jfif' => 'image/jpeg',
            'png'                  => 'image/png',
            'gif'                  => 'image/gif',
            'webp'                 => 'image/webp',
            'pdf'                  => 'application/pdf',
            'doc'                  => 'application/msword',
            'docx'                 => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls'                  => 'application/vnd.ms-excel',
            'xlsx'                 => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            default                => null,
        };
    }

    private function normalizePath(string $path): string
    {
        return trim(str_replace('\\', '/', $path), '/');
    }
}
