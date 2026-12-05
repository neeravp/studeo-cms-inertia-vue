@php
    $nonce = \Illuminate\Support\Facades\Vite::cspNonce();
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $cmsTitle ?? __('cms-inertia-vue::cms.admin.title') }}</title>
    <meta inertia="robots" name="robots" content="{{ $cmsRobots ?? 'noindex, nofollow' }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style{!! $nonce ? ' nonce="'.e($nonce).'"' : '' !!}>#nprogress .bar { background: var(--cms-accent, var(--studeo-color-accent)) !important; }</style>
    @inertiaHead
</head>
<body class="studeo-cms-shell">
    @inertia
</body>
</html>
