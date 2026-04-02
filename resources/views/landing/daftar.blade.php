<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pendaftaran Pelanggan Baru | {{ companyName() }}</title>

    <!-- Compiled Assets via Vite -->
    @vite(['resources/js/Daftar/main.tsx', 'resources/css/app.css'])
    
    <!-- Fonts (1:1 Parity) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    
    <!-- Initial Config for React Island -->
    <script>
        window.daftarConfig = {
            packages: {!! json_encode($packages) !!},
            initial_ref: "{{ $initial_ref }}",
            site_name: "{{ companyName() }}",
            csrf_token: "{{ csrf_token() }}"
        };
        
        // Helper function for route() in React if Ziggy is not installed
        window.route = function(name) {
            const routes = {
                'daftar.store': '/daftar'
            };
            return routes[name] || '';
        };
    </script>
</head>
<body class="bg-background antialiased selection:bg-primary/20 saas-theme">
    <div id="root"></div>
</body>
</html>
