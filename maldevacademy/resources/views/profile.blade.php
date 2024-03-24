@extends('templates.head')

@section('title')
<title>Profile</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
@endsection

@section('body')

<!-- Display success message -->
@if (session('successMessage'))
    <div class="flex justify-center p-4 my-4">
        <div class="bg-green-100 border border-green-400 text-green-700 text-center px-4 py-3 rounded relative w-full max-w-4xl" role="alert">
            <span class="block sm:inline">{{ session('successMessage') }}</span>
        </div>
    </div>
@endif

<!-- Display custom error message -->
@if (session('errorMessage'))
    <div class="flex justify-center p-4 my-4">
        <div class="bg-red-100 border border-red-400 text-red-700 text-center px-4 py-3 rounded relative w-full max-w-4xl" role="alert">
            {{ session('errorMessage') }}
        </div>
    </div>
@endif

<div class="p-12">
    <div class="main-settings-container flex flex-col items-center">
        <div class="email-settings w-full max-w-4xl p-8 bg-gray-800 rounded border shadow border-gray-600 mb-8">
            <div class="flex justify-center border-b border-gray-600">
                <h2 class="mb-8 text-3xl tracking-tight font-mono text-white">General</h2>
            </div>
            <div class="my-8">
                <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Email</h2>
                <input type="text" disabled placeholder="{{ Auth::user()->email }}" class=" text-white bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            </div>
        </div>   
        <div class="password-settings w-full max-w-4xl p-8 bg-gray-800 rounded border shadow border-gray-600 mb-8">
            <form method="POST" action="{{route('changePassword')}}">
            @csrf
            <div class="flex justify-center border-b border-gray-600">
                <h2 class="mb-8 text-3xl tracking-tight font-mono text-white">Password Settings</h2>
            </div>
            <div class="my-8">
                <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Current Password</h2>
                <div>
                    <input type="password" name="password" id="password" placeholder="••••••••" class="@error('password') is-invalid @enderror text-white bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            <div class="my-8">
                <h2 class="mb-2 text-xl tracking-tight font-medium text-white">New Password</h2>
                <div>
                    <input type="password" name="newPassword" id="newPassword" placeholder="••••••••" class="@error('newPassword') is-invalid @enderror text-white bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                    @error('newPassword')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            <div class="my-8">
                <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Confirm Password</h2>
                <div>
                    <input type="password" name="newPasswordConfirm" id="newPasswordConfirm" placeholder="••••••••" class="text-white bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                </div>
            </div>
            <div>
                <button type="submit" class="w-fit text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-md px-5 py-2.5 text-center mr-3 md:mr-0 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Update Password</button>
            </div>
            </form>
        </div>
    </div>
</div>
@include('partials.footer')
@endsection

@section('js-files')
@endsection