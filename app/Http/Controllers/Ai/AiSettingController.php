<?php

declare(strict_types=1);

namespace App\Http\Controllers\Ai;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\AiProviderRepositoryInterface;
use App\Repositories\Contracts\AiSettingRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AiSettingController extends Controller
{
    public function __construct(
        private readonly AiSettingRepositoryInterface $settings,
        private readonly AiProviderRepositoryInterface $providers,
    ) {}

    /**
     * Master switch. With this off no feature may call a model.
     *
     * The switch always moves. It used to refuse to turn on until a provider
     * held a key, which left the button looking broken on a fresh install —
     * the one state where an operator most needs it to respond. Nothing can
     * be spent by flipping it: AiClient::send() still refuses every call when
     * no provider is usable, so the guard that matters is the one at call
     * time, not the one on this button.
     */
    public function toggleAi(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('ai-settings-edit'), 403);

        $turningOn = ! $this->settings->aiEnabled();

        $this->settings->set('ai_enabled', $turningOn ? '1' : '0');

        if ($turningOn && $this->providers->usable()->isEmpty()) {
            return back()->with('warning',
                'AI is on, but no provider is enabled with an API key yet, so calls will still be refused.');
        }

        return back()->with('success', 'AI '.($turningOn ? 'enabled.' : 'disabled.'));
    }

    public function setDefaultProvider(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('ai-settings-edit'), 403);

        $validated = $request->validate([
            'default_provider' => ['required', 'string', 'exists:ai_providers,key'],
        ]);

        $this->settings->set('default_provider', $validated['default_provider']);

        return back()->with('success', 'Default provider updated.');
    }
}
