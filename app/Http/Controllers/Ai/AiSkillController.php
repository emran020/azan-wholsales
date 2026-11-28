<?php

declare(strict_types=1);

namespace App\Http\Controllers\Ai;

use App\Actions\Ai\RunSkill;
use App\Http\Controllers\Controller;
use App\Http\Requests\Ai\StoreAiSkillVersionRequest;
use App\Repositories\Contracts\AiProviderRepositoryInterface;
use App\Repositories\Contracts\AiSettingRepositoryInterface;
use App\Repositories\Contracts\AiSkillRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AiSkillController extends Controller
{
    public function __construct(
        private readonly AiSkillRepositoryInterface $skills,
        private readonly AiProviderRepositoryInterface $providers,
        private readonly AiSettingRepositoryInterface $settings,
    ) {}

    public function index(Request $request): View
    {
        $keyword = (string) $request->query('keyword', '');

        return view('admin.pages.ai.skills.index', [
            'skills' => $this->skills->paginated($keyword),
            'keyword' => $keyword,
        ]);
    }

    public function show(int $id): View
    {
        $providers = $this->providers->all();

        return view('admin.pages.ai.skills.show', [
            'skill' => $this->skills->findOrFail($id),
            'providers' => $providers,
            // Which models each vendor offers, so choosing a provider can
            // narrow the model list without a round trip. Same source as the
            // providers screen: whatever "Refresh models" last read from the
            // vendor, else the catalogue shipped in config.
            'modelsByProvider' => $providers
                ->mapWithKeys(fn ($provider): array => [$provider->key => $provider->modelOptions()])
                ->all(),
            // "Use default provider" is not a vendor, so the list it shows is
            // the one belonging to whichever vendor is currently the default.
            'defaultProviderKey' => $this->settings->defaultProvider(),
        ]);
    }

    /**
     * Always creates a new version. Published prompts are never edited in
     * place: the system prompt is the cached prefix, so a byte change would
     * throw away every cache hit and silently multiply the input cost.
     */
    public function storeVersion(StoreAiSkillVersionRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();
        $publish = (bool) ($data['publish'] ?? false);
        unset($data['publish']);

        $version = $this->skills->addVersion($id, [...$data, 'created_by' => $request->user()->id]);

        if ($publish) {
            $this->skills->publishVersion($version->id);
        }

        return redirect()
            ->route('admin.ai.skills.show', $id)
            ->with('success', "Version {$version->version} saved".($publish ? ' and published.' : ' as a draft.'));
    }

    public function publish(Request $request, int $id, int $versionId): RedirectResponse
    {
        abort_unless($request->user()->can('ai-skill-edit'), 403);

        $version = $this->skills->publishVersion($versionId);

        return back()->with('success', "Version {$version->version} is now live.");
    }

    /**
     * Removes an old or unwanted version. The live one is refused: a skill
     * with no published version stops generating for everyone.
     */
    public function destroyVersion(Request $request, int $id, int $versionId): RedirectResponse
    {
        abort_unless($request->user()->can('ai-skill-edit'), 403);

        try {
            $version = $this->skills->deleteVersion($id, $versionId);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Version {$version->version} deleted.");
    }

    /**
     * Runs a version against sample input so its behaviour can be seen before
     * it goes live. Changing a prompt changes behaviour, and that is not
     * visible from the diff alone.
     */
    public function preview(Request $request, int $id, RunSkill $runSkill): RedirectResponse
    {
        abort_unless($request->user()->can('ai-skill-edit'), 403);

        $validated = $request->validate(['sample_input' => ['required', 'string', 'max:4000']]);

        $skill = $this->skills->findOrFail($id);
        $result = $runSkill->handle($skill->key, $validated['sample_input'], ['user_id' => $request->user()->id]);

        return back()->with('preview', [
            'input' => $validated['sample_input'],
            'status' => $result->status,
            'text' => $result->text,
            'error' => $result->errorMessage,
            'model' => $result->model,
            'tokens' => $result->usage->inputTokens + $result->usage->outputTokens,
            'latency' => $result->latencyMs,
        ]);
    }
}
