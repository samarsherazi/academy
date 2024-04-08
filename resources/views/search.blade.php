@extends('templates.head')

@section('title')
<title>Search</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
<link href="{{asset('css/prism-coldark-dark.css')}}" rel="stylesheet" />
{{-- Required styling to fix the bullet points in the usage --}}
<style>
    .usage-md ul, .usage-md ol {
        list-style: initial;
        margin-left: 20px; 
        padding-left: 0;
        margin-bottom: 20px;
    }
    .usage-md ul li {
        margin-top: 5px;
        margin-bottom: 5px;
    }
    .usage-md a, .description-md a {
        color: #2563eb;
        text-decoration: none;
    }

    .usage-md a:hover, .description-md a:hover {
        text-decoration: underline;
    }

    .usage-md > code{
        white-space: pre !important;
        display: block ;
        overflow: auto;
        margin-top: 20px;
        margin-bottom: 20px;
    }
</style>
@endsection

@section('body')
@include('partials.report')

{{-- Modal for when the user reaches the max number of starred snippets --}}
<div id="max-stars-reached" class="fixed inset-0 flex items-center hidden justify-center z-50 bg-gray-800 bg-opacity-90">
    <div class="bg-gray-900 rounded-lg p-6 text-center">
        <div class="flex justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 a9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
        </div>
        <p class="text-white">You have reached the maximum amount of starred snippets.</p>
        <button onclick="document.getElementById('max-stars-reached').classList.add('hidden');" class="text-white bg-blue-700 hover:bg-blue-600 font-medium mt-4 rounded-lg text-sm px-5 py-2.5 text-center dark:focus:ring-blue-800">Close</button>
    </div>
</div>

{{-- Modal for when the user hits 429 --}}
<div id="rate-limit-reached" class="fixed inset-0 flex items-center hidden justify-center z-50 bg-gray-800 bg-opacity-90">
    <div class="bg-gray-900 rounded-lg p-6 text-center">
        <div class="flex justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 a9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
        </div>
        <p class="text-white">You have been rate limited. Please try again later.</p>
        <button onclick="document.getElementById('rate-limit-reached').classList.add('hidden');" class="text-white bg-blue-700 hover:bg-blue-600 font-medium mt-4 rounded-lg text-sm px-5 py-2.5 text-center dark:focus:ring-blue-800">Close</button>
    </div>
</div>

<div class="w-full border-t border-solid border-gray-700 mt-12 lg:mt-2"></div>
<div class="text-gray-900 flex justify-center mt-2">
    <div class="search-results-container flex justify-between items-center w-[1200px] px-8 h-[42px]">
        <div class="search-results text-gray-300 text-sm grid grid-cols-1">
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
                    <select id="sortSelect" name="sortBy" class="border rounded-md p-2.5 bg-gray-800 border-gray-600 placeholder-gray-400 text-white outline-none appearance-none w-full pr-8" onchange="document.getElementById('sortForm').submit();">
                        <option value="default" {{ request('sortBy') == 'default' ? 'selected' : '' }}>Best match</option>
                        <option value="mostStars" {{ request('sortBy') == 'mostStars' ? 'selected' : '' }}>Most starred</option>
                        <option value="newest" {{ request('sortBy') == 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="oldest" {{ request('sortBy') == 'oldest' ? 'selected' : '' }}>Oldest</option>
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



<div class="results-outter-container">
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
                                <svg class="expand-snippet-icon {{ request()->query('expand') == 'true' ? 'rotate-90' : '' }} cursor-pointer transition-transform duration-300 ease-in-out transform hover:bg-gray-600 rounded-md mr-2 w-6 h-6 text-gray-300 transition duration-75 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                                    <path d="m773.75 597.88c-0.45312-8.7852-3.9609-17.137-9.918-23.613l-272.06-294.73h0.003906c-6.8281-7.3594-16.301-11.707-26.332-12.082-10.031-0.37891-19.801 3.2461-27.16 10.074-7.3594 6.8281-11.707 16.297-12.082 26.328-0.37891 10.035 3.2461 19.805 10.074 27.164l248.2 268.99-248.2 268.99v-0.003907c-6.8281 7.3594-10.453 17.129-10.074 27.164 0.375 10.031 4.7227 19.5 12.082 26.328 7.3594 6.8281 17.129 10.453 27.16 10.074 10.031-0.375 19.504-4.7227 26.332-12.082l272.06-294.73h-0.003906c6.957-7.5547 10.539-17.613 9.918-27.867z"/>
                                </svg>
                                <h2 class="expand-snippet-title text-xl tracking-tight text-white cursor-pointer hover:text-gray-300">{{ $snippet->title }}</h2>
                                <div class="flex h-fit ml-2">
                                    @foreach($snippet->languages as $language)
                                    <span class="mr-2 text-xs font-medium text-sky-500 bg-blue-400/10 rounded-full py-1 px-3 flex items-center">{{ $language }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="text-gray-300 max-w-[800px] mb-4">
                                @if(request()->query('expand') === 'true')
                                <div class="loading-skeleton w-full">
                                    <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[480px] mb-2.5"></div>
                                    <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[480px] mb-2.5"></div>
                                    <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[440px] mb-2.5"></div>
                                    <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[460px] mb-2.5"></div>
                                    <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[360px]"></div>
                                </div>
                                @endif
                                @php
                                $firstLanguage = !empty($snippet->languages) ? strtolower($snippet->languages[0]) : null;
                                
                                if ($firstLanguage === 'c++' || is_null($firstLanguage)) {
                                    $languageClass = "language-c";
                                } else {
                                    $languageClass = "language-" . $firstLanguage;
                                }
                                @endphp
                                <x-markdown class="description-md {{ $languageClass }} leading-6 text-sm {{ request()->query('expand') === 'true' ? 'hidden' : '' }}">
                                    {{ $snippet->description }}
                                </x-markdown>
                            </div>
                            <div class="flex flex-wrap gap-y-2">
                                @foreach($snippet->modules as $module => $difficulty)
                                @php
                                    $moduleNumber = intval(filter_var($module, FILTER_SANITIZE_NUMBER_INT));
                                    $baseUrl = Str::contains(strtolower($module), 'new') ? 'https://maldevacademy.com/new/modules/' : 'https://maldevacademy.com/modules/';
                                    $textClass = '';
                                    $bgClass = '';
                                    $hoverBorder = '';
                                    switch($difficulty) {
                                        case 'easy':
                                            $textClass = 'text-green-600';
                                            $bgClass = 'bg-green-400/10';
                                            $hoverBorder = 'hover:border-green-600';
                                            break;
                                        case 'medium':
                                            $textClass = 'text-orange-600';
                                            $bgClass = 'bg-orange-400/10';
                                            $hoverBorder = 'hover:border-orange-600';
                                            break;
                                        case 'hard':
                                            $textClass = 'text-red-600';
                                            $bgClass = 'bg-red-400/10';
                                            $hoverBorder = 'hover:border-red-600';
                                            break;
                                        case 'high': // Backup in case you use high instead of hard
                                        $textClass = 'text-red-600';
                                        $bgClass = 'bg-red-400/10';
                                        $hoverBorder = 'hover:border-red-600';
                                        break;
                                    }
                                @endphp
                                <a target="_blank" href="{{ $baseUrl . $moduleNumber }}">
                                    <span class="{{ $textClass }} {{ $bgClass }} {{ $hoverBorder }} mr-2 border-[1px] border-transparent text-xs font-medium rounded-full py-1 px-3 flex items-center cursor-pointer">{{ ucfirst($module) }}</span>
                                </a>
                                @endforeach
                            </div>
                        </div>
                        {{-- Button container --}}
                        <div class="result-item-options relative flex flex-row space-x-2 mt-4 lg:mt-0 lg:items-center lg:justify-center">
                            {{-- Star button --}}
                            <button type="button" class="starBtn disabled:cursor-pointer flex items-center justify-center relative rounded w-[100px] h-[28px] overflow-hidden group bg-gray-700 border-gray-500 border-[1px] relative hover:bg-gradient-to-r hover:from-gray-700 hover:to-gray-600 text-white hover:ring-0 transition-all ease-out duration-300" data-snippet-id="{{ Crypt::encryptString($snippet->id) }}">
                                <span class="flex flex-row items-center space-x-1 relative text-xs">
                                    <svg class="starColor inline-block w-3.5 h-3.5 transition duration-75 text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white"
                                    fill="{{ auth()->user()->hasStarredSnippet($snippet->id) ? 'gold' : 'currentColor' }}" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                                        <path d="m1113.8 454.68-333.84-48.602-154.08-312c-3.125-6.3789-8.5312-11.355-15.148-13.938-6.6211-2.582-13.969-2.582-20.586 0-6.6211 2.582-12.027 7.5586-15.148 13.938l-155.04 312-334.32 48c-8.293 1.1953-15.84 5.4531-21.145 11.938-5.3086 6.4844-7.9883 14.723-7.5195 23.086 0.47266 8.3672 4.0625 16.25 10.062 22.098l242.4 236.28-57.48 338.64c-1.2578 7.5508 0.34766 15.297 4.5039 21.727 4.1562 6.4297 10.562 11.074 17.965 13.023 7.4023 1.9531 15.266 1.0703 22.051-2.4727l303.48-159.84 304.08 159.84c6.7617 3.3281 14.504 4.0547 21.762 2.043 7.2617-2.0078 13.527-6.6133 17.613-12.941s5.7031-13.938 4.5469-21.379l-57.48-338.64 241.92-235.8c5.9531-5.8516 9.5039-13.719 9.9609-22.055 0.45312-8.3398-2.2266-16.543-7.5078-23.008-5.2852-6.4648-12.793-10.723-21.055-11.938z"/>
                                    </svg>
                                    <span>Star <span class="starBtnStars bg-gray-600 rounded-lg px-1 py-0.5 text-xs">{{ $snippet->formatted_stars_count }}</span></span>
                                </span>
                            </button>
                            {{-- Copy code button --}}
                            <button type="button" class="copyBtn flex items-center justify-center relative rounded w-[100px] h-[28px] overflow-hidden group bg-blue-700 relative hover:bg-gradient-to-r hover:from-blue-600 hover:to-blue-500 text-white hover:ring-0 transition-all ease-out duration-300">
                                <span class="absolute right-0 w-8 h-32 -mt-12 transition-all duration-1000 transform translate-x-12 bg-white opacity-10 rotate-12 group-hover:-translate-x-40 ease"></span>
                                <span class="flex items-center relative text-xs">
                                    <svg class="inline-block w-6 h-6 text-white transition duration-75 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white" fill="#fff" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                                        <path d="m458.3 741.7v118.08c0 18.801 7.4648 36.82 20.758 50.09 13.273 13.297 31.293 20.758 50.09 20.758h330.62c18.801 0 36.82-7.4609 50.09-20.758 13.297-13.27 20.758-31.289 20.758-50.09v-330.62c0-18.797-7.4609-36.816-20.758-50.09-13.27-13.293-31.289-20.758-50.09-20.758h-118.08v-118.08c0-18.801-7.4648-36.82-20.758-50.09-13.273-13.297-31.293-20.762-50.09-20.762h-330.62c-18.801 0-36.82 7.4648-50.09 20.762-13.297 13.27-20.762 31.289-20.762 50.09v330.62c0 18.797 7.4648 36.816 20.762 50.09 13.27 13.293 31.289 20.758 50.09 20.758zm47.234 118.08v-330.62c0-6.2578 2.4766-12.277 6.918-16.695 4.418-4.4414 10.438-6.918 16.695-6.918h330.62c6.2578 0 12.281 2.4766 16.699 6.918 4.4375 4.418 6.918 10.438 6.918 16.695v330.62c0 6.2578-2.4805 12.281-6.918 16.699-4.418 4.4375-10.441 6.918-16.699 6.918h-330.62c-6.2578 0-12.277-2.4805-16.695-6.918-4.4414-4.418-6.918-10.441-6.918-16.699zm188.93-401.47v-118.08c0-6.2617-2.4805-12.281-6.918-16.699-4.418-4.4375-10.438-6.918-16.695-6.918h-330.62c-6.2617 0-12.281 2.4805-16.699 6.918-4.4375 4.418-6.918 10.438-6.918 16.699v330.62c0 6.2578 2.4805 12.277 6.918 16.695 4.418 4.4375 10.438 6.918 16.699 6.918h118.08v-165.31c0-18.797 7.4648-36.816 20.758-50.09 13.273-13.293 31.293-20.758 50.09-20.758z" fill-rule="evenodd"/>
                                    </svg>
                                    <span class="copyBtnText">Copy Code</span>
                                </span>
                            </button>
                            {{-- Report button --}}
                            <div class="absolute top-0 right-0 text-white mt-[-10px] flag-icon" data-snippet-id="{{ Crypt::encryptString($snippet->id) }}">
                                <svg class="w-4 h-4 text-gray-500 rounded-sm hover:text-gray-300 hover:cursor-pointer" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1v18M1 3.652v9c5.6-5.223 8.4 2.49 14-.08v-9c-5.6 2.57-8.4-5.143-14 .08Z"/>
                                </svg>
                            </div>
                            {{-- Report button End --}}
                        </div>
                    </div>
                    <div class="extended-view {{ request()->query('expand') == 'true' ? '' : 'hidden' }}">
                        <h2 class="text-xl tracking-tight text-white mb-2 mt-4 pt-4 border-t-[1px] border-gray-700">Usage</h2>
                        <div class="usage-details text-gray-300 max-w-full mb-4">
                            <div class="loading-skeleton w-full">
                                <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[480px] mb-2.5"></div>
                                <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[480px] mb-2.5"></div>
                                <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[440px] mb-2.5"></div>
                                <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[460px] mb-2.5"></div>
                                <div class="h-2 bg-gray-200 rounded-full dark:bg-gray-700 max-w-[360px]"></div>
                            </div>
                            <x-markdown class="usage-md hidden {{ $languageClass }} text-sm leading-6">
                                {!! $snippet->usage !!}
                            </x-markdown>
                        </div>
                        {{-- The start of the external files & difficulty bar --}}
                        @if(!empty($snippet->code))
                        <div class="flex w-full min-h-[26px] justify-between items-center border-t-[1px] border-r-[1px] border-l-[1px] border-gray-700 bg-gray-900 pr-2">
                            <div class="header-files flex flex-wrap">
                                @foreach($snippet->external_files as $file)
                                @php
                                    $pathParts = explode('\\', $file); // Split the path into parts
                                    $fileName = array_pop($pathParts); // Get the file name
                                    $folderName = implode('\\', $pathParts); // Reconstruct folder path
                                    $capitalizedFileName = ucfirst($fileName); // Capitalize first letter
                                    $fileUrl = url("file/{$folderName}/{$fileName}"); // Construct URL
                                @endphp
                                <span class="text-xs h-[25px] font-medium text-sky-500 bg-gray-800 px-2 flex items-center border-r-[1px] border-gray-700">
                                    <svg class="mr-1" width="15px" height="12px" fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                                        <path d="m1004.4 315.6c0-9.6016-3.6016-19.199-10.801-26.398l-201.6-216c-7.1992-8.3984-18-12-28.801-12h-504c-34.801 0-63.602 28.801-63.602 63.602v951.6c0 34.801 28.801 63.602 63.602 63.602h682.8c34.801 0 63.602-28.801 63.602-63.602zm-55.199 12h-132c-34.801 0-63.602-28.801-63.602-63.602l0.003906-141.6c0-3.6016 4.8008-4.8008 7.1992-2.3984l192 200.4c1.1992 2.4023 0 7.2031-3.6016 7.2031z"/>
                                    </svg>
                           
                                    @if(empty($folderName))
                                    <div>{{ ucfirst($capitalizedFileName) }}</div>
                                    @else
                                        <a class="cursor-pointer" href="{{ $fileUrl }}" target="_blank">{{ ucfirst($capitalizedFileName) }}</a>
                                    @endif
                                </span>
                                @endforeach
                            </div>
                            <div class="difficulty-bar-container flex flex-row items-center bg-gray-900">
                                @if($snippet->improvement_metric === 0)
                                <div class="difficulty-bar bg-gray-900 text-gray-100 mr-2">
                                    <div class="flex max-w-xs space-x-1">
                                        <span class="w-8 h-2 rounded-sm bg-gray-600"></span>
                                        <span class="w-8 h-2 rounded-sm bg-gray-600"></span>
                                        <span class="w-8 h-2 rounded-sm bg-gray-600"></span>
                                        <span class="w-8 h-2 rounded-sm bg-gray-600"></span>
                                    </div>
                                </div>
                                @elseif($snippet->improvement_metric === 25)
                                <div class="difficulty-bar bg-gray-900 text-gray-100 mr-2">
                                    <div class="flex max-w-xs space-x-1">
                                        <span class="w-8 h-2 rounded-sm bg-green-400"></span>
                                        <span class="w-8 h-2 rounded-sm bg-gray-600"></span>
                                        <span class="w-8 h-2 rounded-sm bg-gray-600"></span>
                                        <span class="w-8 h-2 rounded-sm bg-gray-600"></span>
                                    </div>
                                </div>
                                @elseif($snippet->improvement_metric === 50)
                                <div class="difficulty-bar bg-gray-900 text-gray-100 mr-2">
                                    <div class="flex max-w-xs space-x-1">
                                        <span class="w-8 h-2 rounded-sm bg-yellow-400"></span>
                                        <span class="w-8 h-2 rounded-sm bg-yellow-400"></span>
                                        <span class="w-8 h-2 rounded-sm bg-gray-600"></span>
                                        <span class="w-8 h-2 rounded-sm bg-gray-600"></span>
                                    </div>
                                </div>
                                @elseif($snippet->improvement_metric === 75)
                                <div class="difficulty-bar bg-gray-900 text-gray-100 mr-2">
                                    <div class="flex max-w-xs space-x-1">
                                        <span class="w-8 h-2 rounded-sm bg-orange-400"></span>
                                        <span class="w-8 h-2 rounded-sm bg-orange-400"></span>
                                        <span class="w-8 h-2 rounded-sm bg-orange-400"></span>
                                        <span class="w-8 h-2 rounded-sm bg-gray-600"></span>
                                    </div>
                                </div>
                                @elseif($snippet->improvement_metric === 100)
                                <div class="difficulty-bar bg-gray-900 text-gray-100 mr-2">
                                    <div class="flex max-w-xs space-x-1">
                                        <span class="w-8 h-2 rounded-sm bg-red-600"></span>
                                        <span class="w-8 h-2 rounded-sm bg-red-600"></span>
                                        <span class="w-8 h-2 rounded-sm bg-red-600"></span>
                                        <span class="w-8 h-2 rounded-sm bg-red-600"></span>
                                    </div>
                                </div>
                                @endif
                                <div class="relative flex items-center justify-center">
                                    <!-- SVG icon -->
                                    <span class="toolTipContainer">
                                    <svg width="15px" height="15px" fill="#0EA5E9" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                                        <path d="m600 24c-152.77 0-299.27 60.684-407.29 168.71-108.02 108.02-168.71 254.53-168.71 407.29s60.684 299.27 168.71 407.29c108.02 108.02 254.53 168.71 407.29 168.71s299.27-60.684 407.29-168.71c108.02-108.02 168.71-254.53 168.71-407.29s-60.684-299.27-168.71-407.29c-108.02-108.02-254.53-168.71-407.29-168.71zm72 990h-144v-144h144zm38.52-331.44c-12.246 6.9492-22.328 17.152-29.125 29.48-6.8008 12.328-10.051 26.297-9.3945 40.359v9.6016h-144v-9.6016c-0.58984-41.008 10.254-81.367 31.324-116.55 21.07-35.184 51.527-63.805 87.957-82.645 18.219-8.8711 33.578-22.691 44.316-39.879 10.738-17.191 16.422-37.055 16.402-57.32-0.73047-28.414-12.34-55.461-32.441-75.559-20.098-20.102-47.145-31.711-75.559-32.441-28.645 0-56.113 11.379-76.367 31.633-20.254 20.254-31.633 47.723-31.633 76.367h-144c0-66.836 26.551-130.93 73.809-178.19 47.258-47.258 111.36-73.809 178.19-73.809 66.562 0.87109 130.16 27.699 177.23 74.77 47.07 47.074 73.898 110.67 74.77 177.23 0.19922 47.266-12.977 93.625-38.016 133.71-25.035 40.094-60.906 72.281-103.46 92.844z"/>
                                    </svg>
                                    </span>
                                    <!-- Tooltip -->
                                    <div class="toolTipDiv hidden absolute bottom-full mb-2 px-3 py-1 bg-gray-700 text-white bg-gray-700 text-xs w-[100px] lg:w-[130px] xl:w-[180px] rounded-lg" id="tooltip-content">
                                        The level of effort needed to customize or improve the code
                                        <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-[6px] border-l-transparent border-r-[6px] border-r-transparent border-t-[6px] border-t-gray-700"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <pre class="line-numbers max-h-[600px] border-r-[1px] border-l-[1px] border-b-[1px] border-gray-700 bg-gray-900 overflow-auto"><code class="inline-block w-[800px] codeSnippet invisible {{ $languageClass }}">{{$snippet->code}}</code></pre>
                        @endif
                    </div>
                </div>
                @endforeach

                <div class="pagination-container">
                    {{ $results->appends([
                        'q' => request()->query('q'),
                        'codeSearch' => request()->query('codeSearch'), 
                        'sortBy' => request()->query('sortBy'),
                        'expand' => request()->query('expand'),
                    ])->links() }}
                </div>
        </div>
    </div>
</div>
@include('partials.footer')
@endsection

@section('js-files')
@vite('resources/js/prism-init.js')
{{-- Include the search.js which deals with the search bar --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var searchBar = document.createElement("script");
        searchBar.src = "{{ asset('js/searchBar.js?v=2') }}";
        document.head.appendChild(searchBar);

        var reportScript = document.createElement("script");
        reportScript.src = "{{ asset('js/report.js') }}";
        document.head.appendChild(reportScript);
    });
</script>

<script src="{{ asset('js/search.js') }}"></script>

@endsection
