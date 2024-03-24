@extends('templates.head')

@section('title')
<title>Search</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
@endsection

@section('body')

<div class="w-full border-t border-solid border-gray-700 mt-12 lg:mt-2"></div>
<div class="text-gray-900 flex justify-center mt-2">
    <div class="search-results-container flex justify-between items-center w-[1200px] px-8">
        <div class="search-results text-gray-400 text-sm grid grid-cols-1">
            @if ($numOfResults === 1)
                {{ $numOfResults }} result ({{$executionTime}} seconds)
            @else
                {{ $numOfResults }} results ({{$executionTime}} seconds)
            @endif
        </div>
        @if($numOfResults > 0)
        <div>
            <form id="sortForm" action="{{ request()->url() }}" method="GET">
                {{-- Preserve other query parameters --}}
                @foreach(request()->except('sortBy', 'page') as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach
                <div class="relative inline-block text-sm">
                    <select disabled class="border rounded-md p-2.5 bg-gray-800 border-gray-600 placeholder-gray-400 text-white outline-none appearance-none w-full pr-8" onchange="document.getElementById('sortForm').submit();">
                        <option value="default" {{ request('sortBy') == 'default' ? 'selected' : '' }}>Best match</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                        <svg class="h-4 w-4 text-gray-700" fill="#fff" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M5.516 7.548c.436-.446 1.045-.481 1.576 0L10 10.405l2.908-2.857c.531-.481 1.141-.446 1.576 0 .436.445.408 1.197 0 1.643l-3.564 3.642c-.214.223-.502.335-.92.335s-.707-.112-.92-.335l-3.564-3.642c-.408-.446-.436-1.198 0-1.643z"/>
                        </svg>
                    </div>
                </div>
            </form>
        </div>
        @endif
    </div>
</div>
@if($numOfResults === 0 && preg_match('/^".+"$/', request('q')))
<div class="text-gray-900 flex justify-center mt-2">
    <div class="search-results-container flex justify-between items-center w-[1200px] px-8 h-[42px]">
        @php
            $queryParams = ['q' => trim(request('q'), '"')]; // Base query parameters with 'q' sanitized
            if (request()->has('codeSearch') && request('codeSearch') == 'true') {
                $queryParams['codeSearch'] = 'true'; // Add 'codeSearch' parameter if it's present and true
            }
            if (request()->has('expand') && request('expand') == 'true') {
                $queryParams['expand'] = 'true'; // Add 'expand' parameter if it's present and true
            }
        @endphp

        <div class="remove-quotes-suggestion text-gray-300 text-md flex items-center">
            Try without quotes:
            <a class="italic text-blue-500 ml-2 hover:underline" href="{{ route('search', $queryParams) }}">
                {{ trim(request('q'), '"') }}
            </a>
        </div>
    </div>
</div>
@endif


<div class="results-outter-container relative">
    <div class="text-gray-900 min-h-[calc(100vh-220px)] flex justify-center {{ $numOfResults === 0 ? 'items-center' : '' }}">
        <!-- Result -->
        <div class="results-inner-container w-full lg:w-[1200px] py-2 px-8">
        @if($numOfResults === 0)
            <div class="flex flex-col justify-center items-center">
                <img src="{{asset('css/images/maldev-logo.png')}}" alt="Maldev Academy" width="500px" class="opacity-20">
                <div class="text-white text-sm opacity-50 w-full text-center font-mono mt-4">No results found. Please try a different query.</div>
            </div>
        @endif
            
            @foreach($results as $snippet)
            {{-- h-[220px] default --}}
            <div class="result-item w-full mb-[50px] h-fit lg:w-full border-[1px] border-gray-700 rounded-md p-6 bg-gray-800">
                <div class="initial-view w-full flex flex-col lg:flex-row">
                    <div class="result-item-left-content w-full">
                        <div class="flex items-center mb-2">
                            <div class="w-full">
                                <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[480px] mb-2.5"></div>
                            </div>
                        </div>
                        <div class="text-gray-400 max-w-[800px] mb-4">
                            <div class="loading-skeleton w-full">
                                <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[480px] mb-2.5"></div>
                                <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[480px] mb-2.5"></div>
                                <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[440px] mb-2.5"></div>
                                <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[460px] mb-2.5"></div>
                                <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[360px]"></div>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-y-2">
                            @foreach($snippet->modules as $module => $difficulty)
                            @php
                                $textClass = '';
                                $bgClass = '';
                                $hoverBorder = '';
                                $module = "Module X"; // Placeholder
                                switch($difficulty) {
                                    case 'easy':
                                        $textClass = 'text-green-600';
                                        $bgClass = 'bg-green-400/10';
                                        break;
                                    case 'medium':
                                        $textClass = 'text-orange-600';
                                        $bgClass = 'bg-orange-400/10';
                                        break;
                                    case 'hard':
                                        $textClass = 'text-red-600';
                                        $bgClass = 'bg-red-400/10';
                                        break;
                                    case 'high':
                                        $textClass = 'text-red-600';
                                        $bgClass = 'bg-red-400/10';
                                        break;
                                }
                            @endphp
                                <span class="{{ $textClass }} {{ $bgClass }} mr-2 border-[1px] border-transparent text-xs font-medium rounded-full py-1 px-3 flex items-center">{{ ucfirst($module) }}</span>
                            @endforeach
                        </div>
                    </div>
                    {{-- Button container --}}
                    <div class="result-item-options relative flex flex-row space-x-2 mt-4 lg:mt-0 lg:items-center lg:justify-center">
                        {{-- Star button --}}
                        <button type="button" disabled class="starBtn flex items-center justify-center relative rounded w-[100px] h-[28px] overflow-hidden group bg-gray-700 border-gray-500 border-[1px] relative text-white">
                            <span class="flex flex-row items-center space-x-1 relative text-xs">
                                <svg class="inline-block w-3.5 h-3.5  text-gray-400"
                                fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                                    <path d="m1113.8 454.68-333.84-48.602-154.08-312c-3.125-6.3789-8.5312-11.355-15.148-13.938-6.6211-2.582-13.969-2.582-20.586 0-6.6211 2.582-12.027 7.5586-15.148 13.938l-155.04 312-334.32 48c-8.293 1.1953-15.84 5.4531-21.145 11.938-5.3086 6.4844-7.9883 14.723-7.5195 23.086 0.47266 8.3672 4.0625 16.25 10.062 22.098l242.4 236.28-57.48 338.64c-1.2578 7.5508 0.34766 15.297 4.5039 21.727 4.1562 6.4297 10.562 11.074 17.965 13.023 7.4023 1.9531 15.266 1.0703 22.051-2.4727l303.48-159.84 304.08 159.84c6.7617 3.3281 14.504 4.0547 21.762 2.043 7.2617-2.0078 13.527-6.6133 17.613-12.941s5.7031-13.938 4.5469-21.379l-57.48-338.64 241.92-235.8c5.9531-5.8516 9.5039-13.719 9.9609-22.055 0.45312-8.3398-2.2266-16.543-7.5078-23.008-5.2852-6.4648-12.793-10.723-21.055-11.938z"/>
                                </svg>
                                <span>Star</span>
                            </span>
                        </button>
                        {{-- Copy code button --}}
                        <button type="button" disabled class="flex items-center justify-center relative rounded w-[100px] h-[28px] overflow-hidden group bg-blue-700 relative text-white transition-all">
                            <span class="flex items-center relative text-xs">
                                <svg class="inline-block w-6 h-6 text-white" fill="#fff" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                                    <path d="m458.3 741.7v118.08c0 18.801 7.4648 36.82 20.758 50.09 13.273 13.297 31.293 20.758 50.09 20.758h330.62c18.801 0 36.82-7.4609 50.09-20.758 13.297-13.27 20.758-31.289 20.758-50.09v-330.62c0-18.797-7.4609-36.816-20.758-50.09-13.27-13.293-31.289-20.758-50.09-20.758h-118.08v-118.08c0-18.801-7.4648-36.82-20.758-50.09-13.273-13.297-31.293-20.762-50.09-20.762h-330.62c-18.801 0-36.82 7.4648-50.09 20.762-13.297 13.27-20.762 31.289-20.762 50.09v330.62c0 18.797 7.4648 36.816 20.762 50.09 13.27 13.293 31.289 20.758 50.09 20.758zm47.234 118.08v-330.62c0-6.2578 2.4766-12.277 6.918-16.695 4.418-4.4414 10.438-6.918 16.695-6.918h330.62c6.2578 0 12.281 2.4766 16.699 6.918 4.4375 4.418 6.918 10.438 6.918 16.695v330.62c0 6.2578-2.4805 12.281-6.918 16.699-4.418 4.4375-10.441 6.918-16.699 6.918h-330.62c-6.2578 0-12.277-2.4805-16.695-6.918-4.4414-4.418-6.918-10.441-6.918-16.699zm188.93-401.47v-118.08c0-6.2617-2.4805-12.281-6.918-16.699-4.418-4.4375-10.438-6.918-16.695-6.918h-330.62c-6.2617 0-12.281 2.4805-16.699 6.918-4.4375 4.418-6.918 10.438-6.918 16.699v330.62c0 6.2578 2.4805 12.277 6.918 16.695 4.418 4.4375 10.438 6.918 16.699 6.918h118.08v-165.31c0-18.797 7.4648-36.816 20.758-50.09 13.273-13.293 31.293-20.758 50.09-20.758z" fill-rule="evenodd"/>
                                </svg>
                                <span class="copyBtnText">Copy Code</span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @if($numOfResults > 0)
    <div class="absolute inset-0 backdrop-filter backdrop-blur-sm">
        <div class="mt-[50px] flex items-center justify-center">
            <div class="relative p-4 w-full max-w-md max-h-full">
                <div class="relative bg-white rounded-lg shadow-xl dark:bg-gray-700">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            @if ($numOfResults === 1)
                                {{ $numOfResults }} Result Found For "{{ request()->query('q') }}"
                            @else
                                {{ $numOfResults }} Result(s) Found For "{{ request()->query('q') }}"
                            @endif
                        </h3>
                    </div>
                    <!-- Modal body -->
                    <div class="p-4 md:p-5">
                        <p class="text-sm font-normal text-gray-400">Subscribe now to view the results and unlock hundreds of code snippets.</p>
                        @if(Auth::user()) {{-- If the user is authenticated. If we're here then for sure the user isn't subscribed --}}
                        <ul class="my-4 space-y-3">
                            <a href="{{route('main')}}" 
                            class="text-white inline-flex w-full justify-center outline-none
                             focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2 text-center bg-gray-600 border-gray-500 border">
                                Home
                            </a>
                        </ul>
                        <ul class="my-4 space-y-3">
                            <a href="{{route('pricing')}}" class="text-white inline-flex w-full justify-center bg-blue-700 hover:bg-blue-800 outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                Select a plan
                            </a>
                        </ul>
                        @else {{-- If the user is not authenticated, create an account --}}
                        <ul class="my-4 space-y-3">
                            <a href="{{route('main')}}" 
                            class="text-white inline-flex w-full justify-center outline-none
                             focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2 text-center bg-gray-600 border-gray-500 border">
                                Home
                            </a>
                        </ul>
                        <ul class="my-4 space-y-3">
                            <a href="{{route('login')}}" class="text-white inline-flex w-full justify-center bg-blue-700 hover:bg-blue-800 outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                Login
                            </a>
                        </ul>
                        <ul class="my-4 space-y-3">
                            <a href="{{route('register')}}" class="text-white inline-flex w-full justify-center bg-blue-700 hover:bg-blue-800 outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                Create an account
                            </a>
                        </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
@include('partials.footer')
@endsection

@section('js-files')
    {{-- 
    Scroll bar control
    This is again in searchbar.js for the unblurred search :) 
    --}}
    <script>
        const scrollContainer = document.querySelector('.hide-scrollbar');
        const leftButton = document.getElementById('arrow-scroll-bar-left');
        const rightButton = document.getElementById('arrow-scroll-bar-right');
      
        function toggleButtonVisibility() {
          const maxScrollLeft = scrollContainer.scrollWidth - scrollContainer.clientWidth;
      
          // Hide or show the left button
          if (scrollContainer.scrollLeft === 0) {
            leftButton.classList.add('hidden');
          } else {
            leftButton.classList.remove('hidden');
          }
      
          // Hide or show the right button
          if (scrollContainer.scrollLeft >= maxScrollLeft - 1) {
            rightButton.classList.add('hidden');
          } else {
            rightButton.classList.remove('hidden');
          }
        }
      
        // Scroll the container to the right
        rightButton.addEventListener('click', function() {
          scrollContainer.scrollBy({ left: 300, behavior: 'smooth' });
          // Check and adjust button visibility after scrolling
          setTimeout(toggleButtonVisibility, 200);
        });
      
        // Scroll the container to the left
        leftButton.addEventListener('click', function() {
          scrollContainer.scrollBy({ left: -300, behavior: 'smooth' });
          // Check and adjust button visibility after scrolling
          setTimeout(toggleButtonVisibility, 200);
        });
      
        // Initial check and adjust button visibility
        toggleButtonVisibility();
      
        // Add the scroll event listener to the container
        scrollContainer.addEventListener('scroll', toggleButtonVisibility);
      </script>
@endsection
