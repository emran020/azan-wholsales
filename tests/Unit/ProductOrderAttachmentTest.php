<?php

namespace Tests\Unit;

use App\Models\File;
use App\Models\ProductOrder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductOrderAttachmentTest extends TestCase
{
    public function test_attachment_url_returns_url_from_eager_loaded_file(): void
    {
        Storage::fake('s3');

        $order = new ProductOrder();
        $order->id = 100;
        $order->attachment = 'orders/100/attachment/old_key.jpg';

        $file = new File();
        $file->id = 1;
        $file->entity_type = ProductOrder::class;
        $file->entity_id = 100;
        $file->entity_field = 'attachment';
        $file->disk = 's3';
        $file->s3_key = 'staging/orders/100/attachment/file.jpg';

        $order->setRelation('files', new Collection([$file]));

        $this->assertNotNull($order->attachment_url);
        $this->assertStringContainsString('staging/orders/100/attachment/file.jpg', $order->attachment_url);
    }

    public function test_attachment_url_falls_back_to_attachment_column(): void
    {
        Storage::fake('s3');

        $order = new ProductOrder();
        $order->id = 101;
        $order->attachment = 'staging/orders/101/attachment/fallback.jpg';
        $order->setRelation('files', new Collection([]));

        $this->assertNotNull($order->attachment_url);
        $this->assertStringContainsString('staging/orders/101/attachment/fallback.jpg', $order->attachment_url);
    }

    public function test_attachment_url_returns_null_when_no_file_or_attachment(): void
    {
        $order = new ProductOrder();
        $order->id = 102;
        $order->attachment = null;
        $order->setRelation('files', new Collection([]));

        $this->assertNull($order->attachment_url);
    }
}
