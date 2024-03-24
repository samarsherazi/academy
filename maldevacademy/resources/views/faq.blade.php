@extends('templates.head')

@section('title')
<title>Frequently Asked Questions</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
@endsection

@section('body')


<div class="margin-container py-10">
    <div class="text-center">
        <h1 class="mb-2 text-3xl tracking-tight text-white font-mono">Frequently Asked Questions</h1>
    </div>
    <section>
        <div class="container px-6 py-12 mx-auto">
            <div class="mt-8 space-y-8 lg:mt-12">

                <div class="p-8 rounded-lg bg-gray-800">
                    <button class="question flex items-center justify-between w-full">
                        <h1 class="font-semibold text-white">What is Maldev Academy Code Search?</h1>
    
                        <svg class="expand-faq-icon transition-transform duration-300 ease-in-out transform rotate-0 w-6 h-6 text-gray-400 transition duration-75 " fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                            <path d="m773.75 597.88c-0.45312-8.7852-3.9609-17.137-9.918-23.613l-272.06-294.73h0.003906c-6.8281-7.3594-16.301-11.707-26.332-12.082-10.031-0.37891-19.801 3.2461-27.16 10.074-7.3594 6.8281-11.707 16.297-12.082 26.328-0.37891 10.035 3.2461 19.805 10.074 27.164l248.2 268.99-248.2 268.99v-0.003907c-6.8281 7.3594-10.453 17.129-10.074 27.164 0.375 10.031 4.7227 19.5 12.082 26.328 7.3594 6.8281 17.129 10.453 27.16 10.074 10.031-0.375 19.504-4.7227 26.332-12.082l272.06-294.73h-0.003906c6.957-7.5547 10.539-17.613 9.918-27.867z"/>
                        </svg>
                    </button>
                    <p class="answer hidden mt-6 text-sm text-gray-300">
                        Maldev Academy Code Search is a searchable database of malware development code snippets.
                    </p>
                </div>

                <div class="p-8 rounded-lg bg-gray-800">
                    <button class="question flex items-center justify-between w-full">
                        <h1 class="font-semibold text-white">What's the purpose of Maldev Academy Code Search?</h1>
    
                        <svg class="expand-faq-icon transition-transform duration-300 ease-in-out transform rotate-0 w-6 h-6 text-gray-400 transition duration-75 " fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                            <path d="m773.75 597.88c-0.45312-8.7852-3.9609-17.137-9.918-23.613l-272.06-294.73h0.003906c-6.8281-7.3594-16.301-11.707-26.332-12.082-10.031-0.37891-19.801 3.2461-27.16 10.074-7.3594 6.8281-11.707 16.297-12.082 26.328-0.37891 10.035 3.2461 19.805 10.074 27.164l248.2 268.99-248.2 268.99v-0.003907c-6.8281 7.3594-10.453 17.129-10.074 27.164 0.375 10.031 4.7227 19.5 12.082 26.328 7.3594 6.8281 17.129 10.453 27.16 10.074 10.031-0.375 19.504-4.7227 26.332-12.082l272.06-294.73h-0.003906c6.957-7.5547 10.539-17.613 9.918-27.867z"/>
                        </svg>
                    </button>
                    <p class="answer hidden mt-6 text-sm text-gray-300">
                        Maldev Academy Code Search serves several purposes. For example, it reduces the time developers have to re-write code during engagements since they can quickly reference code snippets. 
                        Another example is using the service for practical malware development learning for those that are learning malware development.
                    </p>
                </div>

                <div class="p-8 rounded-lg bg-gray-800">
                    <button class="question flex items-center justify-between w-full">
                        <h1 class="font-semibold text-white">What does each code snippet consist of?</h1>
    
                        <svg class="expand-faq-icon transition-transform duration-300 ease-in-out transform rotate-0 w-6 h-6 text-gray-400 transition duration-75 " fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                            <path d="m773.75 597.88c-0.45312-8.7852-3.9609-17.137-9.918-23.613l-272.06-294.73h0.003906c-6.8281-7.3594-16.301-11.707-26.332-12.082-10.031-0.37891-19.801 3.2461-27.16 10.074-7.3594 6.8281-11.707 16.297-12.082 26.328-0.37891 10.035 3.2461 19.805 10.074 27.164l248.2 268.99-248.2 268.99v-0.003907c-6.8281 7.3594-10.453 17.129-10.074 27.164 0.375 10.031 4.7227 19.5 12.082 26.328 7.3594 6.8281 17.129 10.453 27.16 10.074 10.031-0.375 19.504-4.7227 26.332-12.082l272.06-294.73h-0.003906c6.957-7.5547 10.539-17.613 9.918-27.867z"/>
                        </svg>
                    </button>
                    <p class="answer hidden mt-6 text-sm text-gray-300">
                        Each snippet has several associated attributes to make it as easy as possible to use. See the <a class="hover:underline text-blue-500" href="{{route('guide')}}">Search Guide</a> for detailed information about the snippet structure.
                    </p>
                </div>

                <div class="p-8 rounded-lg bg-gray-800">
                    <button class="question flex items-center justify-between w-full">
                        <h1 class="font-semibold text-white">What programming languages are used?</h1>
    
                        <svg class="expand-faq-icon transition-transform duration-300 ease-in-out transform rotate-0 w-6 h-6 text-gray-400 transition duration-75 " fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                            <path d="m773.75 597.88c-0.45312-8.7852-3.9609-17.137-9.918-23.613l-272.06-294.73h0.003906c-6.8281-7.3594-16.301-11.707-26.332-12.082-10.031-0.37891-19.801 3.2461-27.16 10.074-7.3594 6.8281-11.707 16.297-12.082 26.328-0.37891 10.035 3.2461 19.805 10.074 27.164l248.2 268.99-248.2 268.99v-0.003907c-6.8281 7.3594-10.453 17.129-10.074 27.164 0.375 10.031 4.7227 19.5 12.082 26.328 7.3594 6.8281 17.129 10.453 27.16 10.074 10.031-0.375 19.504-4.7227 26.332-12.082l272.06-294.73h-0.003906c6.957-7.5547 10.539-17.613 9.918-27.867z"/>
                        </svg>
                    </button>
                    <p class="answer hidden mt-6 text-sm text-gray-300">
                        The database mostly consists of C and Assembly, however, it may be expanded in the future to encompass other languages.
                    </p>
                </div>

                <div class="p-8 rounded-lg bg-gray-800">
                    <button class="question flex items-center justify-between w-full">
                        <h1 class="font-semibold text-white">Are you adding more code snippets?</h1>
    
                        <svg class="expand-faq-icon transition-transform duration-300 ease-in-out transform rotate-0 w-6 h-6 text-gray-400 transition duration-75 " fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                            <path d="m773.75 597.88c-0.45312-8.7852-3.9609-17.137-9.918-23.613l-272.06-294.73h0.003906c-6.8281-7.3594-16.301-11.707-26.332-12.082-10.031-0.37891-19.801 3.2461-27.16 10.074-7.3594 6.8281-11.707 16.297-12.082 26.328-0.37891 10.035 3.2461 19.805 10.074 27.164l248.2 268.99-248.2 268.99v-0.003907c-6.8281 7.3594-10.453 17.129-10.074 27.164 0.375 10.031 4.7227 19.5 12.082 26.328 7.3594 6.8281 17.129 10.453 27.16 10.074 10.031-0.375 19.504-4.7227 26.332-12.082l272.06-294.73h-0.003906c6.957-7.5547 10.539-17.613 9.918-27.867z"/>
                        </svg>
                    </button>
                    <p class="answer hidden mt-6 text-sm text-gray-300">
                        Yes, we're constantly adding to the database almost every month.
                    </p>
                </div>

                <div class="p-8 rounded-lg bg-gray-800">
                    <button class="question flex items-center justify-between w-full">
                        <h1 class="font-semibold text-white">Where can I find my receipt?</h1>
    
                        <svg class="expand-faq-icon transition-transform duration-300 ease-in-out transform rotate-0 w-6 h-6 text-gray-400 transition duration-75 " fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                            <path d="m773.75 597.88c-0.45312-8.7852-3.9609-17.137-9.918-23.613l-272.06-294.73h0.003906c-6.8281-7.3594-16.301-11.707-26.332-12.082-10.031-0.37891-19.801 3.2461-27.16 10.074-7.3594 6.8281-11.707 16.297-12.082 26.328-0.37891 10.035 3.2461 19.805 10.074 27.164l248.2 268.99-248.2 268.99v-0.003907c-6.8281 7.3594-10.453 17.129-10.074 27.164 0.375 10.031 4.7227 19.5 12.082 26.328 7.3594 6.8281 17.129 10.453 27.16 10.074 10.031-0.375 19.504-4.7227 26.332-12.082l272.06-294.73h-0.003906c6.957-7.5547 10.539-17.613 9.918-27.867z"/>
                        </svg>
                    </button>
                    <p class="answer hidden mt-6 text-sm text-gray-300">
                        Your receipt is emailed to you upon subscribing. You can also request one from the support team at help@maldevacademy.com.
                    </p>
                </div>

                <div class="p-8 rounded-lg bg-gray-800">
                    <button class="question flex items-center justify-between w-full">
                        <h1 class="font-semibold text-white">I keep getting rate limited, what do I do?</h1>
    
                        <svg class="expand-faq-icon transition-transform duration-300 ease-in-out transform rotate-0 w-6 h-6 text-gray-400 transition duration-75 " fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                            <path d="m773.75 597.88c-0.45312-8.7852-3.9609-17.137-9.918-23.613l-272.06-294.73h0.003906c-6.8281-7.3594-16.301-11.707-26.332-12.082-10.031-0.37891-19.801 3.2461-27.16 10.074-7.3594 6.8281-11.707 16.297-12.082 26.328-0.37891 10.035 3.2461 19.805 10.074 27.164l248.2 268.99-248.2 268.99v-0.003907c-6.8281 7.3594-10.453 17.129-10.074 27.164 0.375 10.031 4.7227 19.5 12.082 26.328 7.3594 6.8281 17.129 10.453 27.16 10.074 10.031-0.375 19.504-4.7227 26.332-12.082l272.06-294.73h-0.003906c6.957-7.5547 10.539-17.613 9.918-27.867z"/>
                        </svg>
                    </button>
                    <p class="answer hidden mt-6 text-sm text-gray-300">
                        The website implements rate limiting on the entirety of the website.
                        With that said, it shouldn't impact most users, but if you are being impacted then consider slowing down your activity.
                    </p>
                </div>

                <div class="p-8 rounded-lg bg-gray-800">
                    <button class="question flex items-center justify-between w-full">
                        <h1 class="font-semibold text-white">How can I add a discount coupon?</h1>
    
                        <svg class="expand-faq-icon transition-transform duration-300 ease-in-out transform rotate-0 w-6 h-6 text-gray-400 transition duration-75 " fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                            <path d="m773.75 597.88c-0.45312-8.7852-3.9609-17.137-9.918-23.613l-272.06-294.73h0.003906c-6.8281-7.3594-16.301-11.707-26.332-12.082-10.031-0.37891-19.801 3.2461-27.16 10.074-7.3594 6.8281-11.707 16.297-12.082 26.328-0.37891 10.035 3.2461 19.805 10.074 27.164l248.2 268.99-248.2 268.99v-0.003907c-6.8281 7.3594-10.453 17.129-10.074 27.164 0.375 10.031 4.7227 19.5 12.082 26.328 7.3594 6.8281 17.129 10.453 27.16 10.074 10.031-0.375 19.504-4.7227 26.332-12.082l272.06-294.73h-0.003906c6.957-7.5547 10.539-17.613 9.918-27.867z"/>
                        </svg>
                    </button>
                    <p class="answer hidden mt-6 text-sm text-gray-300">
                        When checking out click the "Add discount" link to add a discount coupon.
                        <img src="{{asset('/css/images/discount-coupon.png')}}" alt="Discount Coupon" class="max-w-[1000px] my-2">
                    </p>
                </div>

                <div class="p-8 rounded-lg bg-gray-800">
                    <button class="question flex items-center justify-between w-full">
                        <h1 class="font-semibold text-white">How do I get a receipt for my employer?</h1>
    
                        <svg class="expand-faq-icon transition-transform duration-300 ease-in-out transform rotate-0 w-6 h-6 text-gray-400 transition duration-75 " fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                            <path d="m773.75 597.88c-0.45312-8.7852-3.9609-17.137-9.918-23.613l-272.06-294.73h0.003906c-6.8281-7.3594-16.301-11.707-26.332-12.082-10.031-0.37891-19.801 3.2461-27.16 10.074-7.3594 6.8281-11.707 16.297-12.082 26.328-0.37891 10.035 3.2461 19.805 10.074 27.164l248.2 268.99-248.2 268.99v-0.003907c-6.8281 7.3594-10.453 17.129-10.074 27.164 0.375 10.031 4.7227 19.5 12.082 26.328 7.3594 6.8281 17.129 10.453 27.16 10.074 10.031-0.375 19.504-4.7227 26.332-12.082l272.06-294.73h-0.003906c6.957-7.5547 10.539-17.613 9.918-27.867z"/>
                        </svg>
                    </button>
                    <p class="answer hidden mt-6 text-sm text-gray-300">
                        You can enter your employer's information in the checkout form prior to subscribing, as shown in the image below. You may need to enter your postal code or zip code first.
                         After subscribing, the receipt will be emailed to you.
                        <img src="{{asset('/css/images/checkout-employer.png')}}" alt="Checkout form" class="max-w-[1000px] my-2">
                    </p>
                </div>

                <div class="p-8 rounded-lg bg-gray-800">
                    <button class="question flex items-center justify-between w-full">
                        <h1 class="font-semibold text-white">I subscribed without adding my employer's details. How can I modify my receipt to add my employer's details?</h1>
    
                        <svg class="expand-faq-icon transition-transform duration-300 ease-in-out transform rotate-0 w-6 h-6 text-gray-400 transition duration-75 " fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                            <path d="m773.75 597.88c-0.45312-8.7852-3.9609-17.137-9.918-23.613l-272.06-294.73h0.003906c-6.8281-7.3594-16.301-11.707-26.332-12.082-10.031-0.37891-19.801 3.2461-27.16 10.074-7.3594 6.8281-11.707 16.297-12.082 26.328-0.37891 10.035 3.2461 19.805 10.074 27.164l248.2 268.99-248.2 268.99v-0.003907c-6.8281 7.3594-10.453 17.129-10.074 27.164 0.375 10.031 4.7227 19.5 12.082 26.328 7.3594 6.8281 17.129 10.453 27.16 10.074 10.031-0.375 19.504-4.7227 26.332-12.082l272.06-294.73h-0.003906c6.957-7.5547 10.539-17.613 9.918-27.867z"/>
                        </svg>
                    </button>
                    <p class="answer hidden mt-6 text-sm text-gray-300">
                        You need to contact our payment processor to make changes to a receipt that was already issued.
                        Go to <a class="hover:underline text-blue-500 cursor-pointer" href="https://paddle.net/">Paddle.net</a>, click "Look up my purchase" and request an to update your receipt.
                        <br><br>
                        The request must go through Paddle as it's currently not possible for the support team to make changes to a receipt after it's been issued.
                    </p>
                </div>

                <div class="p-8 rounded-lg bg-gray-800">
                    <button class="question flex items-center justify-between w-full">
                        <h1 class="font-semibold text-white">Do you have plans for organizations that want to enroll several users?</h1>
    
                        <svg class="expand-faq-icon transition-transform duration-300 ease-in-out transform rotate-0 w-6 h-6 text-gray-400 transition duration-75 " fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                            <path d="m773.75 597.88c-0.45312-8.7852-3.9609-17.137-9.918-23.613l-272.06-294.73h0.003906c-6.8281-7.3594-16.301-11.707-26.332-12.082-10.031-0.37891-19.801 3.2461-27.16 10.074-7.3594 6.8281-11.707 16.297-12.082 26.328-0.37891 10.035 3.2461 19.805 10.074 27.164l248.2 268.99-248.2 268.99v-0.003907c-6.8281 7.3594-10.453 17.129-10.074 27.164 0.375 10.031 4.7227 19.5 12.082 26.328 7.3594 6.8281 17.129 10.453 27.16 10.074 10.031-0.375 19.504-4.7227 26.332-12.082l272.06-294.73h-0.003906c6.957-7.5547 10.539-17.613 9.918-27.867z"/>
                        </svg>
                    </button>
                    <p class="answer hidden mt-6 text-sm text-gray-300">
                        Yes we do. Please contact us at help@maldevacademy.com and provide the number of users you would like to enroll.
                    </p>
                </div>
                
    
                <div class="p-8 rounded-lg bg-gray-800">
                    <button class="question flex items-center justify-between w-full">
                        <h1 class="font-semibold text-white">I need help! Where can I contact you for more information?</h1>
    
                        <svg class="expand-faq-icon transition-transform duration-300 ease-in-out transform rotate-0 w-6 h-6 text-gray-400 transition duration-75 " fill="currentColor" version="1.1" viewBox="0 0 1200 1200" xmlns="http://www.w3.org/2000/svg">
                            <path d="m773.75 597.88c-0.45312-8.7852-3.9609-17.137-9.918-23.613l-272.06-294.73h0.003906c-6.8281-7.3594-16.301-11.707-26.332-12.082-10.031-0.37891-19.801 3.2461-27.16 10.074-7.3594 6.8281-11.707 16.297-12.082 26.328-0.37891 10.035 3.2461 19.805 10.074 27.164l248.2 268.99-248.2 268.99v-0.003907c-6.8281 7.3594-10.453 17.129-10.074 27.164 0.375 10.031 4.7227 19.5 12.082 26.328 7.3594 6.8281 17.129 10.453 27.16 10.074 10.031-0.375 19.504-4.7227 26.332-12.082l272.06-294.73h-0.003906c6.957-7.5547 10.539-17.613 9.918-27.867z"/>
                        </svg>
                    </button>
                    <p class="answer hidden mt-6 text-sm text-gray-300">
                        help@maldevacademy.com
                    </p>
                </div>
    
            </div>
        </div>
    </section>
</div>
@include('partials.footer')
@endsection

@section('js-files')
<script>
    document.addEventListener('DOMContentLoaded', () => {
    const questions = document.querySelectorAll('.question');

    questions.forEach(question => {
        question.addEventListener('click', () => {
            // Toggle the 'hidden' class on the next sibling element (the answer)
            const answer = question.nextElementSibling;
            answer.classList.toggle('hidden');

            // Find the expand-faq-icon within the clicked question
            const icon = question.querySelector('.expand-faq-icon');

            // Toggle the rotation of the icon
            if (icon.classList.contains('rotate-0')) {
                icon.classList.remove('rotate-0');
                icon.classList.add('rotate-90');
            } else {
                icon.classList.remove('rotate-90');
                icon.classList.add('rotate-0');
            }
        });
    });
});
</script>
@endsection