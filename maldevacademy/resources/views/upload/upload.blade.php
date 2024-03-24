@extends('templates.head')

@section('title')
<title>Maldev Academy Code Search</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
@endsection

@section('body')
    <div class="min-h-[calc(100vh-220px)] pt-12">


        <!-- Display success message -->
        @if (session('success'))
            <div class="flex justify-center">
                <div class="bg-green-100 border border-green-400 text-green-700 text-center px-4 py-3 rounded relative w-[600px]" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            </div>    

        @endif

        <!-- Display custom error message -->
        @if (session('error'))
            <div class="flex justify-center">
                <div class="bg-red-100 border border-red-400 text-red-700 text-center px-4 py-3 rounded relative w-[600px]" role="alert">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        {{-- Upload stuff --}}
        <div class="text-2xl text-center font-bold font-mono mt-4">
            Upload
        </div>
        <form action="{{ route('snippets.upload') }}" method="POST" enctype="multipart/form-data" class="flex flex-col items-center justify-center mt-4">
            @csrf
            <div class="flex items-center justify-center w-[600px]">
                <label id="drop-area" for="dropzone-file" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-bray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <svg class="w-8 h-8 mb-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                        </svg>
                        <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                            <span id="file-upload-name" class="font-semibold">Click to upload</span> or drag and drop
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
                    </div>
                    <input id="dropzone-file" id="dropzone-file" type="file" name="csv_file" class="hidden" />
                </label>
            </div>
            <button type="submit" class="mt-2 focus:outline-none text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">Upload</button>
        </form>

        {{-- Delete stuff --}}
        {{-- <div class="w-full border-t-[3px] border-gray-700 pt-4 mt-4">
            <div class="text-2xl text-center font-bold font-mono">
                Delete
            </div>
            <form action="flex flex-col items-center justify-center">
                @csrf
                <div class="flex flex-col items-center justify-center">
                    <div class="w-[600px] mb-4">
                        <label for="small-input" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Small input</label>
                        <input type="text" id="small-input" class="w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 sm:text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    </div>
                    <div class="w-[600px] mb-4">
                        <label for="small-input" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Small input</label>
                        <input type="text" id="small-input" class="w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 sm:text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    </div>
                </div>
            </form>
        </div> --}}
    </div>
@include('partials.footer')
@endsection

@section('js-files')
<script>
    document.getElementById('dropzone-file').addEventListener('change', function(event) {
        var fileName = event.target.files[0].name; // Get the file name
        document.getElementById('file-upload-name').textContent = fileName; // Update the text content
    });
</script>
<script>
    var dropArea = document.getElementById('drop-area');
    var fileInput = document.getElementById('dropzone-file');

    // Handle file selection via drag and drop
    dropArea.addEventListener('dragover', function(event) {
        event.stopPropagation();
        event.preventDefault();
        event.dataTransfer.dropEffect = 'copy';
    });

    dropArea.addEventListener('drop', function(event) {
        event.stopPropagation();
        event.preventDefault();
        var files = event.dataTransfer.files; // Get the files that were dropped

        if (files.length > 0) {
            fileInput.files = files;
            updateFileName(files[0].name); // Update the text
        }
    });

    // Handle file selection via click and file input change
    fileInput.addEventListener('change', function(event) {
        if (event.target.files.length > 0) {
            updateFileName(event.target.files[0].name); // Update the text
        }
    });

    // Function to update the file name display
    function updateFileName(name) {
        document.getElementById('file-upload-name').textContent = name;
    }
</script>
@endsection