<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Credentials
    |--------------------------------------------------------------------------
    | Left null in local environments; every AI feature degrades to a clear
    | "not configured" error rather than a stack trace.
    */

    'api_key' => env('ANTHROPIC_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Defaults
    |--------------------------------------------------------------------------
    | A skill version overrides these; they only apply when it leaves a field
    | unset.
    */

    'model' => env('AI_MODEL', 'claude-opus-5'),
    'effort' => env('AI_EFFORT', 'high'),
    'max_tokens' => (int) env('AI_MAX_TOKENS', 4096),
    'timeout' => (int) env('AI_TIMEOUT', 120),

    'product_research' => [
        'provider' => env('AI_PRODUCT_RESEARCH_PROVIDER', 'gemini'),
        'model' => env('AI_PRODUCT_RESEARCH_MODEL', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Refusal fallback
    |--------------------------------------------------------------------------
    | Safety classifiers can decline a request; the server then routes it to a
    | suitable fallback model instead of returning nothing.
    */

    'fallbacks' => env('AI_FALLBACKS', 'default'),

    /*
    |--------------------------------------------------------------------------
    | Queue
    |--------------------------------------------------------------------------
    | Model calls take seconds to minutes, so they never run inside a web
    | request. su_api is the queue suadmin's own worker consumes.
    */

    'queue' => env('AI_QUEUE', 'su_api'),

    /*
    |--------------------------------------------------------------------------
    | Model list cache
    |--------------------------------------------------------------------------
    | How long a provider's live model list is kept before "Refresh models"
    | has to ask the vendor again. Vendors add models far more slowly than
    | this page is opened.
    */

    'models_cache_ttl' => (int) env('AI_MODELS_CACHE_TTL', 86400),

    /*
    |--------------------------------------------------------------------------
    | Providers
    |--------------------------------------------------------------------------
    | Per-vendor deployment settings. The database row holds what an operator
    | chose in the UI; this holds what ships with the code.
    |
    |   default_key  A key supplied by the deployment (env), used when the
    |                database row has none. Lets a container come up ready to
    |                work without anyone pasting a key into the browser, and
    |                keeps the key out of the database entirely.
    |   models       Fallback catalogue for the Default model dropdown, used
    |                until "Refresh models" fetches the live list from the
    |                vendor. Vendors ship new models constantly, so treat this
    |                as a starting point, not the truth.
    |   free         Whether the vendor has a no-cost tier worth starting on.
    |   console      Where to create a key.
    */

    'providers' => [

        'anthropic' => [
            // ANTHROPIC_API_KEY is also read so an existing deployment that
            // already set it does not have to set a second variable.
            'default_key' => env('AI_ANTHROPIC_API_KEY', env('ANTHROPIC_API_KEY')),
            'free' => false,
            'console' => 'https://console.anthropic.com/settings/keys',
            'models' => [
                'claude-opus-5',
                'claude-fable-5-1',
                'claude-fable-5',
                'claude-opus-4-8',
                'claude-opus-4-7',
                'claude-opus-4-6',
                'claude-sonnet-5',
                'claude-sonnet-4-6',
                'claude-haiku-4-5',
            ],
        ],

        'openai' => [
            'default_key' => env('AI_OPENAI_API_KEY'),
            'free' => false,
            'console' => 'https://platform.openai.com/api-keys',
            'models' => [
                'gpt-4o',
                'gpt-4o-mini',
                'gpt-4.1',
                'gpt-4.1-mini',
                'gpt-4.1-nano',
                'o3',
                'o3-mini',
                'o4-mini',
            ],
        ],

        'gemini' => [
            'default_key' => env('AI_GEMINI_API_KEY'),
            // Google AI Studio issues a key with a free request allowance,
            // which is enough to try every screen in this module.
            'free' => true,
            'console' => 'https://aistudio.google.com/apikey',
            // Google retires ids fast, and "Refresh models" is not enough on
            // its own: 2.5-pro and 2.5-flash still appear in the list
            // endpoint but answer 404 with "no longer available to new
            // users", so a working id has to be confirmed by calling it. The
            // -latest aliases are listed first because they survive a
            // retirement; a pinned id is what breaks.
            'models' => [
                'gemini-pro-latest',
                'gemini-flash-latest',
                'gemini-3.1-pro-preview',
                'gemini-3.5-flash',
                'gemini-3.5-flash-lite',
                'gemini-3.1-flash-lite',
            ],
        ],

        'grok' => [
            'default_key' => env('AI_GROK_API_KEY'),
            'free' => false,
            'console' => 'https://console.x.ai',
            'models' => [
                'grok-4',
                'grok-3',
                'grok-3-mini',
                'grok-2-latest',
                'grok-2-vision-1212',
            ],
        ],

        'openrouter' => [
            'default_key' => env('AI_OPENROUTER_API_KEY'),
            // Models whose id ends in :free cost nothing beyond a rate limit,
            // so this is the cheapest way to see the module work end to end.
            'free' => true,
            'console' => 'https://openrouter.ai/keys',
            'models' => [
                'deepseek/deepseek-r1:free',
                'meta-llama/llama-3.3-70b-instruct:free',
                'google/gemma-3-27b-it:free',
                'qwen/qwen-2.5-72b-instruct:free',
                'mistralai/mistral-small-3.1-24b-instruct:free',
            ],
        ],

        'groq' => [
            'default_key' => env('AI_GROQ_API_KEY'),
            'free' => true,
            'console' => 'https://console.groq.com/keys',
            // Read from Groq's own /models endpoint, not from memory: the
            // llama-3.x and gemma2 ids this list used to carry had all been
            // decommissioned, and asking for one returns a 400.
            'models' => [
                'openai/gpt-oss-120b',
                'openai/gpt-oss-20b',
                'groq/compound',
                'groq/compound-mini',
                'qwen/qwen3.8-27b',
                'allam-2-7b',
            ],
        ],
    ],

];
