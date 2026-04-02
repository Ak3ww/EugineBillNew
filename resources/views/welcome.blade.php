<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ companyName() }} - {{ $homepage['homepage_tagline'] ?? 'Konektivitas Tanpa Batas' }}</title>

    <!-- SEO & Metadata -->
    <meta name="description" content="Eugine Media Group menyediakan infrastruktur fiber optik berkecepatan tinggi dengan keandalan mission-critical untuk kebutuhan IT dan Digital Anda.">

    <!-- Styles & Scripts -->
    @vite(['resources/js/Landing/main.tsx', 'resources/css/app.css'])
    
    <!-- Fonts (100% 1:1 Parity) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    
    <!-- Initial Config for React Fusion -->
    <script>
        window.landingConfig = {
            companyName: "{{ companyName() }}",
            companyEmail: "{{ companyEmail() }}",
            companyPhone: "{{ companyPhone() }}",
            package_url: "{{ route('order.create', ['package' => 'REPLACE_ME']) }}",
            routes: {
                home: "{{ route('home') }}",
                login: "{{ route('login') }}",
                order: "{{ route('order.store') }}",
            },
            packages: {!! json_encode($packages ?? []) !!},
            content: {!! json_encode($content ?? []) !!}
        };
    </script>
</head>
<body class="antialiased selection:bg-primary/10 selection:text-primary overflow-x-hidden bg-background text-foreground saas-theme">
    <div id="root"></div>
</body>
</html>
