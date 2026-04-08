<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pendaftaran Pelanggan Baru | {{ companyName() }}</title>

    <!-- Compiled Assets via Vite -->
    @vite(['resources/js/Daftar/main.tsx', 'resources/css/app.css'])
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    
    <!-- Initial Config for React Island -->
    <script>
        window.daftarConfig = {
            packages: {!! json_encode($packages) !!},
            initial_ref: "{{ $initial_ref ?? '' }}",
            initial_package_id: "{{ $initial_package ?? '' }}",
            mode: "{{ $mode ?? 'general' }}",
            site_name: "{{ companyName() }}",
            csrf_token: "{{ csrf_token() }}"
        };
    </script>
</head>
<body class="bg-background antialiased selection:bg-primary/20 saas-theme">
    <div id="root"></div>
</body>
</html>
