<?php

namespace App\Traits;

use App\Models\File as ManagedFile;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait ManagesProductS3Uploads
{
    protected function uniqueProductSlug(?string $slug, ?string $name, ?int $ignoreProductId = null, ?string $sku = null): string
    {
        $baseSlug = Str::slug($slug ?: $name ?: $sku ?: 'product');

        if ($baseSlug === '') {
            $baseSlug = 'product';
        }

        $candidate = $baseSlug;
        $counter = 2;

        while ($this->productSlugExists($candidate, $ignoreProductId)) {
            $candidate = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $candidate;
    }

    private function productSlugExists(string $slug, ?int $ignoreProductId = null): bool
    {
        $query = Product::withTrashed()->where('slug', $slug);

        if ($ignoreProductId !== null) {
            $query->whereKeyNot($ignoreProductId);
        }

        return $query->exists();
    }

    protected function isS3FileDeleteRequest(Request $request): bool
    {
        return $request->filled('file_id') || Str::startsWith((string) $request->id, 's3:');
    }

    /**
     * Deletes the requested image plus its sibling format variants (same
     * entity/field/sort_order) so removing one gallery photo cleans up all
     * 4 generated sizes (image, large_image, image_thumb, image_thumb2)
     * instead of leaving 3 of them orphaned in S3 and the files table.
     */
    protected function deleteProductS3Image(Request $request): ManagedFile
    {
        $fileId = $request->filled('file_id')
            ? (int) $request->file_id
            : (int) Str::after((string) $request->id, 's3:');

        $file = ManagedFile::where('entity_type', (new Product())->getMorphClass())
            ->where('entity_field', 'image')
            ->findOrFail($fileId);

        $siblings = ManagedFile::where('entity_type', $file->entity_type)
            ->where('entity_id', $file->entity_id)
            ->where('entity_field', $file->entity_field)
            ->where('sort_order', $file->sort_order)
            ->get();

        $defaultDisk = (string) config('file-manager.default_disk', 'public');

        foreach ($siblings as $sibling) {
            $disk = (! empty($sibling->disk) && $sibling->disk !== 's3' && is_array(config("filesystems.disks.{$sibling->disk}")))
                ? (string) $sibling->disk
                : $defaultDisk;

            Storage::disk($disk)->delete($sibling->s3_key);
            $sibling->delete();
        }

        return $file;
    }
}
