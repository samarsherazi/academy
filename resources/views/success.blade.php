@extends('templates.head')

@section('title')
<title>Payment Successful</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
@endsection

@section('body')
<div class="flex flex-col items-center h-screen mt-[100px]">
    <img src="{{ asset('css/images/maldev-logo.png') }}" alt="Maldev Academy" width="300" class="mb-6">

    <div class="bg-gray-800 rounded-lg shadow-lg p-6 max-w-md border border-gray-700 text-center">
        <h1 class="text-2xl font-semibold text-white mb-4">Success</h1>
        <p class="text-md text-gray-300 mt-2">Your payment has been successfully processed and your account has been activated.</p>
        <p class="text-md text-gray-300 mt-2">If you have issues with your account please contact our support team at <a class="text-blue-500 hover:text-blue-300" href="mailto:help@maldevacademy.com">help@maldevacademy.com</a>.</p>
        <a href="{{route('main')}}" class="text-white block w-full mt-4 bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:text-white dark:focus:ring-blue-900">Get started</a>
        
    </div>
</div>
@include('partials.footer')
@endsection

@section('js-files')
@endsection