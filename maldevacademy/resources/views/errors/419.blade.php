<!DOCTYPE html>
<html class="dark">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie-edge">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="{{ asset('css/template.css') }}">
        <link rel="shortcut icon" href="{{ asset('maldev-icon.png') }}">
        <!-- fontawesome for icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <!-- google fonts -->
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400&display=swap" rel="stylesheet">
        <title>419 - Page Expired</title>
        @vite('resources/css/app.css')
    </head>
    <body>
        <div class="flex flex-col items-center justify-center h-screen">
                <img src="{{ asset('css/images/maldev-logo.png') }}" alt="Maldev Academy" width="300px" class="mx-auto mb-2">
                <h1 class="text-2xl font-semibold text-white">419 - Page Expired</h1>
                <p class="text-md text-gray-400 mt-2">It seems the page you were trying to access has expired due to a security measure.</p>
                <p class="text-md text-gray-400 mt-2">Please go back, refresh the page and try again.</p>
                <a href="javascript:history.go(-1);" class="text-blue-600 hover:text-blue-700 mt-4 block">Go Back to Previous Page</a>
        </div>
    </body>
</html>
