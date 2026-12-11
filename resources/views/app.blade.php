<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Core administration</title>
    {{-- Plugin modules import 'vue' and '@inertiajs/vue3'. These map to Core's own instances (see plugin-runtime). --}}
    <script type="importmap">
    {"imports":{"vue":"/plugin-runtime/vue.js","@inertiajs/vue3":"/plugin-runtime/inertia.js"}}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body>
    @inertia
</body>
</html>
