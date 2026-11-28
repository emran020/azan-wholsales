<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private string $s3BaseUrl = 'https://azan-assets-173744235638-ap-southeast-1-an.s3.ap-southeast-1.amazonaws.com/';

    public function up(): void
    {
        // Migrate products whose manual column holds an S3 URL (old or new format).
        // Local filenames are skipped — they require a separate S3 upload job.
        DB::statement("
            INSERT INTO files (entity_type, entity_id, entity_field, disk, s3_key, file_name, mime_type, file_size, sort_order, created_at, updated_at)
            SELECT
                'App\\\\Models\\\\Product'                          AS entity_type,
                p.id                                                AS entity_id,
                'manual'                                            AS entity_field,
                's3'                                                AS disk,
                REPLACE(p.manual, '{$this->s3BaseUrl}', '')        AS s3_key,
                SUBSTRING_INDEX(p.manual, '/', -1)                 AS file_name,
                CASE
                    WHEN p.manual LIKE '%.pdf'  THEN 'application/pdf'
                    WHEN p.manual LIKE '%.doc'  THEN 'application/msword'
                    WHEN p.manual LIKE '%.docx' THEN 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                    ELSE 'application/octet-stream'
                END                                                 AS mime_type,
                0                                                   AS file_size,
                0                                                   AS sort_order,
                NOW()                                               AS created_at,
                NOW()                                               AS updated_at
            FROM products p
            WHERE p.manual LIKE 'http%'
              AND NOT EXISTS (
                  SELECT 1 FROM files f
                  WHERE f.entity_type   = 'App\\\\Models\\\\Product'
                    AND f.entity_id     = p.id
                    AND f.entity_field  = 'manual'
                    AND f.disk          = 's3'
              )
        ");
    }

    public function down(): void
    {
        DB::statement("
            DELETE f FROM files f
            INNER JOIN products p
                ON f.entity_type  = 'App\\\\Models\\\\Product'
               AND f.entity_id    = p.id
               AND f.entity_field = 'manual'
               AND f.disk         = 's3'
               AND p.manual       LIKE 'http%'
        ");
    }
};
