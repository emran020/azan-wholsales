<?php

declare(strict_types=1);

namespace App\Jobs\Ai;

use App\Actions\Ai\RunSkill;
use App\Models\Ai\AiRequest;
use App\Models\Product;
use App\Repositories\Contracts\AiDraftRepositoryInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Queued because a model call takes seconds to minutes, which is far too long
 * to hold a web request open.
 */
class GenerateProductText implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public int $timeout = 300;

    public function __construct(
        private readonly int $productId,
        private readonly string $field,
        private readonly string $skillKey,
        private readonly ?int $requestedBy = null,
    ) {}

    public function handle(RunSkill $runSkill, AiDraftRepositoryInterface $drafts): void
    {
        $product = Product::find($this->productId);

        if ($product === null) {
            return;
        }

        $result = $runSkill->handle($this->skillKey, $this->promptFor($product), [
            'user_id' => $this->requestedBy,
            'subject_type' => Product::class,
            'subject_id' => $product->id,
        ]);

        $drafts->create([
            'subject_type' => Product::class,
            'subject_id' => $product->id,
            'field' => $this->field,
            'content' => $result->isSuccess()
                ? ($this->skillKey === 'product.description'
                    ? app(\App\Services\Ai\ProductDescriptionFormatter::class)->format($result->text)
                    : trim($result->text))
                : null,
            'status' => $result->isSuccess() ? 'pending' : 'failed',
            'skill_key' => $this->skillKey,
            'ai_request_id' => AiRequest::latest('id')->value('id'),
            'generated_by' => $this->requestedBy,
            'note' => $result->isSuccess() ? null : $result->errorMessage,
        ]);
    }

    /**
     * Only facts already on the record go into the prompt. The model is told
     * not to invent anything, and giving it nothing to invent from is the
     * other half of that.
     */
    private function promptFor(Product $product): string
    {
        $facts = app(\App\Services\Ai\ProductTextFacts::class);
        return $facts->toPrompt($facts->forProduct($product));
    }
}
