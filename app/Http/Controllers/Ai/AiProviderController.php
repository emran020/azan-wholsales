<?php

declare(strict_types=1);

namespace App\Http\Controllers\Ai;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ai\UpdateAiProviderRequest;
use App\Repositories\Contracts\AiProviderRepositoryInterface;
use App\Repositories\Contracts\AiSettingRepositoryInterface;
use App\Services\Ai\AiClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AiProviderController extends Controller
{
    public function __construct(
        private readonly AiProviderRepositoryInterface $providers,
        private readonly AiSettingRepositoryInterface $settings,
    ) {}

    public function index(): View
    {
        return view('admin.pages.ai.providers.index', [
            'providers' => $this->providers->all(),
            'aiEnabled' => $this->settings->aiEnabled(),
            'defaultProvider' => $this->settings->defaultProvider(),
            'usableCount' => $this->providers->usable()->count(),
        ]);
    }

    public function update(UpdateAiProviderRequest $request, int $id): RedirectResponse
    {
        $provider = $this->providers->update($id, $request->validated());

        return back()->with('success', "{$provider->name} saved.");
    }

    public function toggle(Request $request, int $id): RedirectResponse
    {
        abort_unless($request->user()->can('ai-provider-edit'), 403);

        $provider = $this->providers->findOrFail($id);
        $enabling = ! $provider->is_enabled;

        $this->providers->setEnabled($id, $enabling);

        // A provider with no key anywhere is enabled but skipped at call
        // time. That is worth saying plainly here rather than refusing the
        // click, which reads as a broken button.
        if ($enabling && ! $provider->hasKey()) {
            return back()->with('warning',
                "{$provider->name} is on, but has no API key yet, so it will be skipped until one is saved.");
        }

        return back()->with('success', "{$provider->name} ".($enabling ? 'enabled.' : 'disabled.'));
    }

    public function verify(Request $request, int $id, AiClient $client): RedirectResponse
    {
        abort_unless($request->user()->can('ai-provider-edit'), 403);

        $provider = $this->providers->findOrFail($id);

        if (! $provider->hasKey()) {
            return back()->with('error', "{$provider->name} has no API key to test.");
        }

        return $client->verify($provider)
            ? back()->with('success', "{$provider->name}: connection OK.")
            : back()->with('error', "{$provider->name}: the API rejected that key.");
    }

    /**
     * Ask the vendor which models this account may use and cache the answer,
     * so the Default model dropdown lists what actually exists today rather
     * than only the catalogue shipped in config/ai.php.
     */
    public function refreshModels(Request $request, int $id, AiClient $client): RedirectResponse
    {
        abort_unless($request->user()->can('ai-provider-edit'), 403);

        $provider = $this->providers->findOrFail($id);

        if (! $provider->hasKey()) {
            return back()->with('error', "{$provider->name} needs an API key before its models can be listed.");
        }

        $models = $client->models($provider, refresh: true);

        return $models === []
            ? back()->with('error', "{$provider->name}: could not read the model list. The shipped list is still available.")
            : back()->with('success', "{$provider->name}: ".count($models).' models loaded.');
    }
}
