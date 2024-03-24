@extends('templates.head')

@section('title')
<title>Maldev Academy Code Search</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
<style>

/* Start arrow bounce */
/* @keyframes bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
} */

.bounce {
    animation: bounce 1s infinite;
}

/* Start word rotation */
.tech-animation span {
  animation: moveUp 20s linear forwards;
}

@keyframes moveUp {
  0%, 11% {
    transform: translateY(0);
  }
  
  13%, 24% {
    transform: translateY(-24px);
  }
  
  26%, 37% {
    transform: translateY(-48px);
  }

  39%, 50% {
    transform: translateY(-72px);
  }

  52%, 63% {
    transform: translateY(-96px);
  }

  65%, 76% {
    transform: translateY(-120px);
  }

  78%, 89% {
    transform: translateY(-144px);
  }

  91%, 100% {
    transform: translateY(-168px);
  }
}
</style>
{{-- Reset scroll bar on page refresh --}}
<script>history.scrollRestoration = "manual";</script>
@endsection

@section('body')

<div class="main-container">
    <div class="h-screen mx-4 sm:mx-0">
        <div class="logo-container flex flex-col justify-end items-center min-h-[400px]">
            <img src="{{asset('css/images/maldev-logo.png')}}" alt="Maldev Academy" width="600px">
            <div class="hidden text-white text-md bg-gray-900 font-mono text-center max-w-2xl my-4">
                Search hundreds of malware techniques and code snippets
            </div>
            <div class="text-white text-md bg-gray-900 font-mono text-center max-w-2xl my-4">
                Find code snippets for
                <div class="tech-animation inline-flex flex-col overflow-y-hidden h-[25px]">
                    <span class="flex justify-left items-center h-[24px] text-red-400" style="--i: 0">malware techniques</span>
                    <span class="flex justify-left items-center h-[24px] text-red-400" style="--i: 1">payload encryption</span>
                    <span class="flex justify-left items-center h-[24px] text-red-400" style="--i: 2">userland unhooking</span>
                    <span class="flex justify-left items-center h-[24px] text-red-400" style="--i: 3">indirect syscalls</span>
                    <span class="flex justify-left items-center h-[24px] text-red-400" style="--i: 4">function stomping</span>
                    <span class="flex justify-left items-center h-[24px] text-red-400" style="--i: 5">process enumeration</span>
                    <span class="flex justify-left items-center h-[24px] text-red-400" style="--i: 6">anti-virtualization</span>
                    <span class="flex justify-left items-center h-[24px] text-red-400" style="--i: 7">malware techniques</span>
                </div>
            </div>
        </div>
        <div class="search-container relative">
            <form id="searchForm" action="{{route('search')}}" class="flex flex-col items-center justify-center w-full font-mono">
                <div class="relative flex w-full sm:w-[600px] border border-solid border-gray-700 rounded-3xl">
                <svg id="loading-icon" fill="#9CA3AF" class="absolute hidden top-[15px] left-4 z-20" width="14.86" height="16.36" stroke="#9CA3AF" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>
                <i id="search-icon" class="absolute hidden fa fa-search text-gray-400 top-[14px] left-4 z-20"></i>
                <input
                    id="searchInputField"
                    placeholder=""
                    type="search"
                    maxlength="85"
                    name="q" autocomplete="off"
                    class="relative m-0 -mr-0.5 h-[46px] w-full rounded-l-3xl  bg-transparent px-10 py-[0.25rem] font-normal leading-[1.6] text-white outline-none focus:bg-gray-800 focus:border-r focus:border-gray-700"
                    aria-label="Search" />
                <div id="searchSuggestionsContainer" class="absolute hidden bg-gray-800 w-full sm:w-[530px] sm:left-[5px] rounded-lg top-[50px] py-4 shadow-2xl z-10">
                </div>
                    <button
                        class=" w-[70px] bg-gray-800 flex items-center justify-center rounded-r-3xl px-6 py-2.5 text-white hover:bg-gray-700"
                        type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                        <path
                            fill-rule="evenodd"
                            d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z"
                            clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
                <div class="flex justify-start my-2 w-full sm:w-[550px]">
                    <div class="relative flex w-full mx-8 sm:mx-0 h-[16px] min-h-[16px]">
                        @if (session('error'))
                        <p class="text-red-500 text-xs font-mono h-[16px] min-h-[16px]">{{ session('error') }}</p>
                        @endif
                    </div>
                </div>
                <div class="search-options">
                    <div class="flex flex-row space-x-4 justify-center">
                        <span class="flex items-center space-x-1 relative">
                            @if(auth()->check() && auth()->user()->hasActiveSubscription())
                              <input type="checkbox" name="expand" id="collapseCheckbox" value="true" class="accent-blue-700">
                              <label for="collapseCheckbox" class="text-xs mt-1">Expand</label>
                            @else
                            <input disabled type="checkbox" name="expand" id="collapseCheckbox" value="true" class="accent-blue-700"
                            onmouseenter="document.getElementById('collapseCheckboxTooltip').classList.remove('hidden');"
                            onmouseleave="document.getElementById('collapseCheckboxTooltip').classList.add('hidden');">
                            <label for="collapseCheckbox" class="text-xs mt-1">Expand</label>
                            <div id="collapseCheckboxTooltip" class="absolute hidden z-10 w-[180px] top-[25px] p-2 bg-gray-700 text-white text-xs rounded-lg shadow-md">
                            An active subscription is required to use this feature.
                            </div>
                            @endif
                        </span>
                        <span class="flex items-center space-x-1">
                          <input type="checkbox" name="codeSearch" id="codeSearchCheckbox" value="true" class="accent-blue-700">
                          <label for="codeSearchCheckbox" class="text-xs mt-1">Code Search</label>
                        </span>
                      </div>
                </div>
                <div class="flex flex-row text-white space-x-12 mt-12 text-xs">
                    <a href="{{route('updates')}}" class="text-blue-500 hover:underline ml-[5px]">Database</a>
                    <a href="{{route('pricing')}}" class="text-blue-500 hover:underline ml-[5px]">Pricing</a>
                    <a href="{{route('guide')}}" class="text-blue-500 hover:underline ml-[5px]">Search Guide</a>
                    <a href="{{route('faq')}}" class="text-blue-500 hover:underline ml-[5px]">FAQ</a>
                </div>
            </form>    
        </div>        
        
        {{-- <div class="arrow-1 flex justify-center absolute bottom-0 left-0 right-0" id="arrowContainer">
            <img src="{{ asset('css/images/arrow-down.svg') }}" width="50px" id="arrowImage" class="bounce">
        </div> --}}
    </div>

    <div class="margin-container">
        <div class="flex flex-col space-y-20 md:flex-row md:space-x-20 md:space-y-0 justify-center border-gray-700 md:mx-0 mx-4 mt-8">
            <div class="flex flex-col items-center">
                <h1 class="text-3xl tracking-tight text-white font-mono">8000+</h1>
                <h1 class="text-lg tracking-tight text-gray-400 font-mono">Lines of Code</h1>
            </div>
            <div class="flex flex-col items-center justify-center">
                <h1 class="text-3xl tracking-tight text-white font-mono">400+</h1>
                <h1 class="text-lg tracking-tight text-gray-400  font-mono">Code Snippets</h1>
            </div>
            <div class="flex flex-col items-center">
                <h1 class="text-3xl tracking-tight text-white font-mono">150+</h1>
                <h1 class="text-lg tracking-tight text-gray-400 font-mono">Techniques</h1>
            </div>
            <div class="flex flex-col items-center">
                <h1 class="text-3xl tracking-tight text-white font-mono">75+</h1>
                <h1 class="text-lg tracking-tight text-gray-400 font-mono">External Files</h1>
            </div>
        </div>
    </div>

    <div class="bg-gradient5">
        <svg width="100%" height="100px" viewBox="0 0 500 80" preserveAspectRatio="none">
            <defs>
                <linearGradient id="grad1" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" style="stop-color:#111827;stop-opacity:1" />
                    <stop offset="100%" style="stop-color:#111827;stop-opacity:1" />
                </linearGradient>
            </defs>
            <path d="M0,0 L0,40 Q250,120 500,40 L500,0 Z" fill="url(#grad1)"></path>
        </svg>
    </div>
    

    <!-- Start of carousel -->
    <div class="margin-container py-20 bg-gradient5 mb-[100px]">
        <div class="text-center">
            <h1 class="carousel-title mb-2 text-3xl tracking-tight text-white font-mono">SEARCH</h1>
            <div class="carousel-description text-gray-400 w-full text-center font-mono">Effortlessly search hundreds of code snippets</div>
        </div>
        <div class="image-and-btns-holder flex flex-col justify-center items-center w-full mt-[25px]">
            <div class="mx-4 sm:mx-0">
                <img id="default-carousel-img" class="rounded-md md:h-[400px] lg:h-[550px] xl:h-[700px] w-[1400px] border border-gray-700" src="{{ asset('css/images/maldev-search-1.png') }}">
                <!-- Grid container for responsive layout -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 w-full mt-4" id="">
                    <div id="default-carousel-btn" class="carousel-btn hover:cursor-pointer border border-blue-700 bg-blue-700 text-center rounded-md py-2.5 hover:bg-blue-700 hover:shadow-lg" 
                    data-img-src="{{ asset('css/images/maldev-search-1.png') }}"
                    data-title="SEARCH" data-description="Effortlessly search hundreds of code snippets"
                    >
                        <svg class="w-6 h-6 text-gray-800 dark:text-white mx-auto" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                        Search
                    </div>
                    <div class="carousel-btn hover:cursor-pointer border border-blue-700 text-center rounded-md py-2.5 hover:bg-blue-700 hover:shadow-lg" 
                    data-img-src="{{ asset('css/images/maldev-search-2.png') }}"
                    data-title="COPY" data-description="Copy your desired code snippet with one click"
                    >
                        <svg class="w-6 h-6 text-gray-800 dark:text-white mx-auto" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m7.708 2.292.706-.706A2 2 0 0 1 9.828 1h6.239A.97.97 0 0 1 17 2v12a.97.97 0 0 1-.933 1H15M6 5v4a1 1 0 0 1-1 1H1m11-4v12a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V9.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 5h5.239A.97.97 0 0 1 12 6Z"/>
                        </svg>
                        Copy
                    </div>
                    <div class="carousel-btn hover:cursor-pointer border border-blue-700 text-center rounded-md py-2.5 hover:bg-blue-700 hover:shadow-lg" 
                    data-img-src="{{ asset('css/images/maldev-search-3.png') }}"
                    data-title="STAR" data-description="Create a personalized list of your most commonly used snippets"
                    >
                        <svg class="w-6 h-6 text-gray-800 dark:text-white mx-auto" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 21 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m11.479 1.712 2.367 4.8a.532.532 0 0 0 .4.292l5.294.769a.534.534 0 0 1 .3.91l-3.83 3.735a.534.534 0 0 0-.154.473l.9 5.272a.535.535 0 0 1-.775.563l-4.734-2.49a.536.536 0 0 0-.5 0l-4.73 2.487a.534.534 0 0 1-.775-.563l.9-5.272a.534.534 0 0 0-.154-.473L2.158 8.48a.534.534 0 0 1 .3-.911l5.294-.77a.532.532 0 0 0 .4-.292l2.367-4.8a.534.534 0 0 1 .96.004Z"/>
                        </svg>
                        Star
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    <!-- end carousel -->

    <!-- Start of timeline -->
    <div class="margin-container mb-[100px]">
        <div class="text-center">
            <h1 class="mb-2 text-3xl tracking-tight text-white font-mono">FEATURES</h1>
            <div class="text-gray-400 w-full text-center font-mono">A couple of reasons why Maldev Academy Code Search is a must for any <br>cyber security professional</div>
        </div>
        <div class="py-3 sm:max-w-xl sm:mx-auto w-full mt-4">
          <div class="relative text-gray-700 antialiased text-sm font-semibold mx-4 sm:mx-0">
            
            <div class="hidden sm:block w-1 bg-gray-700 absolute h-full left-1/2 transform -translate-x-1/2"></div>
      
            <div class="mt-6 sm:mt-0 sm:mb-12">
              <div class="flex flex-col sm:flex-row items-center">
                <div class="flex justify-start w-full mx-auto items-center">
                  <div class="w-full sm:w-1/2 sm:pr-8">
                    <div class="timeline-box p-4 bg-gray-800 border-[1px] border-gray-700 rounded shadow flex flex-col items-center justify-center" data-ball="ball1">
                        <img src="{{ asset('css/images/learning.svg') }}" class="mb-2" width="50px">
                        <h2 class="mb-4 text-xl tracking-tight text-white font-bold">Faster Development</h2>
                        <div class="text-gray-400">Enhance your workflow and save time on development projects by effortlessly searching code snippets.</div>
                    </div>
                  </div>
                </div>
                <div id="ball1" class="timeline-box-ball rounded-full invisible sm:visible bg-gray-900 border-gray-700 border-4 w-8 h-8 absolute left-1/2 -translate-y-4 sm:translate-y-0 transform -translate-x-1/2 flex items-center justify-center">
                </div>
              </div>
            </div>
      
            <div class="mt-6 sm:mt-0 sm:mb-12">
              <div class="flex flex-col sm:flex-row items-center">
                <div class="flex justify-end w-full mx-auto items-center">
                  <div class="w-full sm:w-1/2 sm:pl-8">
                    <div data-ball="ball2" class="timeline-box p-4 bg-gray-800 border-[1px] border-gray-700 rounded shadow flex flex-col items-center justify-center">
                        <img src="{{ asset('css/images/puzzle.svg') }}" class="mb-2" width="50px">
                        <h2 class="mb-4 text-xl tracking-tight text-white font-bold">Easy Code Assembly</h2>
                        <div class="text-gray-400">With each snippet being highly modular, it allows you to assemble different code snippets more easily.</div>
                    </div>
                  </div>
                </div>
                <div id="ball2"class="timeline-box-ball rounded-full invisible sm:visible bg-gray-900 border-gray-700 border-4 w-8 h-8 absolute left-1/2 -translate-y-4 sm:translate-y-0 transform -translate-x-1/2 flex items-center justify-center">
                </div>
              </div>
            </div>
      
            <div class="mt-6 sm:mt-0 sm:mb-12">
              <div class="flex flex-col sm:flex-row items-center">
                <div class="flex justify-start w-full mx-auto items-center">
                  <div class="w-full sm:w-1/2 sm:pr-8">
                    <div data-ball="ball3" class="timeline-box p-4 bg-gray-800 border-[1px] border-gray-700 rounded shadow flex flex-col items-center justify-center">
                        <img src="{{ asset('css/images/quick.svg') }}" class="mb-2" width="50px">
                        <h2 class="mb-4 text-xl tracking-tight text-white font-bold">Enhanced Learning</h2>
                        <div class="text-gray-400">With the integration of the Maldev Academy course, students can conveniently reference course modules.</div>
                    </div>
                  </div>
                </div>
                <div id="ball3" class="timeline-box-ball rounded-full invisible sm:visible bg-gray-900 border-gray-700 border-4 w-8 h-8 absolute left-1/2 -translate-y-4 sm:translate-y-0 transform -translate-x-1/2 flex items-center justify-center">
                </div>
              </div>
            </div>
      
            <div class="mt-6 sm:mt-0">
              <div class="flex flex-col sm:flex-row items-center">
                <div class="flex justify-end w-full mx-auto items-center">
                  <div class="w-full sm:w-1/2 sm:pl-8">
                    <div data-ball="ball4" class="timeline-box p-4 bg-gray-800 border-[1px] border-gray-700 rounded shadow flex flex-col items-center justify-center">
                        <img src="{{ asset('css/images/programming.svg') }}" class="mb-2" width="50px">
                        <h2 class="mb-4 text-xl tracking-tight text-white font-bold">Custom Code</h2>
                        <div class="text-gray-400">Each code snippet is custom built, ensuring readability and clarity in the code</div>
                    </div>
                  </div>
                </div>
                <div id="ball4" class="timeline-box-ball rounded-full invisible sm:visible bg-gray-900 border-gray-700 border-4 w-8 h-8 absolute left-1/2 -translate-y-4 sm:translate-y-0 transform -translate-x-1/2 flex items-center justify-center">
                </div>
              </div>
            </div>
      
          </div>
        </div>
    </div>
    <!-- End timeline -->


        <!-- integration -->
        <div class="margin-container py-20 bg-gradient5 mb-[100px]">
            <div class="text-center">
                <h1 class="mb-2 text-3xl tracking-tight text-white font-mono">Maldev Academy Reference</h1>
                <div class="text-gray-400 w-full text-center font-mono">All snippets reference Maldev Academy modules, where applicable</div>
            </div>
            
            <div class="flex justify-center items-center w-full mt-[25px] px-4">
                <div class="result-item w-full mb-[50px] h-fit border-[1px] border-gray-700 rounded-md p-6 bg-gray-900 max-w-[1000px]">
                    <div class="initial-view w-full flex flex-col lg:flex-row">
                        <div class="result-item-left-content w-full">
                            <div class="flex items-center mb-2">
                                <div class="w-full">
                                    <h2 class="expand-snippet-title text-xl tracking-tight text-white cursor-pointer">Process Creation With PPID Spoofing And Block DLL Policy</h2>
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
                            <div class="flex">
                            <a href="https://maldevacademy.com/modules/47" class="text-orange-600 bg-orange-400/10 hover:border-orange-600 mr-2 border-[1px] border-transparent text-xs font-medium rounded-full py-1 px-3 flex items-center">Module 47</a>
                            <a href="https://maldevacademy.com/modules/89" class="text-red-600 bg-red-400/10 hover:border-red-600 mr-2 border-[1px] border-transparent text-xs font-medium rounded-full py-1 px-3 flex items-center">Module 89</a>
                            <a href="https://maldevacademy.com/modules/90" class="text-red-600 bg-red-400/10 hover:border-red-600 mr-2 border-[1px] border-transparent text-xs font-medium rounded-full py-1 px-3 flex items-center">Module 90</a>
                            <a href="https://maldevacademy.com/modules/91" class="text-red-600 bg-red-400/10 hover:border-red-600 mr-2 border-[1px] border-transparent text-xs font-medium rounded-full py-1 px-3 flex items-center">Module 91</a>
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
            </div>
        </div>

    <!-- Start cards -->
    <div class="margin-container mb-[100px]">
        <div class="text-center">
            <h1 class="mb-2 text-3xl tracking-tight text-white font-mono">AUDIENCE</h1>
            <div class="text-gray-400 w-full text-center font-mono">Understand the benefits for each information security professional</div>
        </div>
        <div class="flex flex-col items-center md:flex-row md:items-start justify-center mt-4 mx-4 sm:mx-0">
            <div id="card-1" class="card p-8 bg-gray-800 border-[1px] border-gray-700 rounded shadow flex flex-col items-center justify-center min-h-[290px] w-[360px] m-4 transform transition-transform duration-200 hover:-translate-y-2" data-color="#D52B3F">
                <svg width="50px" height="50px" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                    <path id="card-1-svg" class="card-svg" d="m204.81 751.25 793.52 7.25-59.797 324.59h-680.58zm15.258 400.42c0.027344 9.457 3.7969 18.523 10.484 25.211 6.6914 6.6914 15.754 10.457 25.215 10.484h691.6c9.457-0.027344 18.52-3.793 25.203-10.48 6.6875-6.6875 10.457-15.746 10.48-25.203v-35.695h-762.95zm346.81-495.47 33.121 61.629 33.121-61.629c1.4883-2.7852 3.3711-5.3398 5.5938-7.582l66.77-67.477v-21.031c-29.266 25.816-64.898 43.344-103.21 50.766-1.5078 0.21875-3.0391 0.21875-4.5469 0-38.312-7.4219-73.945-24.949-103.21-50.766v21.043l66.77 67.477v0.003906c2.2227 2.2383 4.1055 4.7852 5.5938 7.5664zm-241.55-109.64 0.003906-0.003906c-0.48828 0.82812-1.0508 1.6133-1.6836 2.3398l4.207 3.6133 5.332-2.3359v-0.003906c4.1602-1.8242 8.6562-2.7656 13.199-2.7656 1.5391-0.003906 3.0742 0.10547 4.5977 0.32812l110.64 15.637v-33.223c-35.141-35.633-58.863-71.645-61.77-82.105v0.003907c-0.44141-1.5859-0.64062-3.2305-0.59375-4.875l0.63281-22.738zm79.781-199.7c1.9414-3.2891 4.9648-5.7969 8.5547-7.0977l180.73-65.48-0.003906-0.003906c3.625-1.3164 7.5938-1.3164 11.219 0l180.73 65.508c3.5898 1.3008 6.6133 3.8125 8.5547 7.0977l95.938 162.39 16.309-235.35-126.41-158.59-180.73-102.71-180.73 102.71-126.4 158.56 16.309 235.35zm194.89 231.09c80.02-12.898 156.96-116.87 167.76-137.52l-2.0352-73.148-165.73-60.051-165.73 60.051-2.0352 73.148c10.801 20.613 87.742 124.62 167.76 137.52zm138.38-47.848v33.258l110.64-15.602v0.003906c1.5234-0.22266 3.0586-0.33203 4.5977-0.32812 4.543-0.003906 9.0391 0.94141 13.199 2.7656l5.332 2.3359 4.2188-3.6133c-0.63672-0.72656-1.2031-1.5078-1.6953-2.3359l-74.527-126.2 0.63281 22.738c0.050781 1.6445-0.14844 3.2891-0.59375 4.875-2.9414 10.523-26.664 46.473-61.805 82.105zm-2.1484 66.746-74.148 74.918-27.145 50.527 363.68 3.3203c9.7227 0.070312 18.91 4.4453 25.098 11.945 6.1836 7.5 8.7305 17.352 6.9492 26.91l-58.75 318.62h3.5234l110.79-239.3-86.348-199.33-146.26-64.168zm-511.58 486.24-52.332-326.64c-1.5195-9.5117 1.2031-19.211 7.457-26.543 6.25-7.3281 15.398-11.551 25.031-11.551l359.9 3.2852-26.793-49.871-74.148-74.918-117.38-16.562-146.26 64.121-86.348 199.38 110.79 239.36z" fill="#fff" fill-rule="evenodd"/>
                   </svg>
                <h2 class="mb-4 text-xl tracking-tight text-white font-bold mt-2">Red Teamers</h2>
                <div id="card-1-text" class="text-gray-400 text-left">Red teamers often need to build malware as part of their engagements. Our extensive database will speed up the development process.</div>
            </div>
            <div id="card-2" class="card p-8 bg-gray-800 border-[1px] border-gray-700 rounded shadow flex flex-col items-center justify-center min-h-[290px] w-[360px] m-4 transform transition-transform duration-200 hover:-translate-y-2" data-color="#3b6af9">
                <svg width="50px" height="50px" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                    <g id="card-2-svg" class="card-svg" fill="#fff">
                     <path d="m1080.9 154.44c-255.54-7.0195-415-80.699-471.7-112h-0.003906c-5.7305-3.1992-12.707-3.1992-18.438 0-56.781 31.297-216.16 104.98-471.7 112-5.1953 0.26562-10.082 2.5391-13.641 6.332-3.5586 3.7969-5.5078 8.8242-5.4375 14.027v279.2c-0.39453 131.76 34.77 261.18 101.78 374.62 67.016 113.45 163.39 206.71 278.98 269.95l107.24 58.383c7.4805 4.082 16.52 4.082 24 0l107.28-58.379v-0.003906c115.57-63.254 211.95-156.52 278.95-269.96 67.008-113.45 102.16-242.86 101.77-374.62v-279.2c0.070312-5.2031-1.8789-10.23-5.4375-14.027-3.5586-3.793-8.4453-6.0664-13.641-6.332zm-20.922 299.56c0.21484 175.68-66.098 344.93-185.6 473.7l-0.55859 0.60156c-50.242 54.086-108.9 99.695-173.7 135.06l-71.441 38.879c-17.883 9.7891-39.516 9.7891-57.398 0l-71.441-38.879c-64.801-35.363-123.46-80.973-173.7-135.06l-0.55859-0.60156c-119.5-128.77-185.82-298.02-185.6-473.7v-222.5c0.0625-10.137 3.957-19.875 10.902-27.262 6.9414-7.3867 16.422-11.871 26.539-12.559 140.16-7.25 277.64-41.191 405.08-100 11.02-5.4414 23.941-5.4414 34.961 0 127.43 58.809 264.92 92.75 405.08 100 10.117 0.6875 19.598 5.1719 26.539 12.559 6.9453 7.3867 10.84 17.125 10.902 27.262z"/>
                     <path d="m840 320c0 11.047-8.9531 20-20 20s-20-8.9531-20-20 8.9531-20 20-20 20 8.9531 20 20"/>
                     <path d="m900 600c0 11.047-8.9531 20-20 20s-20-8.9531-20-20 8.9531-20 20-20 20 8.9531 20 20"/>
                     <path d="m620 240c0 11.047-8.9531 20-20 20s-20-8.9531-20-20 8.9531-20 20-20 20 8.9531 20 20"/>
                     <path d="m540 400c0 11.047-8.9531 20-20 20s-20-8.9531-20-20 8.9531-20 20-20 20 8.9531 20 20"/>
                     <path d="m980 370.2c-0.003906 21.215-8.3945 41.566-23.34 56.621l-44.922 44.922v-0.003907c-7.5195 7.4805-11.746 17.652-11.738 28.262v43.68c17.938 6.3438 31.805 20.816 37.371 39.008 5.5703 18.191 2.1797 37.945-9.1328 53.242-11.316 15.297-29.215 24.32-48.238 24.32s-36.922-9.0234-48.238-24.32c-11.312-15.297-14.703-35.051-9.1328-53.242 5.5664-18.191 19.434-32.664 37.371-39.008v-43.68c-0.039062-21.211 8.3984-41.562 23.441-56.52l44.82-44.82c7.4961-7.5781 11.715-17.801 11.738-28.461v-146.5c-110.37-12.895-218.21-42.102-320-86.66v46.641c17.938 6.3438 31.805 20.816 37.371 39.008 5.5703 18.191 2.1797 37.945-9.1328 53.242-11.316 15.297-29.215 24.32-48.238 24.32s-36.922-9.0234-48.238-24.32c-11.312-15.297-14.703-35.051-9.1328-53.242 5.5664-18.191 19.434-32.664 37.371-39.008v-46.68c-101.79 44.605-209.62 73.852-320 86.781v146.42c0.03125 10.711 4.293 20.977 11.859 28.562l44.68 44.699c15.051 14.961 23.5 35.316 23.461 56.539v43.68c17.938 6.3438 31.805 20.816 37.371 39.008 5.5703 18.191 2.1797 37.945-9.1328 53.242-11.316 15.297-29.215 24.32-48.238 24.32s-36.922-9.0234-48.238-24.32c-11.312-15.297-14.703-35.051-9.1328-53.242 5.5664-18.191 19.434-32.664 37.371-39.008v-43.68c0.007812-10.617-4.2266-20.797-11.762-28.281l-44.781-44.781 0.003907 0.003906c-15.012-15.074-23.445-35.473-23.461-56.742v-142c-13 1.2656-26.273 2.3672-39.82 3.3008l-0.17969 222.5c-0.19141 147.21 49.117 290.2 140 406v-120c0-7.1445 3.8125-13.746 10-17.32 6.1875-3.5742 13.812-3.5742 20 0 6.1875 3.5742 10 10.176 10 17.32v165.84c18.805 19.801 38.844 38.395 60 55.66v-394.9c-0.011719-12.98-4.2227-25.609-12-36l-28-37.16c-12.973-17.316-19.992-38.367-20-60v-57.121c-17.938-6.3438-31.805-20.816-37.371-39.008-5.5703-18.191-2.1797-37.945 9.1328-53.242 11.316-15.297 29.215-24.32 48.238-24.32s36.922 9.0234 48.238 24.32c11.312 15.297 14.703 35.051 9.1328 53.242-5.5664 18.191-19.434 32.664-37.371 39.008v57.078c0.011719 12.98 4.2227 25.609 12 36l28 37.16c12.973 17.316 19.992 38.367 20 60v424.94c12.961 9 26.293 17.535 40 25.602v-560.78c-17.938-6.3438-31.805-20.816-37.371-39.008-5.5703-18.191-2.1797-37.945 9.1328-53.242 11.316-15.297 29.215-24.32 48.238-24.32s36.922 9.0234 48.238 24.32c11.312 15.297 14.703 35.051 9.1328 53.242-5.5664 18.191-19.434 32.664-37.371 39.008v583.4l40 21.781v-341.5c0-7.1445 3.8125-13.746 10-17.32 6.1875-3.5742 13.812-3.5742 20 0 6.1875 3.5742 10 10.176 10 17.32v341.5l40-21.781v-583.4c-17.938-6.3438-31.805-20.816-37.371-39.008-5.5703-18.191-2.1797-37.945 9.1328-53.242 11.316-15.297 29.215-24.32 48.238-24.32s36.922 9.0234 48.238 24.32c11.312 15.297 14.703 35.051 9.1328 53.242-5.5664 18.191-19.434 32.664-37.371 39.008v560.78c13.707-8.0781 27.039-16.613 40-25.602v-424.9c0-21.637 7.0195-42.691 20-60l28-37.301c7.7891-10.387 12-23.02 12-36v-56.98c-17.938-6.3438-31.805-20.816-37.371-39.008-5.5703-18.191-2.1797-37.945 9.1328-53.242 11.316-15.297 29.215-24.32 48.238-24.32s36.922 9.0234 48.238 24.32c11.312 15.297 14.703 35.051 9.1328 53.242-5.5664 18.191-19.434 32.664-37.371 39.008v57.078c0 21.637-7.0195 42.691-20 60l-28 37.301c-7.7891 10.387-12 23.02-12 36v394.8c21.156-17.266 41.195-35.859 60-55.66v-165.84c0-7.1445 3.8125-13.746 10-17.32 6.1875-3.5742 13.812-3.5742 20 0 6.1875 3.5742 10 10.176 10 17.32v120.14c90.883-115.8 140.19-258.8 140-406v-222.64c-13.613-0.92188-26.945-2.0195-40-3.3008z"/>
                     <path d="m400 320c0 11.047-8.9531 20-20 20s-20-8.9531-20-20 8.9531-20 20-20 20 8.9531 20 20"/>
                     <path d="m340 600c0 11.047-8.9531 20-20 20s-20-8.9531-20-20 8.9531-20 20-20 20 8.9531 20 20"/>
                     <path d="m700 400c0 11.047-8.9531 20-20 20s-20-8.9531-20-20 8.9531-20 20-20 20 8.9531 20 20"/>
                    </g>
                </svg>
                <h2 class="mb-4 text-xl tracking-tight text-white font-bold mt-2">Blue Teamers</h2>
                <div class="text-gray-400 text-left">Defenders may need to simulate malware to test their defenses or simply understand how they work in order to take detective or preventive measures.</div>
            </div>
            <div id="card-3" class="card p-8 bg-gray-800 border-[1px] border-gray-700 rounded shadow flex flex-col items-center justify-center min-h-[290px] w-[360px] m-4 transform transition-transform duration-200 hover:-translate-y-2" data-color="#8E3CD0">
                <svg width="50px" height="50px" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                    <g id="card-3-svg" class="card-svg" fill="#fff">
                     <path d="m840 166.57c-186.27-186.27-487.16-186.27-673.43 0-186.27 186.27-186.27 488.06 0 673.43 181.79 181.79 474.62 186.27 661.79 11.641l71.641 71.641-51.043 51.043 173.73 173.73c34.926 34.926 90.449 34.926 125.38 0 34.926-34.926 34.926-90.449 0-125.38l-173.73-173.73-51.043 51.043-71.641-71.641c174.62-187.16 171.04-479.99-11.648-661.79zm253.43 902.69-23.285 23.285-67.164-67.164 23.285-23.285zm-83.285-83.285-23.285 23.285-23.285-23.285 23.285-23.285zm-63.582-63.582 23.285 23.285-23.285 23.285-23.285-23.285zm-831.04-419.1c0-214.03 173.73-387.76 387.76-387.76s387.76 173.73 387.76 387.76c-0.003906 214.03-173.73 387.76-387.76 387.76-214.03 0-387.76-173.73-387.76-387.76z"/>
                     <path d="m604.48 504.18v-36.715l53.73-25.074 30.449-102.09-21.492-6.2695-26.867 92.238-34.926 16.121v-15.223h-206.86v13.434l-32.238-15.223-26.867-92.238-21.492 7.1602 29.551 102.98 51.043 23.285v38.508h-55.523l-59.105 74.328 17.91 14.328 51.941-66.27h43.879l0.007812 9.8516c0 17.016 4.4766 33.133 11.641 47.461l-55.523 39.402v96.715h22.387l0.003906-85.07 45.672-32.238c18.805 22.387 47.461 36.715 78.805 36.715 32.238 0 61.793-15.223 80.598-38.508l47.461 34.031v85.074h22.387v-96.715l-58.207-41.195c7.1641-13.434 10.746-29.551 10.746-45.672v-9.8516h47.461l51.941 66.27 17.91-14.328-59.105-74.328h-57.312z"/>
                     <path d="m594.62 270.45-12.539-18.805c-15.223 9.8516-35.82 26.867-50.148 55.523-5.375 10.746-8.957 21.492-11.641 32.238-5.375-1.793-11.641-2.6875-17.91-2.6875s-11.641 0.89453-17.91 2.6875c-2.6875-11.641-6.2695-22.387-11.641-32.238-14.328-28.656-34.926-45.672-50.148-55.523l-10.746 18.805c12.539 8.0586 30.449 22.387 42.09 46.566 5.375 9.8516 8.957 20.598 10.746 32.238-17.91 12.539-30.449 33.133-30.449 56.418h137.91c0-23.285-11.641-44.777-30.449-56.418 1.793-10.746 5.375-21.492 10.746-32.238 12.539-23.285 29.555-38.508 42.09-46.566z"/>
                     <path d="m503.29 187.16v-20.598c-185.38 0-336.71 151.34-336.71 336.71h20.598c-0.003907-174.62 141.49-316.12 316.12-316.12z"/>
                    </g>
                   </svg>
                <h2 class="mb-4 text-xl tracking-tight text-white font-bold mt-2">Malware Analysts</h2>
                <div class="text-gray-400 text-left">Malware Analysts require an in-depth understanding of malware techniques and evasive capibilities to ease the process of malware analysis.</div>
            </div> 
        </div>
        <div class="flex flex-col items-center md:flex-row md:items-start justify-center">
            <div id="card-4" class="card p-8 bg-gray-800 border-[1px] border-gray-700 rounded shadow flex flex-col items-center justify-center min-h-[290px] w-[360px] m-4 transform transition-transform duration-200 hover:-translate-y-2" data-color="#4C25E1">
                <svg width="50px" height="50px" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                    <g id="card-6-svg" class="card-svg" fill="#fff">
                     <path d="m689.52 591.92c-8.8398-31.359-29.238-57.281-57.441-72.879-27.641-15.281-59.52-18.84-89.719-9.9609-62.879 18.48-99.32 85.48-81.32 149.44 44.078 156.56 199.84 298.68 346.36 417.04 3.7227 2.9961 8.1602 4.4375 12.562 4.4375 5.8398 0 11.641-2.5195 15.602-7.4414 6.9219-8.6016 5.5586-21.199-3-28.121-141.64-114.4-291.96-251.04-333-396.8-12.121-42.922 12.16-87.879 54.039-100.2 19.961-5.8789 40.922-3.4805 59.121 6.6016 18.762 10.398 32.359 27.68 38.281 48.719 27.039 95.762 165.24 222.96 276.44 312.76 8.5586 7 21.16 5.6406 28.121-2.9609 6.9219-8.6016 5.6016-21.199-3-28.121-150.8-121.84-244.21-225.68-263.05-292.52z"/>
                     <path d="m878.08 530.8c-51.238-165.36-225.12-260.8-389.2-212.92-81.32 23.879-148.64 78.602-189.52 154.04-41.52 76.559-51.32 160.4-28.281 242.36 35.961 127.52-47.84 190.96-97.16 206.64-10.52 3.3594-16.32 14.602-13 25.121 2.7227 8.5195 10.602 13.961 19.082 13.961 2 0 4.0391-0.32031 6-0.92188 86.398-27.559 161.96-119.28 123.52-255.64-20.16-71.719-11.559-145.2 24.922-212.44 35.801-66 94.641-113.84 165.6-134.68 144.4-42 297.16 42.922 340.76 189.4 0.44141 1.5195 1.0781 3 1.8789 4.3594 2 3.4414 7.3594 12.641 164.36 145.2 8.4805 7.0781 21.078 6 28.199-2.3984 7.1211-8.4414 6.0781-21.039-2.3594-28.16-67.922-57.395-144-123-154.8-133.91z"/>
                     <path d="m784.48 564c-16.199-57.52-53.602-104.92-105.2-133.52-50.52-28-108.84-34.559-164.24-18.359-111.56 32.762-175.72 150.16-149.24 273.08 50.281 233.8-5.5195 301.76-111.88 335.72-10.52 3.3594-16.32 14.602-13 25.16 2.7148 8.4805 10.594 13.922 19.074 13.922 2 0 4.0781-0.32031 6.0391-0.96094 146.96-46.879 187.16-157.68 138.84-382.32-22-102.24 30.199-199.48 121.36-226.24 45-13.078 92.441-7.8008 133.64 14.961 42.199 23.398 72.762 62.238 86.078 109.36 11.398 40.48 37.84 92.398 221.44 240.72 8.6406 7 21.199 5.6406 28.16-2.9609 6.9219-8.6016 5.5586-21.199-3-28.121-189.08-152.76-200.96-195.12-208.08-220.44z"/>
                     <path d="m856.92 919c-85.078-65.68-227.52-175.56-262.36-299.16-3-10.641-14-16.801-24.68-13.84-10.641 3-16.84 14.039-13.84 24.68 38.441 136.32 187.44 251.28 276.48 319.96 23.559 18.16 43.922 33.879 53.199 43.359 3.918 4 9.0781 6 14.277 6 5.0391 0 10.078-1.9219 13.961-5.6406 7.9219-7.7188 8.0391-20.398 0.32031-28.281-11.242-11.477-31.602-27.199-57.359-47.078z"/>
                     <path d="m734.28 1100.7c-29.68-40.078-74.602-100.68-134.28-100.68-15.641 0-30.039 6.2812-41.559 18.199-40.879 42.078-38.801 150.2-38.441 162.4 0.32031 10.844 9.1992 19.402 19.961 19.402h0.64062c11.039-0.35938 19.719-9.6016 19.398-20.602-1.1992-39.559 5.1602-110.76 27.16-133.4 5.1992-5.3203 9.5586-6 12.84-6 39.52 0 77.238 50.84 102.16 84.52 9.1992 12.398 17.121 22.961 23.52 29.48 7.7617 7.9609 20.441 7.9609 28.32 0.32031 7.8789-7.7188 8-20.398 0.28125-28.281-5.4805-5.5977-12.121-14.719-20-25.359z"/>
                     <path d="m454 840.88c-10.52 3.3203-16.398 14.52-13.121 25.078 20.641 66-20.641 233-87.199 255.04-10.48 3.4805-16.16 14.801-12.68 25.281 2.8008 8.4023 10.602 13.723 19 13.723 2.0781 0 4.1992-0.32031 6.2383-1.0391 91.68-30.359 139.32-220.16 112.8-304.96-3.2773-10.559-14.438-16.48-25.039-13.121z"/>
                     <path d="m180 643.48c11.039 0 20-8.9609 19.961-20 0-211.44 168.36-383.48 375.28-383.48 203.36 0 274.32 114.16 331.32 205.84 32.641 52.48 60.84 97.84 107.12 113.16 10.52 3.5586 21.84-2.1602 25.281-12.68 3.4805-10.52-2.1992-21.801-12.68-25.281-32.52-10.801-57.199-50.441-85.719-96.32-58.961-94.84-139.72-224.72-365.28-224.72-228.96 0-415.28 189.96-415.28 423.48 0 11.039 8.9609 20 20 20z"/>
                     <path d="m200 820c3.3594 0 6.8008-0.83984 9.9609-2.6406 9.6016-5.5195 12.879-17.762 7.3984-27.32-6.7188-11.719-17.359-35.68-17.359-50.039 0-11.039-8.9609-20-20-20s-20 8.9609-20 20c0 29.719 20.359 65.922 22.641 69.961 3.7188 6.4375 10.438 10.039 17.359 10.039z"/>
                     <path d="m193.32 268.48c9.4805 5.6797 21.758 2.5195 27.398-6.9609 21.84-36.719 129.08-141.52 328.68-141.52 191.76 0 328.64 99.879 353.4 141.52 3.7188 6.3203 10.398 9.8008 17.199 9.8008 3.4805 0 7-0.92187 10.238-2.8398 9.4805-5.6406 12.602-17.922 6.9609-27.398-33.395-56.16-181.43-161.08-387.75-161.08-219.28 0-336.44 116.28-363.08 161.08-5.6406 9.4805-2.5195 21.762 6.9609 27.402z"/>
                     <path d="m336.6 88.641c11.238-5.1211 20.758-10.121 29.797-14.84 37.48-19.602 64.52-33.762 184.24-33.762 134.36 0 183.84 18.762 236.28 38.641 9.4414 3.5586 18.879 7.1602 28.84 10.641 2.1602 0.76172 4.3984 1.1211 6.6016 1.1211 8.2383 0 15.961-5.1602 18.879-13.398 3.6797-10.441-1.8008-21.84-12.238-25.48-9.6406-3.3984-18.801-6.8789-27.922-10.32-53.477-20.281-108.8-41.242-250.48-41.242-129.52 0-161.84 16.879-202.76 38.32-8.4414 4.4414-17.359 9.1211-27.879 13.918-10.039 4.6016-14.48 16.48-9.8828 26.523 4.6016 10.039 16.441 14.398 26.523 9.8789z"/>
                     <path d="m1000.9 425.96c2.6797 8.5586 10.559 14.039 19.078 14.039 1.9609 0 4-0.28125 5.9219-0.92188 10.559-3.2812 16.398-14.52 13.121-25.039-13-41.48-50.078-99.719-51.641-102.2-5.9609-9.2812-18.32-12-27.602-6.0781-9.3203 5.9219-12 18.32-6.0781 27.602 0.35547 0.55859 35.797 56.238 47.199 92.598z"/>
                    </g>
                </svg>
                <h2 class="mb-4 text-xl tracking-tight text-white font-bold mt-2">Digital Forensics</h2>
                <div class="text-gray-400">Digital forensics and incident responders routinely encounter different types of malware and need to understand the underlying techniques.</div>
            </div>
            <div id="card-5" class="card p-8 bg-gray-800 border-[1px] border-gray-700 rounded shadow flex flex-col items-center justify-center min-h-[290px] w-[360px] m-4 transform transition-transform duration-200 hover:-translate-y-2" data-color="#9B9B9B">
                <svg width="50px" height="50px" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                    <g id="card-4-svg" class="card-svg" fill="#fff">
                     <path d="m979.61 1098v-674.33l-375.8 127.88v546.44h-27.465v-847.9h-375.8v847.9h-52v27.465h902.92v-27.465h-71.848zm-168.31-510.83c0-7.5781 6.1562-13.73 13.73-13.73h112.11c7.5781 0 13.73 6.1562 13.73 13.73v92.641c0 7.5781-6.1562 13.73-13.73 13.73h-112.11c-7.5781 0-13.73-6.1562-13.73-13.73zm0 170.94c0-7.5781 6.1562-13.73 13.73-13.73h112.11c7.5781 0 13.73 6.1562 13.73 13.73v92.656c0 7.5781-6.1562 13.73-13.73 13.73h-112.11c-7.5781 0-13.73-6.1562-13.73-13.73zm0 182.68c0-7.5781 6.1562-13.73 13.73-13.73h112.11c7.5781 0 13.73 6.1562 13.73 13.73v92.656c0 7.5781-6.1562 13.73-13.73 13.73h-112.11c-7.5781 0-13.73-6.1562-13.73-13.73zm-178.75-353.62c0-7.5781 6.1562-13.73 13.73-13.73h112.11c7.5781 0 13.73 6.1562 13.73 13.73v92.641c0 7.5781-6.1562 13.73-13.73 13.73h-112.11c-7.5781 0-13.73-6.1562-13.73-13.73zm0 170.94c0-7.5781 6.1562-13.73 13.73-13.73h112.11c7.5781 0 13.73 6.1562 13.73 13.73v92.656c0 7.5781-6.1562 13.73-13.73 13.73h-112.11c-7.5781 0-13.73-6.1562-13.73-13.73zm0 182.68c0-7.5781 6.1562-13.73 13.73-13.73h112.11c7.5781 0 13.73 6.1562 13.73 13.73v92.656c0 7.5781-6.1562 13.73-13.73 13.73h-112.11c-7.5781 0-13.73-6.1562-13.73-13.73zm-224.52-628.95c0-7.5781 6.1562-13.73 13.73-13.73h112.11c7.5781 0 13.73 6.1562 13.73 13.73v92.656c0 7.5781-6.1562 13.73-13.73 13.73h-112.11c-7.5781 0-13.73-6.1562-13.73-13.73zm0 182.68c0-7.5781 6.1562-13.73 13.73-13.73h112.11c7.5781 0 13.73 6.1562 13.73 13.73v92.656c0 7.5781-6.1562 13.73-13.73 13.73h-112.11c-7.5781 0-13.73-6.1562-13.73-13.73zm0 182.68c0-7.5781 6.1562-13.73 13.73-13.73h112.11c7.5781 0 13.73 6.1562 13.73 13.73v92.656c0 7.5781-6.1562 13.73-13.73 13.73h-112.11c-7.5781 0-13.73-6.1562-13.73-13.73zm-178.77-365.36c0-7.5781 6.1562-13.73 13.73-13.73h112.12c7.5781 0 13.73 6.1562 13.73 13.73v92.656c0 7.5781-6.1562 13.73-13.73 13.73h-112.12c-7.5781 0-13.73-6.1562-13.73-13.73zm0 182.68c0-7.5781 6.1562-13.73 13.73-13.73h112.12c7.5781 0 13.73 6.1562 13.73 13.73v92.656c0 7.5781-6.1562 13.73-13.73 13.73h-112.12c-7.5781 0-13.73-6.1562-13.73-13.73zm0 182.68c0-7.5781 6.1562-13.73 13.73-13.73h112.12c7.5781 0 13.73 6.1562 13.73 13.73v92.656c0 7.5781-6.1562 13.73-13.73 13.73h-112.12c-7.5781 0-13.73-6.1562-13.73-13.73zm228.08 420.81v-249.77h-66.465v97.27c10.215 5.1172 17.422 15.426 17.422 27.613 0 12.191-7.2031 22.496-17.422 27.613v97.27h-27.465l0.003907-97.27c-10.215-5.1172-17.422-15.426-17.422-27.613 0-12.191 7.2031-22.496 17.422-27.613v-97.27h-66.465v249.77h-27.465v-263.5c0-7.5781 6.1562-13.73 13.73-13.73h187.86c7.5781 0 13.73 6.1562 13.73 13.73v263.5z"/>
                     <path d="m256.73 690.93h84.66v65.191h-84.66z"/>
                     <path d="m694.55 128.62h91.551v64.305h-91.551z"/>
                     <path d="m694.55 326.01h91.551v64.305h-91.551z"/>
                     <path d="m256.73 508.25h84.66v65.191h-84.66z"/>
                     <path d="m256.73 325.57h84.66v65.191h-84.66z"/>
                     <path d="m435.5 325.57h84.641v65.191h-84.641z"/>
                     <path d="m435.5 690.93h84.641v65.191h-84.641z"/>
                     <path d="m603.8 236.37v286.16l251.51-85.582v-362.41h-438.24v148.11h173c7.5781-0.003906 13.73 6.1523 13.73 13.73zm63.281-121.48c0-7.5781 6.1523-13.73 13.73-13.73h119.01c7.5781 0 13.73 6.1562 13.73 13.73v91.766c0 7.5781-6.1562 13.73-13.73 13.73h-119.01c-7.5781 0-13.73-6.1562-13.73-13.73zm0 197.38c0-7.5781 6.1523-13.73 13.73-13.73h119.01c7.5781 0 13.73 6.1562 13.73 13.73v91.766c0 7.5781-6.1562 13.73-13.73 13.73h-119.01c-7.5781 0-13.73-6.1562-13.73-13.73zm-94.098-133.75v-43.344h-111.5c-7.5781 0-13.73-6.1562-13.73-13.73 0-7.5781 6.1562-13.73 13.73-13.73h125.23c7.5781 0 13.73 6.1562 13.73 13.73v57.074c0 7.5781-6.1562 13.73-13.73 13.73-7.5781 0-13.734-6.1523-13.734-13.73z"/>
                     <path d="m435.5 508.25h84.641v65.191h-84.641z"/>
                     <path d="m660.01 600.91h84.641v65.176h-84.641z"/>
                     <path d="m660.01 771.85h84.641v65.191h-84.641z"/>
                     <path d="m838.77 600.91h84.641v65.176h-84.641z"/>
                     <path d="m838.77 771.85h84.641v65.191h-84.641z"/>
                     <path d="m660.01 954.52h84.641v65.191h-84.641z"/>
                     <path d="m838.77 954.52h84.641v65.191h-84.641z"/>
                    </g>
                </svg>
                <h2 class="mb-4 text-xl tracking-tight text-white font-bold mt-2">Organizations</h2>
                <div class="text-gray-400">Organizations must train their information security team in identifying malware, understanding malware techniques and re-creating PoCs for internal testing.</div>
            </div>
            <div id="card-6" class="card p-8 bg-gray-800 border-[1px] border-gray-700 rounded shadow flex flex-col items-center justify-center min-h-[290px] w-[360px] m-4 transform transition-transform duration-200 hover:-translate-y-2" data-color="#000">
                <svg width="50px" height="50px" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                    <g id="card-6-svg" class="card-svg" fill="#fff">
                     <path d="m762.39 475.12c0 85.121-69.004 154.12-154.12 154.12-85.121 0-154.12-69.004-154.12-154.12s69.004-154.12 154.12-154.12c85.121 0 154.12 69.004 154.12 154.12"/>
                     <path d="m364.24 928.43h488.08c-2.6641-147.23-110.79-265.73-244.03-265.73-133.24 0-241.39 118.5-244.05 265.73z"/>
                     <path d="m1132.9 386.59c0 63.52-51.492 115.02-115.01 115.02-63.52 0-115.02-51.496-115.02-115.02 0-63.52 51.496-115.01 115.02-115.01 63.52 0 115.01 51.492 115.01 115.01"/>
                     <path d="m835.76 724.88h364.24c-1.9883-109.88-82.688-198.3-182.12-198.3-99.434 0-180.13 88.426-182.12 198.3z"/>
                     <path d="m297.13 386.59c0 63.52-51.496 115.02-115.02 115.02-63.52 0-115.01-51.496-115.01-115.02 0-63.52 51.492-115.01 115.01-115.01 63.52 0 115.02 51.492 115.02 115.01"/>
                     <path d="m182.12 526.57c-99.43 0-180.13 88.426-182.12 198.3h364.24c-1.9883-109.88-82.688-198.3-182.12-198.3z"/>
                    </g>
                </svg>
                <h2 class="mb-4 text-xl tracking-tight text-white font-bold mt-2">Students</h2>
                <div class="text-gray-400">Students aspiring to pursue careers in the information security domain can kickstart their professional journey by gaining insights into malware development & techniques.</div>
            </div>
        </div>
    </div>
    <!-- End cards -->

    {{-- <div class="bg-gradient-to-b from-custom1 via-custom2 via-custom3 via-custom4 to-custom5 h-[200px] w-full">
        <!-- Your content here -->
      </div> --}}
    
    
    <!-- ending  -->
    @guest
    <div class="margin-container pt-8 pb-[100px] bg-gradient5">
        <div class="text-center">
            <h1 class="mb-2 text-3xl tracking-tight text-white font-mono">GET STARTED</h1>
            <div class="text-gray-400 w-full text-center font-mono">Subscribe now to access hundreds of malware code snippets & techniques</div>
        </div>
        <div class="flex flex-col md:flex-row justify-center items-center space-y-4 md:space-y-0 md:space-x-4 mt-[50px]">
            <a href="{{route('register')}}" class="text-white inline-flex w-[300px] justify-center outline-none font-medium rounded-lg text-lg px-5 py-2.5 text-center dark:bg-blue-700 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                Create an account
            </a>
            <a href="{{route('pricing')}}" class="text-white inline-flex w-[300px] justify-center outline-none font-medium rounded-lg text-lg px-5 py-2.5 text-center dark:bg-transparent-600 dark:border-blue-600 border-[1px] dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                Pricing
            </a>
        </div>
    </div>
    @endguest
    @auth
    @if(auth()->user()->hasActiveSubscription())
    <div class="margin-container pt-8 pb-[100px] bg-gradient5">
        <div class="text-center">
            <h1 class="mb-2 text-3xl tracking-tight text-white font-mono">START SEARCHING</h1>
            <div class="text-gray-400 w-full text-center font-mono">You're ready to start searching</div>
        </div>
        <div class="flex flex-col md:flex-row justify-center items-center space-y-4 md:space-y-0 md:space-x-4 mt-[50px] mx-4">
            <form action="{{route('search')}}" class="flex flex-col items-center justify-center w-full font-mono">
                <div class="relative flex w-full sm:w-[600px] border border-solid border-gray-700 rounded-3xl">
                <i class="absolute fa fa-search text-gray-400 top-[14px] left-4 z-20"></i>
                <input
                    placeholder="Anti-Debugging"
                    type="search"
                    name="q" autocomplete="off"
                    maxlength="85"
                    class="relative m-0 -mr-0.5 h-[46px] w-full rounded-l-3xl  bg-transparent px-10 py-[0.25rem] font-normal leading-[1.6] text-white outline-none focus:bg-gray-800 focus:border-r focus:border-gray-700"
                    aria-label="Search" />
                    <button
                        class=" w-[70px] bg-gray-800 flex items-center justify-center rounded-r-3xl px-6 py-2.5 text-white hover:bg-gray-700"
                        type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                        <path
                            fill-rule="evenodd"
                            d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z"
                            clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
                <div class="flex justify-start my-2 w-full sm:w-[550px]">
                    <div class="relative flex w-full mx-8 sm:mx-0 h-[16px] min-h-[16px]">
                       {{-- Place holder for the spacing --}}
                    </div>
                </div>
                <div class="search-options">
                    <div class="flex flex-row space-x-4 justify-center">
                        <span class="flex items-center space-x-1 relative">
                            <input type="checkbox" name="expand" value="true" class="accent-blue-700">
                            <label for="collapseCheckbox" class="text-xs mt-1">Expand</label>
                        </span>
                        <span class="flex items-center space-x-1">
                          <input type="checkbox" name="codeSearch" value="true" class="accent-blue-700">
                          <label for="codeSearchCheckbox" class="text-xs mt-1">Code Search</label>
                        </span>
                      </div>
                </div>
            </form>  
        </div>
    </div>
    @else
    <div class="margin-container pt-8 pb-[100px] bg-gradient5">
        <div class="text-center">
            <h1 class="mb-2 text-3xl tracking-tight text-white font-mono">You're Almost There</h1>
            <div class="text-gray-400 w-full text-center font-mono">Activate your account to access hundreds of techniques and code snippets</div>
        </div>
        <div class="flex flex-col md:flex-row justify-center items-center space-y-4 md:space-y-0 md:space-x-4 mt-[50px]">
            <a href="{{route('pricing')}}" class="text-white inline-flex w-[300px] justify-center outline-none font-medium rounded-lg text-lg px-5 py-2.5 text-center dark:bg-blue-700 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                Select a Plan
            </a>
        </div>
    </div>
    @endif
    @endauth
    
</div>
@include('partials.footer')
@endsection

@section('js-files')
<script src="{{ asset('js/main.js?v=2') }}"></script>
{{-- Include the search.js which deals with the search bar --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var script = document.createElement("script");
        script.src = "{{ asset('js/searchBar.js') }}"
        document.head.appendChild(script);
    });
</script>
@endsection