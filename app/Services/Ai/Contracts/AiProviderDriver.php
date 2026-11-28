<?php

declare(strict_types=1);

namespace App\Services\Ai\Contracts;

use App\Data\Ai\AiResult;
use App\Models\Ai\AiProvider;

/**
 * One model vendor. Drivers normalise very different APIs into AiResult so
 * that nothing above this layer knows which vendor answered.
 *
 * A driver never throws for a vendor error: it returns a failed AiResult, so
 * the caller can still log the attempt.
 */
interface AiProviderDriver
{
    /**
     * @param  list<array{role: string, content: string}>  $messages
     * @param  array<string, mixed>|null  $outputSchema  JSON schema, when the vendor supports it
     */
    public function send(
        AiProvider $provider,
        string $systemPrompt,
        array $messages,
        string $model,
        int $maxTokens,
        ?string $effort = null,
        ?array $outputSchema = null,
    ): AiResult;

    /** Cheap credential check for the settings screen. */
    public function verify(AiProvider $provider): bool;

    /**
     * Every model this vendor currently offers this account.
     *
     * Returns an empty list when the vendor cannot be reached or holds no
     * key: the settings screen then falls back to the catalogue in
     * config/ai.php rather than showing an empty dropdown.
     *
     * @return list<string>
     */
    public function listModels(AiProvider $provider): array;
}
