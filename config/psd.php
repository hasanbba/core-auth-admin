<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Plugins folder
    |--------------------------------------------------------------------------
    | Folder that holds plugin manifests. Discovery only reads from here.
    */
    'plugins_path' => env('PSD_PLUGINS_PATH', base_path('plugins')),

    /*
    |--------------------------------------------------------------------------
    | Private staging
    |--------------------------------------------------------------------------
    | Verified packages are copied here. Keep it outside the public document
    | root and outside the plugins folder. Cleared by plugins:clean-staging.
    */
    'staging_path' => storage_path('app/plugin-staging'),

    /*
    |--------------------------------------------------------------------------
    | Published plugin frontend assets
    |--------------------------------------------------------------------------
    | Declared compiled frontend files are copied here on activation and served
    | only through the authorized plugin asset route. Outside the public root.
    */
    'plugin_assets_path' => storage_path('app/plugin-assets'),

    /*
    |--------------------------------------------------------------------------
    | Publisher trust store
    |--------------------------------------------------------------------------
    | Maps a publisher ID to its base64-encoded Ed25519 public key (32 bytes).
    | A package is trusted only when its inventory is signed by a key listed
    | here. Keys are added by the operator; an empty list trusts nothing.
    | Rotation and revocation are not implemented yet.
    */
    'plugin_publishers' => json_decode((string) env('PSD_PLUGIN_PUBLISHERS', '{}'), true) ?: [],

    /*
    |--------------------------------------------------------------------------
    | Package limits
    |--------------------------------------------------------------------------
    | Bounds applied before and during verification. Values are upper limits.
    */
    'plugin_package' => [
        'max_upload_kilobytes' => 20480,
        'max_expanded_bytes' => 60 * 1024 * 1024,
        'max_files' => 500,
        'max_depth' => 8,
    ],

];
