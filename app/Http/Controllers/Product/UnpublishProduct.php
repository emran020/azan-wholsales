<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ActivityLog\RecordActivityLog;
use App\Services\MeilisearchProductService;
use App\Traits\RecordsProductActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UnpublishProduct extends Controller
{
    use RecordsProductActivity;

    private readonly ?RecordActivityLog $recordActivity;

    public function __construct(?RecordActivityLog $recordActivity = null)
    {
        $this->recordActivity = $this->resolveRecordActivity($recordActivity);
    }

    public function __invoke(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $oldStatus = (int) $product->status;

        $product->update([
            'status'     => 0,
            'updated_by' => Auth::id(),
        ]);
        app(MeilisearchProductService::class)->indexProduct($product);
        $this->recordProductStatusChanged($product, 'status', $oldStatus, 0);

        return redirect()->back()->with('success', 'Product Unpublished successfully!');
    }
}
