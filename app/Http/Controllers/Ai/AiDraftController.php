<?php

declare(strict_types=1);

namespace App\Http\Controllers\Ai;

use App\Http\Controllers\Controller;
use App\Jobs\Ai\GenerateProductText;
use App\Repositories\Contracts\AiDraftRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class AiDraftController extends Controller
{
    /** field => the skill that writes it */
    private const FIELD_SKILLS = [
        'short_description' => 'product.short_description',
    ];

    public function __construct(private readonly AiDraftRepositoryInterface $drafts) {}

    public function index(Request $request): View
    {
        return view('admin.pages.ai.drafts.index', [
            'drafts' => $this->drafts->paginated(['status' => $request->query('status', 'pending')]),
            'status' => (string) $request->query('status', 'pending'),
            'pendingCount' => $this->drafts->pendingCount(),
        ]);
    }

    /** Queues a generation; the draft appears on this screen when it finishes. */
    public function generateForProduct(Request $request, int $productId): RedirectResponse
    {
        abort_unless($request->user()->can('ai-text-generate'), 403);

        $validated = $request->validate([
            'field' => ['required', 'string', 'in:'.implode(',', array_keys(self::FIELD_SKILLS))],
        ]);

        GenerateProductText::dispatch(
            $productId,
            $validated['field'],
            self::FIELD_SKILLS[$validated['field']],
            $request->user()->id,
        )->onQueue(config('ai.queue'));

        return back()->with('success', 'Queued. The draft will appear under AI → Drafts for review.');
    }

    public function approve(Request $request, int $id): RedirectResponse
    {
        abort_unless($request->user()->can('ai-text-approve'), 403);

        try {
            $draft = $this->drafts->approve($id, $request->user()->id);
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Applied to {$draft->field} on record #{$draft->subject_id}.");
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        abort_unless($request->user()->can('ai-text-approve'), 403);

        $validated = $request->validate(['note' => ['nullable', 'string', 'max:500']]);

        $this->drafts->reject($id, $request->user()->id, $validated['note'] ?? null);

        return back()->with('success', 'Draft rejected.');
    }
}
