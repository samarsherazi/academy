@extends('templates.head')

@section('title')
<title>Database Updates</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
@endsection

@section('body')

<div class="faq-container">
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-screen-2xl sm:py-16 lg:px-6">
            <h2 class="mb-8 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">Database Updates</h2>
            <div class="w-full pt-8 text-left border-t border-gray-200 dark:border-gray-700">
                <ol class="relative border-l border-gray-200 dark:border-gray-700">
                    <li class="mt-4 ml-4">
                        <div class="absolute w-3 h-3 bg-gray-200 rounded-full mt-1.5 -left-1.5 border border-white dark:border-gray-900 dark:bg-gray-700"></div>
                        <time class="mb-1 text-sm font-normal leading-none text-gray-400 dark:text-gray-500">April 2024</time>
                        <div class="block">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white inline">Database Update <span class="bg-red-100 text-red-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300 ms-3">Coming Soon</span></h3>
                        </div>
                        <p class="text-base font-normal text-gray-500 dark:text-gray-400 mb-2">TBD</p>
                        <div class="w-full overflow-x-auto overflow-y-auto h-[600px]">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <tbody>
                                    <tr class="bg-white border-b-[2px] dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4 font-semibold text-white">
                                            Technique
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-white">
                                            Language
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-white">
                                            Target OS
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4 w-[700px]">
                                            Enumerate Remote Host
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Custom SMBClient
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            SMB Pass-The-Hash
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr> 
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Anonymous SMB Login
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr> 
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Share Enumeration
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            List SMB Files
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Download/Upload Via SMB
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr> 
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                           Query SMB Share Permissions
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Service Control Manager (SCM) Interaction
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr> 
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Query Remote Service
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr> 
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Start Remote Registry
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr> 
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Create Remote Service
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr> 
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Delete Remote Service
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr> 
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Query Remote Registry Key
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr> 
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            LDAP Query
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 text-sky-500 ms-3">Python</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Process Hollowing
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Threadless Injection
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Module Overloading
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Module Stomping
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Ghost Process Injection
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr> 
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Herpaderping Process Injection
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>    
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            TBD
                                        </td>
                                        <td class="px-6 py-4">
                                            TBD
                                        </td>
                                        <td class="px-6 py-4">
                                            TBD
                                        </td>
                                    </tr>  
                                </tbody>
                            </table>
                        </div>
                    </li>                 
                    <li class="mt-4 ml-4">
                        <div class="absolute w-3 h-3 bg-gray-200 rounded-full mt-1.5 -left-1.5 border border-white dark:border-gray-900 dark:bg-gray-700"></div>
                        <time class="mb-1 text-sm font-normal leading-none text-gray-400 dark:text-gray-500">March 2024</time>
                        <div class="block">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white inline"> Database Update <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-green-400/10 dark:text-green-500 ms-3">Released</span></h3>
                        </div>
                        <p class="text-base font-normal text-gray-500 dark:text-gray-400 mb-2">70+ snippets. An overview of the notable techniques is listed below.</p>
                        <div class="w-full overflow-x-auto overflow-y-auto h-[600px]">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <tbody>
                                    <tr class="bg-white border-b-[2px] dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4 font-semibold text-white">
                                            Technique
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-white">
                                            Language
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-white">
                                            Target OS
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4 w-[700px]">
                                            LSASS Dump Via RtlReportSilentProcessExit
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4 w-[700px]">
                                            LSASS Dump Via MiniDumpWriteDump
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4 w-[700px]">
                                            LSASS Dump Via Seclogon Race Condition
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4 w-[700px]">
                                           Bring Your Own Protocol Handle
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4 w-[700px]">
                                           User Access Control (UAC)
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Create Local/Remote Service
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Persistence Via Startup Folder
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Clipboard Data Theft
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Start Local/Remote Service
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Create Local User
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Add User To Local Group
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Enable WDigest
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Enable/Disable Restricted Admin
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Enable/Disable RDP
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Shell Execution
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            DNS Lookup
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            ICMP Echo
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Hide Console Window
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Token Impersonation
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Privilege Query
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Malware Binary Signing
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Port Scanning (TCP/UDP)
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                           File Upload Via SMB
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                           CFG Query
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Token Querying
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Host Check
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            XLL Templates
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Custom Run As
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Named Pipes
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>    
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Anti-Debugging
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>      
                                </tbody>
                            </table>
                        </div>
                    </li>
                    <li class="ml-4 mt-4">
                        <div class="absolute w-3 h-3 bg-gray-200 rounded-full mt-1.5 -left-1.5 border border-white dark:border-gray-900 dark:bg-gray-700"></div>
                        <time class="mb-1 text-sm font-normal leading-none text-gray-400 dark:text-gray-500">February 2024</time>
                        <div class="block">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white inline">Initial Launch <span class="text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-green-400/10 dark:text-green-500 ms-3">Released</span></h3>
                        </div>
                        <p class="text-base font-normal text-gray-500 dark:text-gray-400 mb-2">300+ snippets. An overview of the notable techniques is listed below.</p>
                        <div class="w-full overflow-x-auto overflow-y-auto h-[600px]">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <tbody>
                                    <tr class="bg-white border-b-[2px] dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4 font-semibold text-white">
                                            Technique
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-white">
                                            Language
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-white">
                                            Target OS
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4 w-[700px]">
                                            AES Payload Encryption & Decryption
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            RC4 Payload Encryption & Decryption
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Alertable Functions
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Check Debug Object Handle And Port
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            APC Queues
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Payload Injection
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            API Hammering
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            AMSI Evasion
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            ETW Evasion
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Hardware Hooks
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Argument Spoofing
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Indirect Syscalls
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            HellsHall
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            ROP HellsHall
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            NTDLL Unhooking
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            CRT Removal
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Binary Properties (Icon + Metadata)
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                           Compile-Time String Encryption
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C++</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            GetModuleHandle Replacement
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C++</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            GetProcAddress Replacement
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C++</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                           Hashing Algorithms (CRC, Djb2, Lose-Lose, Generic)
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Obfuscation (IPv4Fuscation, IPv6Fuscation, UUIDFuscation, MacFuscation)
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            GetProcAddress Replacement
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            PPID Spoofing
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Portable Executable Headers Retrieval
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Process Enumeration
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Thread Enumeration
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Process Creation
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            File Creation
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Registry Interaction
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Disk Interaction
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Payload Staging (Registry, Web)
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Malware Kill Date
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Self-Deletion
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Function Stomping
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>  
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Malware Kill Date
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr> 
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            IAT Camouflage
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Function Replacements (e.g. malloc, strcpy, ZeroMemory)
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Domain Join Check
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>   
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4">
                                            Detect Virtualized Environments
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded dark:bg-blue-400/10 dark:text-sky-500 ms-3">C</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            Windows
                                        </td>
                                    </tr>     
                                </tbody>
                            </table>
                        </div>
                    </li>
                </ol>
            </div>
        </div>
    </section>
</div>



@include('partials.footer')
@endsection

@section('js-files')

@endsection