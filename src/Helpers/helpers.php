<?php

use Illuminate\Support\Facades\App;

if (!function_exists('app_context')) {
    /**
     * Retrieve a global app context value.
     *
     * @param  string|null $key
     * @param  mixed|null  $default
     * @return mixed
     */
    function app_context(?string $key = null, $default = null)
    {
        /**
         * @var \Azmolla\AppContext\Support\SafeAppContext $context
         */
        $context = App::make('app.context');

        if (is_null($key)) {
            return $context->all();
        }

        return $context[$key] ?? $default;
    }
}
