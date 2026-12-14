<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Protected authority control mode
    |--------------------------------------------------------------------------
    |
    | "single" is the only mode this build enforces (CAP-02). Any other value stops the
    | application at boot; see App\Authorization\ControlMode.
    |
    */

    'control_mode' => env('PSD_CONTROL_MODE', 'single'),

];