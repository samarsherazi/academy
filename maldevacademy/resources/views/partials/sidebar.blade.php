<style>
/* Custom class for hiding the scrollbar */
.hide-scrollbar::-webkit-scrollbar {
    display: none; /* for Chrome, Safari, and Opera */
}

.hide-scrollbar {
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: none;  /* Firefox */
}
</style>
@if(request()->is('search'))
<div class="lg:sticky lg:top-0 z-30 lg:pb-12 flex flex-row bg-gray-900 flex-wrap lg:flex-nowrap items-center justify-between pl-6 pr-6 lg:pl-16 lg:pr-6 py-2">
  <!-- Menu Button (for smaller screens) -->
  <button id="toggle-sidebar" type="button" class="p-2 text-sm text-gray-500 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600 lg:hidden order-1">
      <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
          <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"></path>
      </svg>
  </button>

  <!-- Logo (centered on smaller screens) -->
  <div class="flex items-center order-2 lg:order-1">
    <a href="{{ route('main') }}" class="">
      <img class="w-[130px] min-w-[130px]" src="{{ asset('css/images/maldev-logo.png') }}" alt="Logo">
    </a> 
  </div>

   
    @guest
    <!-- Login Button (for smaller screens) -->
    <a href="{{route('login')}}" class="text-white bg-blue-700 hover:bg-blue-600 font-medium rounded-lg text-sm px-5 py-2 text-center lg:hidden order-3">
        Login
    </a>
    @endguest
    @auth
    <!-- Container for the button and the dropdown -->
    <div class="relative lg:hidden order-3">
      <button type="button" class="flex items-center p-2 w-full text-base font-normal rounded-lg transition duration-75 group text-white hover:bg-gray-700" aria-controls="dropdown-account-sm" data-collapse-toggle="dropdown-account-sm">
          <svg class="w-6 h-6 transition duration-75 text-gray-400 group-hover:text-white" fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
              <g>
                  <path d="m850 325c0 138.07-111.93 250-250 250s-250-111.93-250-250 111.93-250 250-250 250 111.93 250 250"/>
                  <path d="m183.34 1025c0 26.523 10.535 51.957 29.289 70.711 18.754 18.754 44.191 29.289 70.711 29.289h633.34c26.52 0 51.957-10.535 70.711-29.289 18.75-18.754 29.289-44.191 29.289-70.711 0-70.215-18.484-139.19-53.59-200-35.109-60.809-85.602-111.3-146.41-146.41-60.809-35.105-129.79-53.59-200-53.59h-33.34c-106.09 0-207.83 42.145-282.84 117.16-75.016 75.016-117.16 176.76-117.16 282.84z"/>
              </g>
          </svg>
          <span class="flex-1 ml-3 text-left whitespace-nowrap">Profile</span>
          <svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
      </button>
      <!-- Dropdown Menu -->
      <ul id="dropdown-account-sm" class="hidden absolute left-0 w-full bg-gray-800 py-2 space-y-2 mt-1 rounded-lg shadow-lg z-10">
        @if(auth()->check() && auth()->user()->hasActiveSubscription())
        <li>
          <div class="flex items-center p-2 pl-8 w-full text-base text-green-600 bg-green-400/10 font-normal">Active</div>
        </li> 
        @else
        <li>
          <div class="flex items-center p-2 pl-8 w-full text-base text-red-600 bg-red-400/10 font-normal">Inactive</div>
        </li>
        @endif
        @if(auth()->check() && auth()->user()->hasActiveSubscription())
        <li>
          <a href="{{route('viewStarred')}}" class="flex items-center p-2 pl-8 w-full text-base font-normal text-white transition duration-75 hover:bg-gray-700">Starred</a>
        </li>
        @endif
        <li>
          <a href="{{route('billingView')}}" class="flex items-center p-2 pl-9 w-full text-base font-normal text-white transition duration-75 hover:bg-gray-700">Billing</a>
        </li>  
        <li>
            <a href="{{route('viewProfile')}}" class="flex items-center p-2 pl-8 w-full text-base font-normal text-white transition duration-75 hover:bg-gray-700">Settings</a>
        </li>
        <li>
            <!-- Logout Form -->
            <form id="logout-form" action="/logout" method="POST" style="display: none;">
                @csrf
            </form>
            <button onclick="document.getElementById('logout-form').submit();" class="flex items-center p-2 pl-9 w-full text-base font-normal text-white transition duration-75 hover:bg-gray-700">
                Logout
            </button>
        </li>
      </ul>
    </div>
    @endauth
    

  <!-- Container for Menu and Login Button (for larger screens) -->
  <div class="hidden lg:flex order-4 lg:order-2">
      <!-- Menu Button (for larger screens) -->
      <button id="toggle-sidebar-small" type="button" class="p-2 text-sm text-gray-500 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
          <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
              <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"></path>
          </svg>
      </button>

      @guest
      <!-- Login Button (for larger screens) -->
      <a href="{{route('login')}}" class="text-white bg-blue-700 hover:bg-blue-600 font-medium rounded-lg text-sm px-5 py-2.5 text-center ml-0 lg:ml-4 dark:focus:ring-blue-800">
          Login
      </a>
      @endguest
      @auth
      @auth
      <!-- Container for the button and the dropdown -->
      <div class="relative">
        <button type="button" class="flex items-center p-2 w-full text-base font-normal rounded-lg transition duration-75 group text-white hover:bg-gray-700" aria-controls="dropdown-account" data-collapse-toggle="dropdown-account">
            <svg class="w-6 h-6 transition duration-75 text-gray-400 group-hover:text-white" fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                <g>
                    <path d="m850 325c0 138.07-111.93 250-250 250s-250-111.93-250-250 111.93-250 250-250 250 111.93 250 250"/>
                    <path d="m183.34 1025c0 26.523 10.535 51.957 29.289 70.711 18.754 18.754 44.191 29.289 70.711 29.289h633.34c26.52 0 51.957-10.535 70.711-29.289 18.75-18.754 29.289-44.191 29.289-70.711 0-70.215-18.484-139.19-53.59-200-35.109-60.809-85.602-111.3-146.41-146.41-60.809-35.105-129.79-53.59-200-53.59h-33.34c-106.09 0-207.83 42.145-282.84 117.16-75.016 75.016-117.16 176.76-117.16 282.84z"/>
                </g>
            </svg>
            <span class="flex-1 ml-3 text-left whitespace-nowrap">Profile</span>
            <svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
        </button>
        <!-- Dropdown Menu -->
        <ul id="dropdown-account" class="hidden absolute left-0 w-full bg-gray-800 py-2 space-y-2 mt-1 rounded-lg shadow-lg z-10">
          @if(auth()->check() && auth()->user()->hasActiveSubscription())
          <li>
            <div class="flex items-center p-2 pl-8 w-full text-base text-green-600 bg-green-400/10 font-normal">Active</div>
          </li> 
          @else
          <li>
            <div class="flex items-center p-2 pl-8 w-full text-base text-red-600 bg-red-400/10 font-normal">Inactive</div>
          </li>
          @endif
          @if(auth()->check() && auth()->user()->hasActiveSubscription())
          <li>
            <a href="{{route('viewStarred')}}" class="flex items-center p-2 pl-8 w-full text-base font-normal text-white transition duration-75 hover:bg-gray-700">Starred</a>
          </li>
          @endif
          <li>
            <a href="{{route('billingView')}}" class="flex items-center p-2 pl-9 w-full text-base font-normal text-white transition duration-75 hover:bg-gray-700">Billing</a>
          </li>
          <li>
              <a href="{{route('viewProfile')}}" class="flex items-center p-2 pl-8 w-full text-base font-normal text-white transition duration-75 hover:bg-gray-700">Settings</a>
          </li>
          <li>
              <!-- Logout Form -->
              <form id="logout-form" action="/logout" method="POST" style="display: none;">
                  @csrf
              </form>
              <button onclick="document.getElementById('logout-form').submit();" class="flex items-center p-2 pl-9 w-full text-base font-normal text-white transition duration-75 hover:bg-gray-700">
                  Logout
              </button>
          </li>
        </ul>
      </div>
      @endauth
      @endauth
  </div>
  <form id="searchForm" action="{{route('search')}}" class="lg:ml-4 lg:flex mt-4 lg:mt-0 w-full font-mono order-4 lg:order-1">
    <div class="innerSearchContainer flex flex-col">
      <div class="relative flex w-full lg:w-[600px] border border-solid border-gray-700 rounded-3xl">
      <svg id="loading-icon" fill="#9CA3AF" class="absolute hidden top-[12px] left-4 z-20" width="14.86" height="16.36" stroke="#9CA3AF" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>
      <i id="search-icon" class="absolute  fa fa-search text-gray-400 top-[11px] left-4 z-20"></i>
      <input
          id="searchInputField"
          type="search"
          value="{{ request()->input('q') }}"
          maxlength="85"
          name="q" autocomplete="off"
          class="relative m-0 -mr-0.5 h-[40px] w-full rounded-l-3xl  bg-transparent px-10 py-[0.25rem] font-normal leading-[1.6] text-white outline-none focus:bg-gray-800 focus:border-r focus:border-gray-700"
          aria-label="Search" />
      <div id="searchSuggestionsContainer" class="absolute z-20 hidden bg-gray-800 w-full lg:w-[530px] sm:left-[5px] rounded-lg top-[50px] py-4 shadow-2xl">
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
      <div class="relative search-options">
        <div id="collapseCheckboxTooltip" class="absolute hidden z-10 w-[180px] top-[50px] p-2 bg-gray-700 text-white text-xs rounded-lg shadow-md">
          An active subscription is required to use this feature.
        </div>
        <!-- Left arrow -->
        <div id="arrow-scroll-bar-left" class="absolute hidden top-[1rem] lg:left-[-2rem] bg-transparent rounded-lg hover:bg-gray-800 cursor-pointer p-1">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
          </svg>          
        </div>
        <div class="ml-8 hide-scrollbar h-[30px] absolute flex flex-row space-x-4 justify-start mt-4 ml-0 lg:ml-4 overflow-x-auto max-w-[90%] lg:max-w-[580px]">
          <span class="flex items-center space-x-1 relative">
            @if(auth()->check() && auth()->user()->hasActiveSubscription())
            <input type="checkbox" name="expand" autocomplete="off" id="collapseCheckbox" value="true" class="accent-blue-700" {{ request()->query('expand') == 'true' ? 'checked' : '' }}>
            <label for="collapseCheckbox" class="text-xs mt-1">Expand</label>
            @else
            <input disabled type="checkbox" name="expand" id="collapseCheckbox" value="true" class="accent-blue-700"
            onmouseenter="document.getElementById('collapseCheckboxTooltip').classList.remove('hidden');"
            onmouseleave="document.getElementById('collapseCheckboxTooltip').classList.add('hidden');">
            <label for="collapseCheckbox" class="text-xs mt-1">Expand</label>
            @endif
          </span>
      
          <span class="flex items-center space-x-1 min-w-fit">
            <input type="checkbox" name="codeSearch" autocomplete="off" id="codeSearchCheckbox" value="true" class="accent-blue-700" {{ request()->query('codeSearch') == 'true' ? 'checked' : '' }}>
            <label for="codeSearchCheckbox" class="text-xs mt-1">Code Search</label>
          </span>
          @foreach ($tagSuggestions as $suggestionTitle)
          @php
              $queryParams = ['q' => '"' . $suggestionTitle . '"'];
              if(request()->has('expand')) {
                  $queryParams['expand'] = request('expand');
              }
          @endphp
          <a href="{{ route('search', $queryParams) }}" class="text-white h-[30px] min-w-fit inline-flex justify-center items-center outline-none rounded-full text-xs px-2 text-center dark:bg-transparent-600 dark:border-gray-600 border-[1px] dark:hover:bg-gray-700 dark:focus:ring-gray-700">
              {{ $suggestionTitle }}
          </a>
      @endforeach      
      
        </div>
        <!-- Right arrow -->
        <div id="arrow-scroll-bar-right" class="absolute right-[-0.75rem] sm:right-[0.5rem] top-[1rem] lg:right-[-2rem] bg-gray-900 rounded-lg hover:bg-gray-800 cursor-pointer p-1">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
          </svg>          
        </div>
      </div>
    </div>
    {{-- Preserve other query parameters --}}
    @foreach(request()->except('codeSearch','expand','q','page') as $key => $value)
      <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endforeach
  </form>
</div>
@else {{-- When the route is NOT /search --}}
  <div class="flex pl-6 xl:pl-16 pr-6 pt-8 justify-between items-center">
    <button id="toggle-sidebar" type="button" class="inline-flex items-center p-2 ml-3 text-sm text-gray-500 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
      <span class="sr-only">Open sidebar</span>
      <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
        <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"></path>
      </svg>
    </button>
    <div class="flex">
      @guest
      <a href="{{route('login')}}" class="text-white bg-blue-700 hover:bg-blue-600 font-medium rounded-lg text-sm px-5 py-2.5 text-center ml-4 dark:focus:ring-blue-800">Login</a>
      @endguest
      @auth
      <!-- Container for the button and the dropdown -->
      <div class="relative">
        <button type="button" class="flex items-center p-2 w-full text-base font-normal rounded-lg transition duration-75 group text-white hover:bg-gray-700" aria-controls="dropdown-account" data-collapse-toggle="dropdown-account">
            <svg class="w-6 h-6 transition duration-75 text-gray-400 group-hover:text-white" fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                <g>
                    <path d="m850 325c0 138.07-111.93 250-250 250s-250-111.93-250-250 111.93-250 250-250 250 111.93 250 250"/>
                    <path d="m183.34 1025c0 26.523 10.535 51.957 29.289 70.711 18.754 18.754 44.191 29.289 70.711 29.289h633.34c26.52 0 51.957-10.535 70.711-29.289 18.75-18.754 29.289-44.191 29.289-70.711 0-70.215-18.484-139.19-53.59-200-35.109-60.809-85.602-111.3-146.41-146.41-60.809-35.105-129.79-53.59-200-53.59h-33.34c-106.09 0-207.83 42.145-282.84 117.16-75.016 75.016-117.16 176.76-117.16 282.84z"/>
                </g>
            </svg>
            <span class="flex-1 ml-3 text-left whitespace-nowrap">Profile</span>
            <svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
        </button>
        <!-- Dropdown Menu -->
        <ul id="dropdown-account" class="hidden absolute left-0 w-full bg-gray-800 py-2 space-y-2 mt-1 rounded-lg shadow-lg z-10">
          @if(auth()->check() && auth()->user()->hasActiveSubscription())
          <li>
            <div class="flex items-center p-2 pl-8 w-full text-base text-green-600 bg-green-400/10 font-normal">Active</div>
          </li> 
          @else
          <li>
            <div class="flex items-center p-2 pl-8 w-full text-base text-red-600 bg-red-400/10 font-normal">Inactive</div>
          </li>
          @endif
          @if(auth()->check() && auth()->user()->hasActiveSubscription())
          <li>
            <a href="{{route('viewStarred')}}" class="flex items-center p-2 pl-8 w-full text-base font-normal text-white transition duration-75 hover:bg-gray-700">Starred</a>
          </li>
          @endif
          <li>
            <a href="{{route('billingView')}}" class="flex items-center p-2 pl-9 w-full text-base font-normal text-white transition duration-75 hover:bg-gray-700">Billing</a>
          </li>  
          <li>
              <a href="{{route('viewProfile')}}" class="flex items-center p-2 pl-8 w-full text-base font-normal text-white transition duration-75 hover:bg-gray-700">Settings</a>
          </li>
          <li>
              <!-- Logout Form -->
              <form id="logout-form" action="/logout" method="POST" style="display: none;">
                  @csrf
              </form>
              <button onclick="document.getElementById('logout-form').submit();" class="flex items-center p-2 pl-9 w-full text-base font-normal text-white transition duration-75 hover:bg-gray-700">
                  Logout
              </button>
          </li>
        </ul>
      </div>
      @endauth
    </div>
  </div>
@endif
<aside id="sidebar-container" class="fixed top-0 left-0 z-50 w-64 h-screen -translate-x-full transition-transform duration-300 ease-out delay-150">
 <div class="overflow-y-auto py-5 px-3 h-full bg-white border-r border-gray-200 dark:bg-gray-800 dark:border-gray-700">
  <h5 id="drawer-navigation-label" class="text-base font-semibold text-gray-500 uppercase dark:text-gray-400 mb-4">Main Menu</h5>
     <ul class="space-y-2">
      <li>
        <a href="{{route('main')}}" class="flex items-center p-2 text-base font-normal text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
          <svg class="w-6 h-6 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
            <path d="m587.81 60.562-550.31 454.12 24.188 29.062 69.562-57.375v601.12c0 30.938 25.312 56.25 56.25 56.25h825c30.938 0 56.25-25.312 56.25-56.25v-601.12l69.562 57.375 24.188-29.062-550.31-454.12c-6.9375-5.8125-17.25-5.8125-24.188 0zm199.69 614.44v431.25h-375v-431.25c0-20.625 16.875-37.5 37.5-37.5h300c20.625 0 37.5 16.875 37.5 37.5z"/>
           </svg>
            <span class="ml-3">Home</span>
        </a>
        </li> 
        <li>
          <a href="{{route('updates')}}" class="flex items-center p-2 text-base font-normal text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
            <svg class="w-6 h-6 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" width="800px" height="800px" viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg">
              <path d="M4 26.016q0 1.632 1.6 3.008t4.384 2.176 6.016 0.8 6.016-0.8 4.384-2.176 1.6-3.008v-3.392q0 1.632-1.632 2.88t-4.32 1.856-6.048 0.64-6.048-0.64-4.32-1.856-1.632-2.88v3.392zM4 20q0 1.632 1.6 3.008t4.384 2.208 6.016 0.8 6.016-0.8 4.384-2.208 1.6-3.008v-3.36q0 1.6-1.632 2.848t-4.32 1.888-6.048 0.64-6.048-0.64-4.32-1.888-1.632-2.848v3.36zM4 14.016q0 1.632 1.6 3.008t4.384 2.176 6.016 0.8 6.016-0.8 4.384-2.176 1.6-3.008v-3.392q0 1.632-1.632 2.88t-4.32 1.856-6.048 0.64-6.048-0.64-4.32-1.856-1.632-2.88v3.392zM4 8q0 1.632 1.6 3.008t4.384 2.208 6.016 0.8 6.016-0.8 4.384-2.208 1.6-3.008v-1.984q0-1.632-1.6-3.008t-4.384-2.176-6.016-0.832-6.016 0.832-4.384 2.176-1.6 3.008v1.984z"></path>
            </svg>
            <span class="ml-3">Database</span>
          </a>
        </li>
        @if(auth()->check() && !auth()->user()->hasActiveSubscription() || !auth()->check())
         <li>
          <a href="{{route('pricing')}}" class="flex items-center p-2 text-base font-normal text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
            <svg class="w-6 h-6 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
              <path d="m551.38 1107.6h90.238c20.496 0 37.5-16.754 37.5-37.5v-86.734l18.742-5.0039c152.98-38.496 207.23-143.72 207.23-221.96 0-144.98-124.99-205.22-247.48-245.22-114.98-37.992-151.73-60.996-151.73-94.992 0-30.492 35.242-60.996 114.24-60.996 86.988 0 141.48 24.742 164.72 35.496 5.0039 2.2422 10.246 3.5039 15.492 3.5039 14.496 0 27.742-8.4961 33.996-21.504l35.746-75.742c4.2461-8.7461 4.7539-19.246 1.2461-28.5-3.2539-9.5039-10.246-17.004-19.246-21.254-42.996-20.242-89.734-33.254-142.49-39.492l-21.996-2.7461v-75.238c0-20.496-16.754-37.246-37.5-37.246h-88.738c-20.496 0-37.5 16.754-37.5 37.246v83.734l-18.742 4.7539c-123.49 31.246-197.23 110.48-197.23 211.73 0 133.49 132.24 192.97 261.97 233.72 119.73 39 135.98 72.742 135.98 100.74 0 43.246-55.992 74.734-132.98 74.734-65.496 0-135.98-16.754-188.48-44.746-5.4961-3-11.496-4.5-17.746-4.5-3.9961 0-8.0039 0.75781-12 2.0039-9.7422 3.5039-17.746 10.754-21.996 20.242l-34.5 76.738c-7.7539 17.746-1.2461 38.242 15.742 47.746 43.738 25.246 108.73 43.992 177.73 51.742l22.246 2.2578v79.488c0.023438 20.754 16.777 37.504 37.523 37.504z"/>
             </svg>
              <span class="ml-3">Pricing</span>
          </a>
        </li>
        @endif
        @guest
        <li>
          <a href="{{route('register')}}" class="flex items-center p-2 text-base font-normal text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
            <svg class="w-6 h-6 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
              <path d="m760.02 551.72c92.543 0 167.58-92.328 167.58-206.24 0-113.91-75.035-180.47-167.58-180.47-92.555 0-167.58 66.551-167.58 180.47 0 113.9 75.023 206.24 167.58 206.24zm325.37 327.61c-16.332-149.65-153.62-214.96-320.65-214.96-1.5703 0-3.1445 0.070313-4.7266 0.12109-1.6094-0.046875-3.1562-0.12109-4.7539-0.12109-167.02 0-304.31 65.293-320.65 214.96-0.42187 3.8633-0.80469 36.637-1.1406 54.301 356.07 228.02 653.05 0 653.05 0-0.28516-17.664-0.70312-50.438-1.125-54.301zm-591.91-413.61h-142.74v-142.74h-94.512v142.75l-142.75-0.003906v94.5h142.75v142.75h94.512l-0.003906-142.75h142.75v-94.512z"/>
             </svg>
              <span class="ml-3">Register</span>
          </a>
        </li>
        <li>
          <a href="{{route('login')}}" class="flex items-center p-2 text-base font-normal text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
            <svg class="w-6 h-6 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor"  version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
              <g>
               <path d="m723.5 673.5c-7.0234 7.0312-10.969 16.562-10.969 26.5s3.9453 19.469 10.969 26.5c7.0312 7.0234 16.562 10.969 26.5 10.969s19.469-3.9453 26.5-10.969l100-100c3.3906-3.4688 6.1016-7.5391 8-12 4.0039-9.25 4.0039-19.75 0-29-1.8984-4.4609-4.6094-8.5312-8-12l-100-100c-9.5703-8.918-23.098-12.203-35.695-8.6719-12.598 3.5352-22.441 13.379-25.977 25.977-3.5312 12.598-0.24609 26.125 8.6719 35.695l36 36h-609.5c-13.398 0-25.777 7.1484-32.477 18.75-6.6992 11.602-6.6992 25.898 0 37.5 6.6992 11.602 19.078 18.75 32.477 18.75h609.5z"/>
               <path d="m1004 112.5h-508c-22.633 0.65625-44.098 10.211-59.73 26.59-15.633 16.383-24.176 38.27-23.77 60.91v150c0 13.398 7.1484 25.777 18.75 32.477 11.602 6.6992 25.898 6.6992 37.5 0 11.602-6.6992 18.75-19.078 18.75-32.477v-150c0-7.5 4.5-12.5 8.5-12.5h508c4 0 8.5 5 8.5 12.5v800c0 7.5-4.5 12.5-8.5 12.5h-508c-4 0-8.5-5-8.5-12.5v-150c0-13.398-7.1484-25.777-18.75-32.477-11.602-6.6992-25.898-6.6992-37.5 0-11.602 6.6992-18.75 19.078-18.75 32.477v150c-0.40625 22.641 8.1367 44.527 23.77 60.91 15.633 16.379 37.098 25.934 59.73 26.59h508c22.633-0.65625 44.098-10.211 59.73-26.59 15.633-16.383 24.176-38.27 23.77-60.91v-800c0.40625-22.641-8.1367-44.527-23.77-60.91-15.633-16.379-37.098-25.934-59.73-26.59z"/>
              </g>
             </svg>
              <span class="ml-3">Login</span>
          </a>
        </li>
        @endguest
        <li>
          <a href="{{route('guide')}}" class="flex items-center p-2 text-base font-normal text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
            <svg class="w-5 h-5 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
              <path d="m600 24c-152.77 0-299.27 60.684-407.29 168.71-108.02 108.02-168.71 254.53-168.71 407.29s60.684 299.27 168.71 407.29c108.02 108.02 254.53 168.71 407.29 168.71s299.27-60.684 407.29-168.71c108.02-108.02 168.71-254.53 168.71-407.29s-60.684-299.27-168.71-407.29c-108.02-108.02-254.53-168.71-407.29-168.71zm72 990h-144v-144h144zm38.52-331.44c-12.246 6.9492-22.328 17.152-29.125 29.48-6.8008 12.328-10.051 26.297-9.3945 40.359v9.6016h-144v-9.6016c-0.58984-41.008 10.254-81.367 31.324-116.55 21.07-35.184 51.527-63.805 87.957-82.645 18.219-8.8711 33.578-22.691 44.316-39.879 10.738-17.191 16.422-37.055 16.402-57.32-0.73047-28.414-12.34-55.461-32.441-75.559-20.098-20.102-47.145-31.711-75.559-32.441-28.645 0-56.113 11.379-76.367 31.633-20.254 20.254-31.633 47.723-31.633 76.367h-144c0-66.836 26.551-130.93 73.809-178.19 47.258-47.258 111.36-73.809 178.19-73.809 66.562 0.87109 130.16 27.699 177.23 74.77 47.07 47.074 73.898 110.67 74.77 177.23 0.19922 47.266-12.977 93.625-38.016 133.71-25.035 40.094-60.906 72.281-103.46 92.844z"/>
            </svg>
              <span class="ml-3">Search Guide</span>
          </a>
        </li>
        <li>
          <a href="{{route('faq')}}" class="flex items-center p-2 text-base font-normal text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
            <svg class="w-6 h-6 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
              <path d="m857.59 756.39c-30.336 0-30.336-46.078 0-46.078h154.25c30.336 0 30.336 46.078 0 46.078zm-83.832-305.79c-30.336 0-30.336-46.078 0-46.078h216.36c30.336 0 30.336 46.078 0 46.078zm-147.06-2.4609c-203.88-203.87-553.86-58.703-553.86 229.41 0 64.68 18.887 126.61 54.156 179.58l-0.035156 0.023438c3.8984 5.9023 5.0273 13.535 2.375 20.676l-40.402 108.07 106.78-39.926c23.039-9.3828 35.172 20.375 107.65 42.238 207.34 62.555 418.36-92.578 418.36-310.67 0.007812-89.57-36.316-170.69-95.02-229.41zm-264.7 438.01c0-28.824 46.078-33.48 46.078 3.1328 0.003907 28.812-46.078 33.469-46.078-3.1328zm-70.234-294.94c-0.58984 30.238-46.547 29.281-45.898-0.89844 4.2109-197.71 302.93-196.07 302.93 3.1211 0 135.06-140.69 146.16-140.76 200.39-0.023437 18.312 4.6328 49.645-22.992 49.645-27.684 0-22.945-31.414-22.906-49.645 0.13281-93.84 140.58-89.281 140.58-200.39-0.003906-138.75-207.76-139.85-210.95-2.2227zm313.73 392.86c115.64 35.797 241.19 17.652 341.88-49.199 6.7812-4.4883 15.059-4.9219 21.984-1.8594l141.47 52.895-53.363-142.75c-2.6641-7.1406-1.5352-14.773 2.375-20.676l-0.035156-0.023437c175.63-263.81-11.914-624.66-334.98-624.66-105.61 0-204.55 40.789-278.94 112.41 335.14 43.926 441.17 482.27 159.61 673.86zm257.91-380.57c-30.336 0-30.336-46.078 0-46.078h148.43c30.336 0 30.336 46.078 0 46.078z" fill-rule="evenodd"/>
             </svg>
              <span class="ml-3">FAQ</span>
          </a>
        </li>
        @auth
        @if(auth()->check() && auth()->user()->hasActiveSubscription())
        <li>
          <a href="https://discord.gg/CxjUAnVh8g" target="_blank" class="flex items-center p-2 text-base font-normal text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
            <svg class="w-6 h-6 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" viewBox="0 -28.5 256 256" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" preserveAspectRatio="xMidYMid">
              <g>
                  <path d="M216.856339,16.5966031 C200.285002,8.84328665 182.566144,3.2084988 164.041564,0 C161.766523,4.11318106 159.108624,9.64549908 157.276099,14.0464379 C137.583995,11.0849896 118.072967,11.0849896 98.7430163,14.0464379 C96.9108417,9.64549908 94.1925838,4.11318106 91.8971895,0 C73.3526068,3.2084988 55.6133949,8.86399117 39.0420583,16.6376612 C5.61752293,67.146514 -3.4433191,116.400813 1.08711069,164.955721 C23.2560196,181.510915 44.7403634,191.567697 65.8621325,198.148576 C71.0772151,190.971126 75.7283628,183.341335 79.7352139,175.300261 C72.104019,172.400575 64.7949724,168.822202 57.8887866,164.667963 C59.7209612,163.310589 61.5131304,161.891452 63.2445898,160.431257 C105.36741,180.133187 151.134928,180.133187 192.754523,160.431257 C194.506336,161.891452 196.298154,163.310589 198.110326,164.667963 C191.183787,168.842556 183.854737,172.420929 176.223542,175.320965 C180.230393,183.341335 184.861538,190.991831 190.096624,198.16893 C211.238746,191.588051 232.743023,181.531619 254.911949,164.955721 C260.227747,108.668201 245.831087,59.8662432 216.856339,16.5966031 Z M85.4738752,135.09489 C72.8290281,135.09489 62.4592217,123.290155 62.4592217,108.914901 C62.4592217,94.5396472 72.607595,82.7145587 85.4738752,82.7145587 C98.3405064,82.7145587 108.709962,94.5189427 108.488529,108.914901 C108.508531,123.290155 98.3405064,135.09489 85.4738752,135.09489 Z M170.525237,135.09489 C157.88039,135.09489 147.510584,123.290155 147.510584,108.914901 C147.510584,94.5396472 157.658606,82.7145587 170.525237,82.7145587 C183.391518,82.7145587 193.761324,94.5189427 193.539891,108.914901 C193.539891,123.290155 183.391518,135.09489 170.525237,135.09489 Z" fill="currentColor" fill-rule="nonzero">
          </path>
              </g>
          </svg>
              <span class="ml-3">Discord Server</span>
          </a>
        </li>
        @endif
        @endauth
        @auth
        @if(auth()->user()->id === 1 || auth()->user()->id === 2)
        <li>
          <a href="{{route('upload.form')}}" class="flex items-center p-2 text-base font-normal text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
            <svg class="w-6 h-6 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
              <path d="m894.11 477.49c-33.074-146.32-163.84-255.23-320.36-255.23-181.8 0-329.1 147.3-329.1 329.1 0 13.125 0.97656 26.25 2.9258 38.887-97.238 10.727-172.57 93.375-172.57 193.01 0 107.44 87 194.44 194.44 194.44h604.73c138.52 0 250.84-111.79 250.84-250.35 0-131.73-101.59-240.11-230.89-249.86zm-181.69 177.64c-6.6016 6.6016-15.227 9.8984-23.852 9.8984s-17.25-3.3008-23.852-9.8984l-30.973-30.977v176.51c0 18.637-15.113 33.75-33.75 33.75s-33.75-15.113-33.75-33.75v-176.51l-30.977 30.938c-13.199 13.199-34.539 13.199-47.699 0-13.164-13.199-13.199-34.539 0-47.699l88.574-88.574c13.199-13.199 34.539-13.199 47.699 0l88.574 88.574c13.203 13.164 13.203 34.539 0.003906 47.738z"/>
             </svg>
              <span class="ml-3">Upload</span>
          </a>
        </li>
        @endif
        @endauth
     </ul>
     @auth
     <ul class="pt-5 mt-5 space-y-2 border-t border-gray-200 dark:border-gray-700">
      <h5 id="drawer-navigation-label" class="text-base font-semibold text-gray-500 uppercase dark:text-gray-400 mb-4">Course Links</h5>
         <li>
          <a target="_blank" href="https://maldevacademy.com/modules" class="flex items-center p-2 text-base font-normal text-gray-900 rounded-lg transition duration-75 hover:bg-gray-100 dark:hover:bg-gray-700 dark:text-white group">
              <svg class="w-6 h-6 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" viewBox="0 0 15 15" fill="white" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.5 10.5V4.5M1.5 10.5L7.5 14M1.5 10.5L5 9M1.5 4.5L7.5 1M1.5 4.5L7.5 7.5M7.5 1L13.5 4.5M7.5 1V4.5M13.5 4.5V10.5M13.5 4.5L7.5 7.5M13.5 10.5L7.5 14M13.5 10.5L10 9M7.5 14V7.5M7.5 4.5L5 6V9M7.5 4.5L10 6V9M5 9L7.5 10.5L10 9" stroke="currentColor"/>
                </svg>
              <span class="ml-3">Main Modules</span>
              <svg class="w-4 h-4 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white ml-auto" fill="#fff" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                <g>
                  <path d="m1108.8 30h-345.6c-33.602 0-61.199 27.602-61.199 61.199 0 33.602 27.602 61.199 61.199 61.199h196.8l-572.4 573.6c-24 24-24 62.398 0 86.398 12 12 27.602 18 43.199 18 15.602 0 31.199-6 43.199-18l573.6-572.4v196.8c0 33.602 27.602 61.199 61.199 61.199 33.602 0 61.199-27.602 61.199-61.199v-345.6c0-33.598-27.602-61.199-61.199-61.199z"/>
                  <path d="m950.4 597.6c-33.602 0-61.199 27.602-61.199 61.199v246c0 79.199-64.801 142.8-142.8 142.8h-450c-79.199 0-142.8-64.801-142.8-142.8l0.003906-450c0-79.199 64.801-142.8 142.8-142.8h246c33.602 0 61.199-27.602 61.199-61.199 0-33.602-27.602-61.199-61.199-61.199h-246c-146.4 0-266.4 118.8-266.4 266.4v450c0 146.4 118.8 266.4 266.4 266.4h450c146.4 0 266.4-118.8 266.4-266.4l0.003906-247.2c-1.1992-33.602-28.801-61.199-62.402-61.199z"/>
                 </g>
              </svg>
          </a>
          </li>
      
          <li>
              <a target="_blank" href="https://maldevacademy.com/new/modules" class="flex items-center p-2 text-base font-normal text-gray-900 rounded-lg transition duration-75 hover:bg-gray-100 dark:hover:bg-gray-700 dark:text-white group">
                <svg class="w-6 h-6 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" stroke-width="3" stroke="currentColor" fill="currentColor"><path d="M30,52.16c.81-2.07,7.06-17,19.76-19.86a.09.09,0,0,0,0-.18c-2.14-.86-15.22-6.57-19.38-20.26a.09.09,0,0,0-.18,0c-.51,2.27-3.94,14.43-20,20a.1.1,0,0,0,0,.19c2.24.38,13.48,3.14,19.62,20.15A.1.1,0,0,0,30,52.16Z"/><path d="M48.79,25.08c.29-.74,2.52-6.07,7.06-7.09a0,0,0,0,0,0-.07c-.76-.3-5.43-2.34-6.92-7.23a0,0,0,0,0-.07,0c-.18.82-1.4,5.16-7.14,7.13a0,0,0,0,0,0,.07c.8.14,4.81,1.12,7,7.2A0,0,0,0,0,48.79,25.08Z"/></svg>
                  <span class="ml-3">New Modules</span>
                  <svg class="w-4 h-4 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white ml-auto" fill="#fff" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                    <g>
                      <path d="m1108.8 30h-345.6c-33.602 0-61.199 27.602-61.199 61.199 0 33.602 27.602 61.199 61.199 61.199h196.8l-572.4 573.6c-24 24-24 62.398 0 86.398 12 12 27.602 18 43.199 18 15.602 0 31.199-6 43.199-18l573.6-572.4v196.8c0 33.602 27.602 61.199 61.199 61.199 33.602 0 61.199-27.602 61.199-61.199v-345.6c0-33.598-27.602-61.199-61.199-61.199z"/>
                      <path d="m950.4 597.6c-33.602 0-61.199 27.602-61.199 61.199v246c0 79.199-64.801 142.8-142.8 142.8h-450c-79.199 0-142.8-64.801-142.8-142.8l0.003906-450c0-79.199 64.801-142.8 142.8-142.8h246c33.602 0 61.199-27.602 61.199-61.199 0-33.602-27.602-61.199-61.199-61.199h-246c-146.4 0-266.4 118.8-266.4 266.4v450c0 146.4 118.8 266.4 266.4 266.4h450c146.4 0 266.4-118.8 266.4-266.4l0.003906-247.2c-1.1992-33.602-28.801-61.199-62.402-61.199z"/>
                    </g>
                  </svg>
              </a>
          </li>
          <li>
            <a target="_blank" href="https://maldevacademy.com/search" class="flex items-center p-2 text-base font-normal text-gray-900 rounded-lg transition duration-75 hover:bg-gray-100 dark:hover:bg-gray-700 dark:text-white group">
              <svg class="w-6 h-6 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
              </svg> 
                <span class="ml-3">Search Modules</span>
                <svg class="w-4 h-4 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white ml-auto" fill="#fff" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                <g>
                  <path d="m1108.8 30h-345.6c-33.602 0-61.199 27.602-61.199 61.199 0 33.602 27.602 61.199 61.199 61.199h196.8l-572.4 573.6c-24 24-24 62.398 0 86.398 12 12 27.602 18 43.199 18 15.602 0 31.199-6 43.199-18l573.6-572.4v196.8c0 33.602 27.602 61.199 61.199 61.199 33.602 0 61.199-27.602 61.199-61.199v-345.6c0-33.598-27.602-61.199-61.199-61.199z"/>
                  <path d="m950.4 597.6c-33.602 0-61.199 27.602-61.199 61.199v246c0 79.199-64.801 142.8-142.8 142.8h-450c-79.199 0-142.8-64.801-142.8-142.8l0.003906-450c0-79.199 64.801-142.8 142.8-142.8h246c33.602 0 61.199-27.602 61.199-61.199 0-33.602-27.602-61.199-61.199-61.199h-246c-146.4 0-266.4 118.8-266.4 266.4v450c0 146.4 118.8 266.4 266.4 266.4h450c146.4 0 266.4-118.8 266.4-266.4l0.003906-247.2c-1.1992-33.602-28.801-61.199-62.402-61.199z"/>
                </g>
                </svg>
            </a>
          </li>
         <li>
             <a target="_blank" href="https://maldevacademy.com/challenges" class="flex items-center p-2 text-base font-normal text-gray-900 rounded-lg transition duration-75 hover:bg-gray-100 dark:hover:bg-gray-700 dark:text-white group">
              <svg class="w-6 h-6 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                <path d="m60 241.2 88.801-88.801 313.2 313.2 90 88.801-90 88.801-313.2 313.2-88.801-88.797 313.2-313.2zm1080 806.4v-139.2h-554.4v139.2z"/>
               </svg>
                 <span class="ml-3">Code Challenges</span>
                 <svg class="w-4 h-4 text-gray-400 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white ml-auto" fill="#fff" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                  <g>
                    <path d="m1108.8 30h-345.6c-33.602 0-61.199 27.602-61.199 61.199 0 33.602 27.602 61.199 61.199 61.199h196.8l-572.4 573.6c-24 24-24 62.398 0 86.398 12 12 27.602 18 43.199 18 15.602 0 31.199-6 43.199-18l573.6-572.4v196.8c0 33.602 27.602 61.199 61.199 61.199 33.602 0 61.199-27.602 61.199-61.199v-345.6c0-33.598-27.602-61.199-61.199-61.199z"/>
                    <path d="m950.4 597.6c-33.602 0-61.199 27.602-61.199 61.199v246c0 79.199-64.801 142.8-142.8 142.8h-450c-79.199 0-142.8-64.801-142.8-142.8l0.003906-450c0-79.199 64.801-142.8 142.8-142.8h246c33.602 0 61.199-27.602 61.199-61.199 0-33.602-27.602-61.199-61.199-61.199h-246c-146.4 0-266.4 118.8-266.4 266.4v450c0 146.4 118.8 266.4 266.4 266.4h450c146.4 0 266.4-118.8 266.4-266.4l0.003906-247.2c-1.1992-33.602-28.801-61.199-62.402-61.199z"/>
                   </g>
                </svg>
             </a>
         </li>
     </ul>
     @endauth
 </div>
</aside>