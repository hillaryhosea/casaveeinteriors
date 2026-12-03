<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    {{ filled($title ?? null) ? $title.' - '.config('app.name', 'Laravel') : config('app.name', 'Laravel') }}
</title>

<link rel="icon" href="{{ asset('casavee-roof-icon.png') }}?v=2" type="image/png">
<link rel="shortcut icon" href="{{ asset('casavee-roof-icon.png') }}?v=2" type="image/png">
<link rel="apple-touch-icon" href="{{ asset('casavee-roof-icon.png') }}?v=2">

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700|cormorant-garamond:400,500,600,700&display=swap" rel="stylesheet" />

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
