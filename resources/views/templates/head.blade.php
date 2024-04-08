<!DOCTYPE html>
<html class="dark">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie-edge">
        <meta name="description" content="Find code snippets for malware techniques">
        <meta name="keywords" content="malware, development, learning, code, snippets, techniques">
        <!-- Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="https://search.maldevacademy.com">
        <meta property="og:title" content="Maldev Academy Code Search">
        <meta property="og:description" content="Find code snippets for malware techniques">
        <meta property="og:image" content="https://search.maldevacademy.com/css/images/maldev-logo.png">
        <!-- Twitter -->
        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="https://search.maldevacademy.com">
        <meta property="twitter:title" content="Maldev Academy Code Search">
        <meta property="twitter:description" content="Find code snippets for malware techniques">
        <meta property="twitter:image" content="https://search.maldevacademy.com/css/images/maldev-logo.png">
        <!-- Other -->
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="{{ asset('css/template.css') }}">
        <link rel="shortcut icon" href="{{ asset('maldev-icon.png') }}">
        <!-- fontawesome for icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <!-- google fonts -->
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400&display=swap" rel="stylesheet">
        @yield('title')
        <!-- Custom css files, order matters -->
        @yield('css-files')
    </head>
    <body>
        <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-40"></div>
        @include('partials.sidebar')
        @yield('body')
        

        <script src="{{ URL::asset('js/jquery/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ URL::asset('js/bootstrap/bootstrap.min.js') }}"></script>
        <script src="{{ asset('js/sidebar.js') }}"></script>
        @yield('js-files')
    </body>
</html>