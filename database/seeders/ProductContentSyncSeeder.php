<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductContentSyncSeeder extends Seeder
{
    private const CSV_PATH = __DIR__ . '/data/product_content_138_16400.csv';

    private const BATCH_SIZE = 500;

    private const UPDATE_COLUMNS = [
        'description',
        'short_description',
        'specifications',
        'warning',
        'meta_title',
        'meta_keyword',
        'meta_description',
    ];

    public function run()
    {
        if (! file_exists(self::CSV_PATH)) {
            $this->command->error('Data file not found: ' . self::CSV_PATH);

            return;
        }

        $handle = fopen(self::CSV_PATH, 'r');

        $header = fgetcsv($handle);

        if ($header === false || $header !== array_merge(['id'], self::UPDATE_COLUMNS)) {
            fclose($handle);
            $this->command->error('Invalid data file header.');

            return;
        }

        $batch = [];
        $updated = 0;
        $missing = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== 8) {
                continue;
            }

            $batch[$row[0]] = [
                'description' => $row[1],
                'short_description' => $row[2],
                'specifications' => $row[3],
                'warning' => $row[4],
                'meta_title' => $row[5],
                'meta_keyword' => $row[6],
                'meta_description' => $row[7],
            ];

            if (count($batch) >= self::BATCH_SIZE) {
                [$count, $missed] = $this->flush($batch);
                $updated += $count;
                $missing += $missed;
                $batch = [];
            }
        }

        if ($batch !== []) {
            [$count, $missed] = $this->flush($batch);
            $updated += $count;
            $missing += $missed;
        }

        fclose($handle);

        $this->command->info("Updated product content for {$updated} products.");
        $this->command->warn("Skipped {$missing} ids not found in the products table.");
    }

    private function flush(array $batch): array
    {
        $ids = array_keys($batch);

        $existingIds = DB::table('products')
            ->whereIn('id', $ids)
            ->pluck('id')
            ->all();

        if ($existingIds === []) {
            return [0, count($ids)];
        }

        $existing = array_intersect_key($batch, array_flip($existingIds));

        foreach (self::UPDATE_COLUMNS as $column) {
            $clauses = '';
            $bindings = [];

            foreach ($existing as $id => $row) {
                $clauses .= ' WHEN ? THEN ?';
                $bindings[] = $id;
                $bindings[] = $row[$column];
            }

            $placeholders = implode(',', array_fill(0, count($existing), '?'));

            DB::update(
                "UPDATE products SET {$column} = CASE id{$clauses} END WHERE id IN ({$placeholders})",
                [...$bindings, ...array_keys($existing)]
            );
        }

        return [count($existing), count($ids) - count($existing)];
    }
}