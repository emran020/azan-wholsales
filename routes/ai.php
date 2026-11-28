<?php

declare(strict_types=1);

use App\Http\Controllers\Ai\AiDraftController;
use App\Http\Controllers\Ai\AiProviderController;
use App\Http\Controllers\Ai\AiSettingController;
use App\Http\Controllers\Ai\AiSkillController;
use App\Http\Controllers\Ai\AiTextController;
use App\Http\Controllers\Ai\AiUsageController;
use Illuminate\Support\Facades\Route;

/*
| Every route here carries an explicit can: check. The older admin routes
| rely on auth alone; these are new, and AI routes can spend money and send
| text to customers, so they are gated from the start.
*/

Route::group(['prefix' => 'admin/ai', 'as' => 'admin.ai.', 'middleware' => ['auth']], function (): void {

    // Providers
    Route::get('/providers', [AiProviderController::class, 'index'])
        ->middleware('can:ai-provider-list')->name('providers.index');
    Route::put('/providers/{id}', [AiProviderController::class, 'update'])
        ->middleware('can:ai-provider-edit')->name('providers.update');
    Route::post('/providers/{id}/toggle', [AiProviderController::class, 'toggle'])
        ->middleware('can:ai-provider-edit')->name('providers.toggle');
    Route::post('/providers/{id}/verify', [AiProviderController::class, 'verify'])
        ->middleware('can:ai-provider-edit')->name('providers.verify');
    Route::post('/providers/{id}/models/refresh', [AiProviderController::class, 'refreshModels'])
        ->middleware('can:ai-provider-edit')->name('providers.models.refresh');

    // Skills
    Route::get('/skills', [AiSkillController::class, 'index'])
        ->middleware('can:ai-skill-list')->name('skills.index');
    Route::get('/skills/{id}', [AiSkillController::class, 'show'])
        ->middleware('can:ai-skill-list')->name('skills.show');
    Route::post('/skills/{id}/versions', [AiSkillController::class, 'storeVersion'])
        ->middleware('can:ai-skill-edit')->name('skills.versions.store');
    Route::post('/skills/{id}/versions/{versionId}/publish', [AiSkillController::class, 'publish'])
        ->middleware('can:ai-skill-edit')->name('skills.publish');
    Route::delete('/skills/{id}/versions/{versionId}', [AiSkillController::class, 'destroyVersion'])
        ->middleware('can:ai-skill-edit')->name('skills.versions.destroy');
    Route::post('/skills/{id}/preview', [AiSkillController::class, 'preview'])
        ->middleware('can:ai-skill-edit')->name('skills.preview');

    // Drafts — generated text waiting for a human
    Route::get('/drafts', [AiDraftController::class, 'index'])
        ->middleware('can:ai-text-generate')->name('drafts.index');
    Route::post('/drafts/{id}/approve', [AiDraftController::class, 'approve'])
        ->middleware('can:ai-text-approve')->name('drafts.approve');
    Route::post('/drafts/{id}/reject', [AiDraftController::class, 'reject'])
        ->middleware('can:ai-text-approve')->name('drafts.reject');
    Route::post('/generate/product/{productId}', [AiDraftController::class, 'generateForProduct'])
        ->middleware('can:ai-text-generate')->name('generate.product');

    // Usage and cost
    Route::get('/usage', [AiUsageController::class, 'index'])
        ->middleware('can:ai-cost-view')->name('usage.index');

    // Inline generation from an edit form (returns JSON)
    Route::post('/generate/text', AiTextController::class)
        ->middleware('can:ai-text-generate')->name('generate.text');

    // Global settings
    Route::post('/settings/toggle', [AiSettingController::class, 'toggleAi'])
        ->middleware('can:ai-settings-edit')->name('settings.toggle');
    Route::post('/settings/default-provider', [AiSettingController::class, 'setDefaultProvider'])
        ->middleware('can:ai-settings-edit')->name('settings.default-provider');
});
