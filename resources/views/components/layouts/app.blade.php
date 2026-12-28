@props([
    'title' => 'Shiva Studio',
    'description' => null,
    'adminArea' => false,
    'landing' => false,
    'bodyClass' => 'flex min-h-screen flex-col bg-cream text-dark antialiased',
    'mainClass' => 'mx-auto w-full max-w-6xl grow px-6 py-12 sm:py-16',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title }}</title>
        @if ($description)
            <meta name="description" content="{{ $description }}">
        @endif
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="{{ $bodyClass }}">
        @include('partials.site-header', ['adminArea' => $adminArea, 'landing' => $landing])

        <main class="{{ $mainClass }}">
            @if (session('status'))
                <div role="status" class="mx-auto mb-6 max-w-xl rounded-xl border border-emerald-800/15 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mx-auto mb-6 max-w-xl rounded-xl border border-primary/15 bg-rose-50 px-4 py-3 text-sm text-primary-dark">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{ $slot }}
        </main>

        @include('partials.site-footer')
    </body>
</html>
