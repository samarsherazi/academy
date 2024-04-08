@extends('templates.head')

@section('title')
<title>Pricing</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
@endsection

@section('body')

@if (session('successMessage'))
    <div class="flex justify-center p-4 my-4">
        <div class="bg-green-100 border border-green-400 text-green-700 text-center px-4 py-3 rounded relative w-full max-w-4xl" role="alert">
            <span class="block sm:inline">{{ session('successMessage') }}</span>
        </div>
    </div>
@endif

<div class="margin-container">
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
            <div class="mx-auto max-w-screen-md text-center mb-8 lg:mb-12">
                <h1 class="mb-2 text-3xl tracking-tight text-white font-mono">Pricing</h1>
                <p class="mb-5 font-mono sm:text-lg text-gray-400">All plans are billed annually</p>
            </div>
            <div class="flex justify-center items-center mb-4">
                {{-- <label class="relative inline-flex items-center cursor-pointer">
                    <input disabled type="checkbox" value="" class="sr-only peer">
                    <span class="ms-3 text-sm font-medium text-gray-300 mr-2">Annual Billing</span>
                    <div class="w-11 h-6 peer-focus:outline-none rounded-full peer bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label> --}}
            </div>
            
            <div class="space-y-8 lg:grid lg:grid-cols-2 sm:gap-6 xl:gap-10 lg:space-y-0">
                <!-- Pricing Card -->
                <div class="flex flex-col p-6 mx-auto max-w-sm text-center text-gray-900 bg-white rounded-lg border border-blue-600 shadow xl:p-8 dark:bg-gray-800 dark:text-white">
                    <span class="text-sm font-mono px-2.5 py-0.5 rounded bg-blue-200 text-blue-800 max-w-fit mx-auto mb-2">Save 22%</span>
                    <h3 class="mb-4 text-2xl font-mono">Loyalty Plan</h3>
                    <p class="font-light text-gray-400 sm:text-sm font-mono">For users currently enrolled in the Maldev Academy Lifetime Plan.</p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="text-5xl font-mono">$13.99</span>
                        <span class="font-mono text-gray-400">/month</span>
                    </div>
                    <ul role="list" class="mb-8 space-y-4 text-left">
                        <li class="flex items-center space-x-3">
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="font-mono text-sm">Access high quality code snippets</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="font-mono text-sm">Search hundreds of code snippets</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="font-mono text-sm">Easily copy snippets to your IDE</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="font-mono text-sm">Save your favorite snippets to a personalized list</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="font-mono text-sm">Access newly added snippets</span>
                        </li>
                    </ul>
                    @guest
                    <a href="{{route('register')}}" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:text-white  dark:focus:ring-blue-900">Get started</a>
                    @endguest
                    @auth
                    @if(auth()->user()->lifetime_member)
                    <a href="#"
                     class="paddle_button text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:text-white  dark:focus:ring-blue-900"
                     data-custom-data='{"uid": {{ auth()->user()->id }}}'
                     data-customer-email="{{ auth()->user()->email }}"
                     data-allow-logout='false'
                     data-success-url="{{ route('paymentSuccessView', ['token' => $paymentToken]) }}"
                     data-items='[
                                {
                                "priceId": "{{ env('PADDLE_LOYALTY_PLAN') }}",
                                "quantity": 1
                                }
                            ]'
                            >
                     Get started</a>
                     @else
                     <a href="{{route('validateLifetimePlan')}}" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:text-white  dark:focus:ring-blue-900">Get started</a>
                     @endif
                     @endauth
                </div>
                <!-- Pricing Card -->
                <div class="flex flex-col p-6 mx-auto max-w-sm text-center text-gray-900 bg-white rounded-lg border shadow border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-4 text-2xl font-mono">Standard Plan</h3>
                    <p class="font-light text-gray-400 sm:text-sm font-mono">For anyone that isn't enrolled in the Maldev Academy lifetime plan.</p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="font-mono text-5xl">$17.99</span>
                        <span class="font-mono text-gray-400">/month</span>
                    </div>
                    <!-- List -->
                    <ul role="list" class="mb-8 space-y-4 text-left">
                        <li class="flex items-center space-x-3">
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="font-mono text-sm">Access high quality code snippets</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="font-mono text-sm">Search hundreds of code snippets</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="font-mono text-sm">Easily copy snippets to your IDE</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="font-mono text-sm">Save your favorite snippets to a personalized list</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="font-mono text-sm">Access newly added snippets</span>
                        </li>
                    </ul>
                    @guest
                    <a href="{{route('register')}}" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:text-white  dark:focus:ring-blue-900">Get started</a>
                    @endguest
                    @auth
                    <a href="#"
                     class="paddle_button text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:text-white  dark:focus:ring-blue-900"
                     data-custom-data='{"uid": {{ auth()->user()->id }}}'
                     data-customer-email="{{ auth()->user()->email }}"
                     data-allow-logout='false'
                     data-success-url="{{ route('paymentSuccessView', ['token' => $paymentToken]) }}"
                     data-items='[
                                {
                                "priceId": "{{ env('PADDLE_STANDARD_PLAN') }}",
                                "quantity": 1
                                }
                            ]'
                            >
                     Get started</a>
                     @endauth
                </div>
            </div>
        </div>
      </section>
    
</div>
@include('partials.footer')
@endsection

@section('js-files')
<script src="https://cdn.paddle.com/paddle/v2/paddle.js"></script>
<script>
Paddle.Environment.set("{{ env('PADDLE_MODE') }}");
Paddle.Setup({
    token: '{{ env('PADDLE_CLIENT_TOKEN') }}',
});
</script>
@endsection