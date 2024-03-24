@extends('templates.head')

@section('title')
<title>Terms and Condtions</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
@endsection

@section('body')
<div class="bg-gray-900 min-h-screen p-8 py-8 mx-auto max-w-screen-xl">
    <div class="flex text-3xl border-b pb-2 border-gray-700 mb-4">
        Terms and Conditions
    </div>
    <ul class="space-y-3 list-disc list-inside text-gray-300">
        <li>
            Any violation of the terms and condtions will result in immediate account closure without a refund.
        </li>
        <li>
            You may only use the service as it was intended.
        </li>
        <li>
            Maldev Academy does not hold any responsibility for damage that might occur due to the usage of our services. By using our service you take full responsibility for your actions.
        </li>
        <li>
            Users must not use any of the knowledge or content for unlawful purposes.
        </li>
        <li>
            Users must respect Maldev Academy's intellectual property.
        </li>
        <li>
            Users must not share or resell accounts.
        </li>
        <li>
            The use of automated scripts to download scrape content and code is prohibited.
        </li>
        <li>
            Even if the requests aren't automated, sending a large volume of requests in a short period can lead to the account being locked out.
        </li>
        <li>
            The usage of VPN or other IP modifiers to circumvent throttling is prohibited.
        </li>
        <li>
            Providing false payment information, including name and billing address can result in temporary or permanent account lockouts.
        </li>
        <li>
            Maldev Academy reserves the right to terminate any account found in violation of the terms and conditions.
        </li>
        <li>
            Maldev Academy reserves the right to change these terms without notification.
        </li>
    </ul>
    <div class="flex text-3xl border-b pb-2 border-gray-700 mb-4 mt-8">
        Refund Policy
    </div>
    <ul class="space-y-3 list-disc list-inside text-gray-300">
        <li>
            Refunds are permitted for up to 14 days of purchase.
        </li>
        <li>
            To request a refund please contact our support team at help@maldevacademy.com.
        </li>
    </ul>
    <div class="flex text-3xl border-b pb-2 border-gray-700 mb-4 mt-8">
        Privacy & Cookie Policy
    </div>
    <ul class="space-y-3 list-disc list-inside text-gray-300">
        <div>
            We use essential cookies that are necessary for the proper functioning of our website and to provide you with the services you have requested. These cookies cannot be disabled and by using thise website you agree to these terms.
            These cookies fall into the following categories:
        </div>
        
        <div>
            Authentication Cookies: These cookies are essential for user authentication. They are used to verify your identity when you log in to our website.
        </div>
        
        <div>
            Payment & Fraud Detection Cookies: These cookies are essential for processing payments and detecting fraudulent payments.
        </div>
        
        <div>
            Security Cookies: These cookies are essential for the website's security and protect against malicious activity.
        </div>
        <div>
            Our third-party providers for website security & payment processing may use tracking cookies as part of their operations, 
            however we do not use tracking cookies or non-essential cookies.
        </div>
        <div>
            We may log IP addresses and user agents as part of our efforts to deter and detect abuse, fraud, scraping, 
            account sharing and other violations of our terms and conditions.
        </div>
        
    </ul>
</div>
@include('partials.footer')
@endsection

@section('js-files')
@endsection