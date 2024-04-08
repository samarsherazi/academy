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
        <title>Account Disabled</title>
        <!-- Custom css files, order matters -->
        @vite('resources/css/app.css')
    </head>
    <body>
        <div class="min-h-screen flex flex-col items-center justify-center p-10">
            <img src="{{ asset('css/images/maldev-logo.png') }}" alt="Maldev Academy" width="300" class="mb-6">
            <div class="max-w-md w-full bg-gray-800 rounded-lg shadow-lg p-6">
                <h1 class="text-3xl font-semibold text-white text-center mb-4">Account Disabled</h1>
                <p class="text-gray-400 text-sm mb-3">
                    Your account has been temporarily disabled. This action may have been taken due to a possible breach of our Terms of Service or pending an ongoing review of your account.
                </p>
                <p class="text-gray-400 text-sm mb-3">
                    We advise you to check your email for any communication from our Support Team regarding this matter.
                </p>
                <p class="text-gray-400 text-sm">
                    For additional information or clarification, please feel free to reach out to our Support Team at <a href="mailto:help@maldevacademy.com" class="text-blue-500 hover:text-blue-300">help@maldevacademy.com</a>.
                </p>
            </div>
        </div>
    </body>
    
</html>



