<?php

/*
|--------------------------------------------------------------------------
| Password hashing (accepted: DEC-058)
|--------------------------------------------------------------------------
|
| New and changed passwords are hashed with Argon2id using the accepted
| parameters (64 MiB memory, time cost 3, 1 thread). Existing bcrypt hashes
| remain verifiable and are upgraded to Argon2id on successful sign-in by
| PsdUserProvider::rehashPasswordIfRequired().
|
| Benchmark on the development machine (PHP 8.4.27 CLI): about 165 ms per
| Argon2id hash. The cPanel shared-hosting limits are not yet verified.
|
*/

return [

    'driver' => env('HASH_DRIVER', 'argon2id'),

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 12),
        'verify' => env('HASH_VERIFY', true),
        'limit' => env('BCRYPT_LIMIT', null),
    ],

    'argon' => [
        'memory' => env('ARGON_MEMORY', 65536),
        'threads' => env('ARGON_THREADS', 1),
        'time' => env('ARGON_TIME', 3),
        // Disabled on purpose: the Argon driver would reject legacy bcrypt
        // hashes that are still awaiting upgrade on sign-in. password_verify()
        // checks both algorithms, so verification remains correct.
        'verify' => env('ARGON_VERIFY_ALGORITHM', false),
    ],

    'rehash_on_login' => true,

];
