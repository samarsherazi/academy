@extends('templates.head')

@section('title')
<title>Maldev Academy Code Search</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
@endsection

@section('body')


<div class="margin-container py-10">
    <!-- Display custom error message -->
    @if (session('error'))
    <div class="flex justify-center">
        <div class="bg-red-100 border border-red-400 text-red-700 text-center px-4 py-3 rounded relative w-[600px] my-8" role="alert">
            {{ session('error') }}
        </div>
    </div>
    @endif
    <div class="text-center">
        <h1 class="mb-2 text-3xl tracking-tight text-white font-mono mt-4">Setup Multi-factor authentication (MFA)</h1>
        <div class="text-gray-400 w-full text-center font-mono">A couple of reasons why Maldev Academy Code Search is a must for any <br>cyber security professional</div>
    </div>
    <div class="flex flex-col items-center justify-center">
        {!! $inlineUrl !!}
        <p>Your 2FA Code: {{ $secret }}</p>
        <form autocomplete="off" action="{{route('setupMfa.form.submit')}}" method="POST">
            @csrf
            <input type="text" name="secret">
            <button type="submit">Submit</button>
        </form>
    </div>
</div>
@include('partials.footer')
@endsection

@section('js-files')
@endsection