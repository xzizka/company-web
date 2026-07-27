<?php

return [

    'dsn' => env('SENTRY_LARAVEL_DSN'),

    'traces_sample_rate' => (float) env('SENTRY_TRACES_SAMPLE_RATE', 0.1),

    'profiles_sample_rate' => (float) env('SENTRY_PROFILES_SAMPLE_RATE', 0.1),

    'error_types' => E_ALL & ~E_DEPRECATED & ~E_STRICT & ~E_NOTICE & ~E_WARNING,

    'enable_tracing' => env('SENTRY_ENABLE_TRACING', true),

    'send_default_pii' => false,

    'before_send' => function (\Sentry\Event $event) {
        $request = request();

        if ($request && !$request->is('api/*')) {
            $event->setUser([
                'id' => $request->user()?->id,
                'ip_address' => $request->ip(),
            ]);
        }

        return $event;
    },

];
