@extends('templates.head')

@section('title')
<title>Validate Lifetime Plan</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
@endsection

@section('body')
@if (!session('errorMessage'))
<div class="flex justify-center p-4 my-4">
    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 text-left px-4 py-3 rounded relative w-full max-w-4xl" role="alert">
        Users with a Maldev Academy Lifetime Plan are eligible for the Loyalty Plan. Login using your Maldev Academy account to verify your lifetime plan.
        <div class="ml-4 mt-1">
            <ul class="list-disc">
                <li>You can only validate your account once.</li>
                <li>Sharing accounts is a violation of the ToS. Your accounts can be permanently banned on both platforms.</li>
            </ul>
        </div>
    </div>
</div>
@endif

@if (session('errorMessage'))
    <div class="flex justify-center p-4 my-4">
        <div class="bg-red-100 border border-red-400 text-red-700 text-center px-4 py-3 rounded relative w-full max-w-4xl" role="alert">
            {{ session('errorMessage') }}
        </div>
    </div>
@endif
<div class="bg-gray-900">
    <section class="bg-gray-50 dark:bg-gray-900">
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto min-h-screen lg:py-0">
            <div class="w-full bg-white rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white">
                        Login to Maldev Academy
                    </h1>
                    <form class="space-y-4 md:space-y-6" method="POST" action="{{ route('validateLifetimePlan') }}">
                    @csrf
                        <div>
                            <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label>
                            <input type="email" name="email" id="email" value="{{ $email ?? old('email') }}" class="@error('email') is-invalid @enderror bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="name@company.com" required="">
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
                        <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Validate Lifetime Plan</button>
                    </form>
                </div>
            </div>
        </div>
      </section>
</div>
@include('partials.footer')
@endsection

@section('js-files')

@endsection