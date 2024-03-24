@extends('templates.head')

@section('title')
<title>Billing</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
@endsection

@section('body')

<div class="p-12">
    <div class="subscription-overview-container flex flex-col items-center">
        <div class="email-settings w-full max-w-4xl p-8 bg-gray-800 rounded border shadow border-gray-600 mb-8">
            <div class="flex justify-center border-b border-gray-600">
                <h2 class="mb-8 text-3xl tracking-tight font-mono text-white">Subscription Overview</h2>
            </div>
            <div class="my-8">
                <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Status</h2>
                @if(auth()->user()->hasActiveSubscription())
                <div class="text-md text-green-700 bg-green-100 text-base rounded-full w-max py-1 px-4">
                    Active
                </div>
                @else
                <div class="text-md text-red-700 bg-red-100 text-base rounded-full w-max py-1 px-4">
                    Expired
                </div>
                @endif
            </div>
            <div class="my-8">
                <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Plan</h2>
                @if (auth()->user()->hasActiveSubscription())
                <div class="text-md">Custom Plan</div>
                @else
                <div class="text-md">None</div>
                @endif
            </div>
            <div class="my-8">
                <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Subscription Expiry</h2>
                @if(auth()->user()->hasActiveSubscription())
                <div class="text-md">
                    {{ \Carbon\Carbon::parse($latestSubscription->subscription_expiry_date)->format('F, jS Y') }}
                </div>
                @else
                <div class="text-md">
                    None
                </div>
                @endif
            </div>
        </div>   
    </div> 

    {{-- <div class="subscription-history-container flex flex-col items-center">
        <div class="w-full max-w-4xl p-8 bg-gray-800 rounded border shadow border-gray-600 mb-8">
            <div class="flex justify-center border-b border-gray-600">
                <h2 class="mb-8 text-3xl tracking-tight font-mono text-white">Order History</h2>
            </div>
            <div class="overflow-auto">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400 mt-4">
                    <thead class="text-xs uppercase bg-gray-700 rounded-tr-md rounded-tl-md text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3 rounded-tl-md">
                                Card Ending
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Purchase Date
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Amount (USD)
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Status
                            </th>
                            <th scope="col" class="px-6 py-3 rounded-tr-md">
                                Invoice
                            </th>
                        </tr>            
                    </thead>
                    <tbody>
                    <tr class="bg-gray-50 dark:bg-gray-900">
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500 text-white">
                            No order history found
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>   
    </div> --}}
</div>
@include('partials.footer')
@endsection

@section('js-files')
@endsection