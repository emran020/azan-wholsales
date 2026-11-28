<?php

declare(strict_types=1);

namespace App\Http\Controllers\Ai;

use App\Actions\Ai\RunSkill;
use App\Http\Controllers\Controller;
use App\Models\Generic;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Inline generation for an editor who is looking at the form.
 *
 * This runs in the request rather than on the queue: the person clicked a
 * button and is waiting, and the text lands in the field for them to read
 * and edit before they save. That review is the human-in-the-loop step, so
 * inline generation does not create a draft — the separate approve gate
 * exists for bulk runs, where nobody is watching.
 */
class AiTextController extends Controller
{
    /**
     * subject => field => skill.
     *
     * specifications and warning are here now, but they are not the same kind
     * of task as marketing copy and are not treated as such: their skills may
     * only restate recorded facts, every generation is shown in a review
     * dialog before it can reach the field, and the generic clinical fields
     * (overview, quick tips, safety advices, Q&A) still have no skill at all.
     */
    private const SUBJECT_FIELDS = [
        'product' => [
            'description' => 'product.description',
            'short_description' => 'product.short_description',
            'specifications' => 'product.specifications',
            'warning' => 'product.warning',
        ],
        'generic' => [
            'brief_description' => 'generic.brief_description',
        ],
    ];

    /**
     * Fields whose whole value is the facts already on the record. Asking for
     * specifications from a name alone produces invention, so these refuse
     * before spending anything when the record carries nothing to restate.
     */
    private const FACT_BOUND_FIELDS = ['specifications'];

    /**
     * Facts that exist to steer a skill rather than to be read.
     *
     * "Is medicine" tells the warning skill which rule set applies; handed to
     * the specifications skill it came back as a line reading
     * "Is medicine: no" on the storefront.
     *
     * @var array<string, list<string>>
     */
    private const FIELD_ONLY_FACTS = [
        'Is medicine' => ['warning', 'description', 'short_description'],
        // Handing the specifications skill its own previous output invites it
        // to reformat rather than restate, and to treat a past guess as fact.
        'Recorded specifications' => ['description', 'short_description', 'warning'],
        'Meta title' => ['description', 'short_description'],
        'Meta description' => ['description', 'short_description'],
    ];

    /**
     * Labels the edit form may supply for a record that is not saved yet.
     *
     * They mirror what productFacts() builds, so a product reads the same to
     * a skill either way. "Is medicine" is deliberately absent: it is derived
     * from the record and steers the warning skill, so the browser does not
     * get to assert it.
     *
     * @var list<string>
     */
    private const CONTEXT_LABELS = [
        'Name', 'SKU', 'Brand', 'Category', 'Unit', 'Packaging', 'Pack size', 'Box size',
        'Strength', 'Weight', 'Dimensions', 'Dosage form', 'Generic',
        'Country of manufacture', 'Manufacturer part number', 'Colour', 'Size',
        'Recorded specifications',
        'Meta title', 'Meta description',
    ];

    /** @var array<string, class-string<Model>> */
    private const SUBJECT_MODELS = [
        'product' => Product::class,
        'generic' => Generic::class,
    ];

    public function __invoke(Request $request, RunSkill $runSkill): JsonResponse
    {
        abort_unless($request->user()->can('ai-text-generate'), 403);

        $validated = $request->validate([
            'subject' => ['required', 'string', 'in:'.implode(',', array_keys(self::SUBJECT_FIELDS))],
            'field' => ['required', 'string'],
            'subject_id' => ['nullable', 'integer'],
            // Sent when the record has not been saved yet, so the form's own
            // values are all there is to describe.
            'context' => ['nullable', 'array'],
            'context.*' => ['nullable', 'string', 'max:8000'],
        ]);

        $skillKey = self::SUBJECT_FIELDS[$validated['subject']][$validated['field']] ?? null;

        if ($skillKey === null) {
            return $this->fail("No AI skill is configured for {$validated['subject']}.{$validated['field']}.");
        }

        $facts = $this->pruneFacts($this->factsFor($validated), $validated['field']);

        if (blank($facts['Name'] ?? null)) {
            return $this->fail('Fill in at least the name first — there is nothing to describe yet.');
        }

        // Everything except Name and the yes/no flags the form always sets.
        $substance = array_diff_key($facts, array_flip(['Name', 'Is medicine']));

        if (in_array($validated['field'], self::FACT_BOUND_FIELDS, true) && $substance === []) {
            return $this->fail(
                'Save the product first, with its pack size, weight, unit or dimensions filled in. '
                .'There is nothing on record to write specifications from, and the model must not invent them.'
            );
        }

        $result = $runSkill->handle($skillKey, $this->toPrompt($facts), [
            'user_id' => $request->user()->id,
            'subject_type' => self::SUBJECT_MODELS[$validated['subject']],
            'subject_id' => $validated['subject_id'] ?? null,
        ]);

        if (! $result->isSuccess()) {
            return $this->fail($this->readableError($result->errorCode, $result->errorMessage));
        }

        $text = $skillKey === 'product.description'
            ? app(\App\Services\Ai\ProductDescriptionFormatter::class)->format($result->text)
            : app(\App\Services\Ai\AiHtmlSanitizer::class)->sanitize(trim($result->text));

        // The skills are told to answer NEEDS_HUMAN when the data will not
        // support a safe factual summary; never drop that into the field.
        if ($text === 'NEEDS_HUMAN') {
            return $this->fail($this->needsHumanMessage($validated['field']));
        }

        return response()->json([
            'ok' => true,
            'text' => $text,
            'tokens' => $result->usage->inputTokens + $result->usage->outputTokens,
            'latency' => $result->latencyMs,
            'research' => $result->structured['research'] ?? null,
        ]);
    }

    /**
     * Only facts already recorded go in; the model is told not to invent, and
     * giving it nothing to invent from is the other half of that.
     *
     * @return array<string, string>
     */
    private function factsFor(array $validated): array
    {
        $facts = [];
        $id = $validated['subject_id'] ?? null;

        if ($id) {
            $facts = match ($validated['subject']) {
                'product' => $this->productFacts((int) $id),
                'generic' => $this->genericFacts((int) $id),
                default => [],
            };
        }

        // Unsaved form values win: they are what the editor is looking at.
        // Only known labels are taken. The browser supplies these, and an
        // unchecked label would write anything into the prompt as though it
        // were a recorded fact — including a line shaped like an instruction.
        foreach ($validated['context'] ?? [] as $label => $value) {
            if (in_array($label, self::CONTEXT_LABELS, true) && filled($value)) {
                $facts[$label] = $label === 'Recorded specifications'
                    ? app(\App\Services\Ai\ProductTextFacts::class)->plainText($value)
                    : mb_substr((string) $value, 0, 500);
            }
        }

        // On create there is no saved record, so "Is medicine" cannot come from DB.
        // Derive it from the allowed context fields to keep research/generation
        // behavior consistent between create and edit.
        if ($validated['subject'] === 'product' && ! isset($facts['Is medicine'])) {
            $facts['Is medicine'] = (filled($facts['Generic'] ?? null) || filled($facts['Dosage form'] ?? null)) ? 'yes' : 'no';
        }

        return $facts;
    }

    /** @return array<string, string> */
    private function productFacts(int $id): array
    {
        $product = Product::with([
            'brand', 'unit', 'categories', 'generic', 'productForm', 'manufactureCountry',
        ])->find($id);

        if ($product === null) {
            return [];
        }

        return app(\App\Services\Ai\ProductTextFacts::class)->forProduct($product);
    }

    /** @return array<string, string> */
    private function genericFacts(int $id): array
    {
        $generic = Generic::find($id);

        if ($generic === null) {
            return [];
        }

        return array_filter([
            'Name' => $generic->name,
            'Controlled drug' => $generic->is_controlled ? 'yes' : null,
            'Antibiotic' => $generic->is_antibiotics ? 'yes' : null,
        ]);
    }

    /**
     * @param  array<string, string>  $facts
     * @return array<string, string>
     */
    private function pruneFacts(array $facts, string $field): array
    {
        foreach (self::FIELD_ONLY_FACTS as $label => $fields) {
            if (! in_array($field, $fields, true)) {
                unset($facts[$label]);
            }
        }

        return $facts;
    }

    /** @param  array<string, string>  $facts */
    private function toPrompt(array $facts): string
    {
        return app(\App\Services\Ai\ProductTextFacts::class)->toPrompt($facts);
    }

    /**
     * Why a refusal happened, in the terms of the field that was refused.
     *
     * The generic wording named the description whatever the field was, so a
     * warning that was correctly refused for want of ingredients read as a
     * broken description button. What to do about it differs per field, and
     * that is the part the editor needs.
     */
    private function needsHumanMessage(string $field): string
    {
        return match ($field) {
            'warning' => 'Nothing on this record supports a safety caution — no ingredients, no age '
                .'restriction, no storage requirement. Record those on the product first, or write the '
                .'warning by hand from the pack. Safety text is not invented here.',

            'specifications' => 'Nothing on this record supports specifications. Fill in pack size, '
                .'weight, dimensions or dosage form first — these are restated, never guessed.',

            default => 'Not enough recorded data for a safe description of this product. '
                .'Add more detail to the record, or write this one by hand.',
        };
    }

    private function fail(string $message): JsonResponse
    {
        return response()->json(['ok' => false, 'message' => $message], 422);
    }

    /**
     * Providers return long JSON dumps on failure. The full text is already
     * in ai_requests for diagnosis; the person at the form needs one line
     * telling them what to do about it.
     */
    private function readableError(?string $code, ?string $message): string
    {
        return match (true) {
            in_array($code, [
                'ai_disabled', 'no_provider', 'budget_exceeded', 'skill_unavailable',
                'description_quality', 'research_unverified', 'research_unavailable',
                'research_no_sources', 'research_sources_unreachable',
                'research_evidence_mismatch', 'research_ingredients_unverified',
            ], true) => (string) $message,

            // Drivers report an HTTP failure as http_<status>; the vendor's own
            // prose rarely repeats the number, so the status is what to match.
            in_array($code, ['http_401', 'http_403'], true),
            str_contains((string) $code, 'Authentication'), str_contains((string) $message, '401')
                => 'The provider rejected the API key. Check it under AI → Providers.',

            $code === 'http_429',
            str_contains((string) $code, 'RateLimit'), str_contains((string) $message, '429')
                => 'The provider is rate limiting us. Try again in a moment.',

            $code === 'http_404'
                => 'The provider does not have that model. Pick another under AI → Providers.',

            default => 'Generation failed ('.($code ?: 'unknown').'). See AI → Usage & Cost for the full error.',
        };
    }
}
