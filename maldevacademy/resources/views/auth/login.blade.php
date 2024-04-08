@extends('templates.head')

@section('title')
<title>Login</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
@endsection

@section('body')
<div class="bg-gray-900">
    <section class="bg-gray-50 dark:bg-gray-900">
        @if (session('message'))
        <div class="relative mx-auto max-w-screen-md text-center mb-8 lg:mb-12">
            <div class="absolute top-28 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-10" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        </div>
        @endif
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto min-h-screen lg:py-0">
            <div class="w-full bg-white rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
                <img src="{{asset('css/images/maldev-logo.png')}}" alt="Maldev Academy" width="250px" class="mx-auto pt-6">
                <div class="px-6 pb-6 space-y-4 md:space-y-6 sm:px-8 sm:pb-8">
                    <form class="space-y-4 md:space-y-6" method="POST" action="{{route('login')}}">
                    @csrf
                        <div>
                            <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your email</label>
                            <input type="email" name="email" id="email" autocomplete="username" class="@error('email') is-invalid @enderror bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="name@company.com" required="">
                            @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div>
                            <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password</label>
                            <input type="password" autocomplete="current-password" name="password" id="password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="">
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                  <input id="remember" name="remember" aria-describedby="remember" type="checkbox" class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800">
                                </div>
                                <div class="ml-3 text-sm">
                                  <label for="remember" class="text-gray-500 dark:text-gray-300">Remember me</label>
                                </div>
                            </div>
                            <a href="{{route('password.request')}}" class="text-sm font-medium text-blue-600 hover:underline dark:text-blue-500">Forgot password?</a>
                        </div>
                        <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Sign in</button>
                        <p class="text-sm font-light text-gray-500 dark:text-gray-400">
                            Don't have an account yet? <a href="{{route('register')}}" class="font-medium text-blue-600 hover:underline dark:text-blue-500">Create an account</a>
                        </p>
                        <hr>
                        <p class="text-sm font-light text-gray-500 dark:text-gray-400">
                            Maldev Academy Account? <a href="{{route('sso.login')}}" class="font-medium text-blue-600 hover:underline dark:text-blue-500">Login with Maldev Academy</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
      </section>
</div>
@include('partials.footer')
@endsection

@section('js-files')
<script src="{{ asset('js/csrf-refresh.js') }}"></script>
@endsection