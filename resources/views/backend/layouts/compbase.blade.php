<!doctype html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ setting('system_title') ?: 'Faculty' }}</title>

    {{-- ================= Favicon ================= --}}
    @php $icon = setting('admin_favicon'); @endphp
    <link rel="icon" type="image/png" sizes="32x32"
          href="{{ $icon && @is_file_exists($icon['image_32x32_url']) 
                ? static_asset($icon['image_32x32_url']) 
                : static_asset('images/default/favicon/favicon-32x32.png') }}">

    {{-- ================= Base CSS ================= --}}
    <!-- Line Awesome Icons -->
    <link rel="stylesheet" href="{{ static_asset('admin/css/line-awesome.min.css') }}">
    <!-- Bootstrap (Only One Version) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Global Custom Style -->
    <link rel="stylesheet" href="{{ static_asset('admin/css/style.css') }}?v={{ setting('current_version') }}">
    <link rel="stylesheet" href="{{ static_asset('admin/css/responsive.min.css') }}">

    {{-- Stack for page specific CSS --}}
    @stack('css_asset')
    @stack('css')
</head>

<body>
    <input type="hidden" class="base_url" value="{{ url('/') }}">

    {{-- ================= Content ================= --}}
    @yield('base.content')

    {{-- ================= Core JS ================= --}}
    <!-- jQuery (Only Once) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Stack for page specific JS --}}
    @stack('js_asset')
    @stack('js')
</body>
</html>
