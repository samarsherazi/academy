@extends('templates.head')

@section('title')
<title>Search Guide</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
@endsection

@section('body')
<div class="bg-gray-900 min-h-screen p-8 mx-auto max-w-screen-xl text-white">

    {{-- Back arrow - must be the first thing --}}
    <div class="flex justify-left items-center hover:underline text-blue-500 mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
          </svg>                
        <a class="text-blue-500 hover:underline ml-1" href="{{route('main')}}">Home</a>
    </div>

    <div class="mb-12">
        <h2 class="text-3xl mb-2 border-b-[1px] pb-2 border-gray-700">Introduction</h2>
        <p class="mb-4 text-gray-300">This guide aims to help you search effectively to find a particular snippet and enhance your search experience.</p>
    </div>

    <div class="mb-12">
        <h2 class="text-3xl mb-2 border-b-[1px] pb-2 border-gray-700">Sample Snippet</h2>
        <p class="mb-4 text-gray-300">A snippet is a piece of code or technique that has several attributes associated with it. All snippets are collapsed by default and only show partial information. The images below show the "Fetch Image Entry Point" snippet when collapsed and expanded.</p>
        <img src="{{ asset('css/images/snippet-collapsed.png') }}" alt="Snippet Collapsed">
        <p class="flex justify-center text-sm text-gray-400">Collapsed snippet view</p>
        <img src="{{ asset('css/images/snippet-structure.png') }}" class="mt-8" alt="Snippet Expanded"> 
        <p class="flex justify-center text-sm text-gray-400">Expanded snippet view</p>
    </div>

    <div class="mb-12">
        <h2 class="text-3xl mb-2 border-b-[1px] pb-2 border-gray-700">Snippet Structure</h2>
        <p class="mb-4 text-gray-300">As previously mentioned, each snippet has several attributes. While the following list outlines the potential attributes,
             it's essential to recognize that each snippet may not necessarily include every attribute.</p>
        <p class="mb-4 text-gray-300">(<span class="text-red-500">V</span>)</span> - Attribute is visible without expanding the snippet.</p>
        <ul class="list-disc pl-6 text-gray-300 bg-gray-800 rounded py-4">
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Snippet Title (<span class="text-red-500">V</span>)</span> - A general title for the code snippet that indicates the intended functionality. The title can be clicked to expand the snippet.</li>
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Expand/Collapse Arrow (<span class="text-red-500">V</span>)</span> - An arrow to expand or collapse the snippet.</li>
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Programming Languages (<span class="text-red-500">V</span>)</span> - The programming languages used in the snippet's code.</li>
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Description (<span class="text-red-500">V</span>)</span> - Detailed information about the code functionality.</li>
            <li class="mb-2 mr-2"><span class="font-semibold text-gray-200">Action Buttons (<span class="text-red-500">V</span>):</span>
                <ol class="list-decimal pl-6 my-2">
                    <li class="mb-2 mr-2"><span class="font-semibold text-gray-200">Star Button</span> - Stars a snippet and adds it to your personalized snippet list. This button also shows the number of users that have starred the snippet.</li>
                    <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Copy Code Button</span> - Copies the code directly into your clipboard.</li>
                </ol>
            </li>
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Flag Button (<span class="text-red-500">V</span>)</span> - A button that allows users to report problems or inaccuracies with the snippet.</li>
            
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Maldev Academy Modules</span> - References to the Maldev Academy course that vary in color depending on the module's difficulty. Clicking on a module will open the module in a new tab.</li>
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Code Usage</span> - Detailed information regarding the function's parameters and its usage.</li>
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">External Files</span> - Header files or other dependencies by the code. Clicking one will open it in a new tab for easy copy-pasting. Not all files are clickable.</li>
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Improvement Indicator</span> - Indicates the difficulty level to customize or improve the code.</li>
            <li class="mr-2"><span class="font-semibold text-gray-200">Code Snippet</span> - The snippet's code.</li>
        </ul>         
    </div>

    <div class="mb-12">
        <h2 class="text-3xl mb-2 border-b-[1px] pb-2 border-gray-700">Search Options</h2>
        <p class="mb-4 text-gray-300">Several options are available when searching for a snippet.</p>
        <ul class="list-disc pl-6 text-gray-300 bg-gray-800 rounded py-4">
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Snippet Search <span class="italic">(Default)</span></span> - Queries the title & description of all snippets to find a match for your query.</li>
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Code Search</span> - Queries the code of all snippets to find a match for your query.</li>
            <li class="mr-2"><span class="font-semibold text-gray-200">Expand</span> - By default, only a subset of attributes are displayed for each snippet. When this option is checked, it will display all the available attributes of each snippet in the results.</li>
        </ul>
    </div>

    <div class="mb-12">
        <h2 class="text-3xl mb-2 border-b-[1px] pb-2 border-gray-700">Advanced Search Operators</h2>
        <p class="mb-4 text-gray-300">Refine your queries with these advanced operators.</p>
        <ul class="list-disc pl-6 text-gray-300 bg-gray-800 rounded py-4 mb-4">
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">OR operator</span> - Search multiple keywords to automatically perform an <span class="italic font-semibold">OR</span> search.
                <ul class="list-disc pl-6 text-gray-300 bg-gray-800 rounded">
                    <div><span class="italic">Example:</span> <span class="italic">Injection Hooking</span></div>
                </ul>
            </li>
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Include Operator</span> - Use the "+" operator to ensure a term is included.
                <ul class="list-disc pl-6 text-gray-300 bg-gray-800 rounded">
                    <div><span class="italic">Example:</span> <span class="italic">+Debug</span></div>
                </ul>
            </li>
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">AND operator</span> - The "+" operator can also be used for boolean <span class="italic font-semibold">AND</span> searches.
                <ul class="list-disc pl-6 text-gray-300 bg-gray-800 rounded">
                    <div><span class="italic">Example:</span> <span class="italic">+APC +Injection</span></div>
                </ul>
            </li>
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Exclude Operator</span> - Use "-" to exclude terms from your search.
                <ul class="list-disc pl-6 text-gray-300 bg-gray-800 rounded">
                    <div><span class="italic">Example:</span> <span class="italic">Encryption -Aes</span></div>
                </ul>
            </li>
            <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Exact Search Operator</span> - Wrap your query with double quotes to perform an exact search.
                <ul class="list-disc pl-6 text-gray-300 bg-gray-800 rounded">
                    <div><span class="italic">Example:</span> <span class="italic">"Indirect Syscalls"</span></div>
                </ul>
            </li>
            <li class="mr-2"><span class="font-semibold text-gray-200">Wildcard Operator</span> - Add the "*" operator to the end of the keyword to find related variations. This operator can only be added at the end of a keyword.
                <ul class="list-disc pl-6 text-gray-300 bg-gray-800 rounded">
                    <div><span class="italic">Example:</span> <span class="italic">Inject*</span></div>
                </ul>
            </li>
        </ul>

        <div class="bg-orange-100 text-orange-700 p-4" role="alert">
            <div class="inline-block align-middle">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            </div>
            <span class="inline-block align-middle ml-2"><span class="font-bold">Important: </span>Words followed by a wildcard must consist of at least 4 characters, not including the wildcard itself.</span>
        </div>
        
    </div>

    <div class="mb-12">
        <h2 class="text-3xl mb-2 border-b-[1px] pb-2 border-gray-700">Snippet Search</h2>
        <p class="mb-4 text-gray-300">
            The snippet search functionality is the default method for searching within the website and it is designed to conduct case-insensitive searches across both the title and description fields of snippets.
        </p>
        <p class="mb-4 text-gray-300">
            Upon entering a query, an exact search will be made for the specified terms. For example, when searching for <span class="italic">Debug</span>, the search engine will retrieve snippets containing the exact term <span class="italic">Debug</span>. The search engine will match against variations of the word such as <span class="italic">Debugger</span> or <span class="italic">Debugging</span>.
            However, it is possible to match word variations by using the wildcard operator.
        </p>
        <img class="mb-4 border border-gray-700 rounded-md" src="{{ asset('css/images/snippet-search.png') }}" alt="Snippet Search">
        <p class="flex justify-center text-sm text-gray-400">A boolean OR search for the terms "check" and "debug"</p>

        <h2 class="text-xl mb-2">Sample Queries</h2>
        Each line represents a sample query along with the expected action by the search engine.
        <p class="mb-4 text-gray-300">
            <ul class="list-disc pl-6 text-gray-300 bg-gray-800 rounded py-4">
                <li class="mb-4 mr-2"><span class="font-semibold text-gray-200 italic">Check</span> - Performs a case-insensitive search within the title & description fields for the term "check".</li>
                <li class="mb-4 mr-2"><span class="font-semibold text-gray-200 italic">Check*</span> - Performs a case-insensitive search within the title and description fields for terms containing the word "check" or its suffix variations, such as "checking" and "checked".</li>
                <li class="mb-4 mr-2"><span class="font-semibold text-gray-200 italic">Check debug</span> - Performs a case-insensitive <span class="italic font-semibold">OR</span> search within the title and description fields for terms containing exactly the words "check" or "debug".</li>
                <li class="mb-4 mr-2"><span class="font-semibold text-gray-200 italic">Check* debug*</span> - Performs a case-insensitive <span class="italic font-semibold">OR</span> search within the title and description fields for terms containing the words "check" or "debug" along with their suffix variations.</li>
                <li class="mr-2"><span class="font-semibold text-gray-200 italic">+Check* +debug*</span> - Performs a case-insensitive <span class="italic font-semibold">AND</span> search within the title and description fields for terms containing the words "check" and "debug" along with their suffix variations.</li>
            </ul>
        </p>
    </div>

    <div class="mb-12">
        <h2 class="text-3xl mb-2 border-b-[1px] pb-2 border-gray-700">Code Search</h2>
        <p class="mb-4 text-gray-300">When the "Code Search" checkbox is checked, the search engine will attempt to find a match by searching the code field rather than the title & description. This is a powerful way to quickly search thousands of lines of malware code. This method of searching is also case-insensitive.</p>
        <p class="mb-4 text-gray-300">The code search functionality works the same way as the snippet search functionality, allowing <span class="italic font-semibold">OR</span> search, <span class="italic font-semibold">AND</span> search and advanced operators.</p>
        <img class="mb-4 border border-gray-700 rounded-md" src="{{ asset('css/images/code-search.png') }}" alt="Code Search">
        <p class="flex justify-center text-sm text-gray-400">A code search for "GetProcAddress"</p>

        <h2 class="text-xl mb-2">Sample Queries</h2>
        Each line represents a sample query along with the expected action by the search engine.
        <p class="mb-4 text-gray-300">
            <ul class="list-disc pl-6 text-gray-300 bg-gray-800 rounded py-4">
                <li class="mb-4 mr-2"><span class="font-semibold text-gray-200 italic">GetProcAddress</span> - Performs a case-insensitive search within the code field for the term "GetProcAddress".</li>
                <li class="mb-4 mr-2"><span class="font-semibold text-gray-200 italic">GetProc*</span> - Performs a case-insensitive search within the code field for terms containing the word "GetProc" or its suffix variations, such as "GetProcAddress" and "GetProcessHeap".</li>
                <li class="mb-4 mr-2"><span class="font-semibold text-gray-200 italic">GetProcAddress QueueUserAPC</span> - Performs a case-insensitive <span class="italic font-semibold">OR</span> search within the code field for terms containing exactly the words "GetProcAddress" or "QueueUserAPC".</li>
                <li class="mb-4 mr-2"><span class="font-semibold text-gray-200 italic">GetProc* Queue*</span> - Performs a case-insensitive <span class="italic font-semibold">OR</span> search within the code field for terms containing the words "GetProc" or "Queue" along with their suffix variations.</li>
                <li class="mr-2"><span class="font-semibold text-gray-200">+GetProc* +Queue*</span> - Performs a case-insensitive <span class="italic font-semibold">AND</span> search within the code field for terms containing the words "GetProc" and "Queue" along with their suffix variations.</li>
            </ul>
        </p>
    </div>

    <div class="mb-12">
        <h2 class="text-3xl mb-2 border-b-[1px] pb-2 border-gray-700">Sorting</h2>
        <p class="mb-4 text-gray-300">By default, the search engine will display the most relevant results first. It's possible to change the sorting method via the dropdown.</p>

        <h2 class="text-xl mb-2">Sorting Methods</h2>
        The available sorting methods are listed below.
        <p class="mb-4 text-gray-300">
            <ul class="list-disc pl-6 text-gray-300 bg-gray-800 rounded py-4">
                <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Best Match <span class="italic">(Default)</span></span> - Displays the most relevant snippets based on your query first.</li>
                <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Most Starred</span> - Displays the most starred snippets first. This is an indicator of a snippet's popularity among other users.</li>
                <li class="mb-4 mr-2"><span class="font-semibold text-gray-200">Newest</span> - Displays the most recently added snippets first.</li>
                <li class="mr-2"><span class="font-semibold text-gray-200">Oldest</span> - Displays the oldest added snippets first.</li>
            </ul>
        </p>
    </div>

    <div class="mb-12">
        <h2 class="text-3xl mb-2 border-b-[1px] pb-2 border-gray-700">Starring Snippets</h2>
        <p class="mb-4 text-gray-300">Every user can star up to 60 snippets and view them on their "Starred" page. This number will likely increase as the database grows.</p>
    </div>

    <div class="mb-12">
        <h2 class="text-3xl mb-2 border-b-[1px] pb-2 border-gray-700">Report a Snippet Bug</h2>
        <p class="mb-4 text-gray-300">Use the flag icon to report a bug within a snippet.</p>
        <img class="mb-4 border border-gray-700 rounded-md" src="{{ asset('css/images/report-bug.png') }}" alt="Report Bug">
    </div>

    <div class="mb-12">
        <h2 class="text-3xl mb-2 border-b-[1px] pb-2 border-gray-700">Rate Limiting</h2>
        <p class="mb-4 text-gray-300">The search engine implements a rate limit of 30 searches per minute. Along with the application rate limiting, we use Cloudflare to implement rate limiting. This is used to prevent and deter scraping, abuse, and other violations of our Terms and Conditions.</p>
        <div class="bg-orange-100 text-orange-700 p-4" role="alert">
            <div class="inline-block align-middle">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            </div>
            <span class="inline-block align-middle ml-2"><span class="font-bold">Important: </span>Rate limiting applies to other related functionalities such as starring snippets, downloading external files, and search suggestions.</span>
        </div>
    </div>

    {{-- Back arrow - must be the last thing --}}
    <div class="flex justify-left items-center hover:underline text-blue-500">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
          </svg>                
        <a class="text-blue-500 hover:underline ml-1" href="{{route('main')}}">Home</a>
    </div>
</div>

@include('partials.footer')
@endsection

@section('js-files')
@endsection