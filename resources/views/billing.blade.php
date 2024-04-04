@extends('templates.head')

@section('title')
<title>Billing</title>
@endsection

@section('css-files')
@vite('resources/css/app.css')
@endsection

@section('body')

<!-- Display success message -->
@if (session('successMessage'))
    <div class="flex justify-center p-4 my-4">
        <div class="bg-green-100 border border-green-400 text-green-700 text-center px-4 py-3 rounded relative w-full max-w-4xl" role="alert">
            <span class="block sm:inline">{{ session('successMessage') }}</span>
        </div>
    </div>
@endif

<!-- Display custom error message -->
@if (session('errorMessage'))
    <div class="flex justify-center p-4 my-4">
        <div class="bg-red-100 border border-red-400 text-red-700 text-center px-4 py-3 rounded relative w-full max-w-4xl" role="alert">
            {{ session('errorMessage') }}
        </div>
    </div>
@endif

{{-- If a subscription exists but without the latest billing details then we're waiting for transaction.completed --}}
{{-- @if($latestSubscription && !$latestBillingDetails)
<div class="flex justify-center p-4 my-4">
    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 text-center px-4 py-3 rounded relative w-full max-w-4xl" role="alert">
        It may take a few minutes for your profile to update and for the invoice to become available.
    </div>
</div>
@endif --}}

<div class="p-12">
    {{-- If the user has any billing details for the current sub_id, then show the overview --}}
    @if($latestBillingDetails)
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
                @if($latestBillingDetails->plan)
                    <div class="text-md">{{ $latestBillingDetails->plan }}</div>
                @else
                    <div class="text-md">Pending</div>
                @endif
                @else
                    <div class="text-md">None</div>
                @endif
            </div>
            <div class="my-8">
                <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Card Details</h2>
                @if($latestBillingDetails->last4 && $latestBillingDetails->expiry_date)
                <div class="text-md">
                    Ending in {{ $latestBillingDetails->last4 }} (Expiry: {{ \Carbon\Carbon::parse($latestBillingDetails->expiry_date)->format('m/y') }})
                </div>
                @else
                    <div class="text-md">N/A</div>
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
            <div class="my-8">
                <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Next Billing Date</h2>
                @if(auth()->user()->hasActiveSubscription() && $latestSubscription->auto_renew == true)
                <div class="text-md">
                    {{ \Carbon\Carbon::parse($latestSubscription->subscription_expiry_date)->format('F, jS Y') }} (Annually)
                </div>
                @else
                <div class="text-md">
                    None
                </div>
                @endif
            </div>
        </div>   
    </div>
    {{-- If the user has no transaction record, just show the expiration date --}}
    @else
    <div class="subscription-overview-container flex flex-col items-center">
        <div class="email-settings w-full max-w-4xl p-8 bg-gray-800 rounded border shadow border-gray-600 mb-8">
            <div class="flex justify-center border-b border-gray-600">
                <h2 class="mb-8 text-3xl tracking-tight font-mono text-white">Subscription Overview</h2>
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
            <div class="my-8">
                <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Next Billing Date</h2>
                @if(auth()->user()->hasActiveSubscription() && $latestSubscription->auto_renew == true)
                <div class="text-md">
                    {{ \Carbon\Carbon::parse($latestSubscription->subscription_expiry_date)->format('F, jS Y') }} (Annually)
                </div>
                @else
                <div class="text-md">
                    None
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <div class="subscription-mgmt-container flex flex-col items-center">
        <div class="email-settings w-full max-w-4xl p-8 bg-gray-800 rounded border shadow border-gray-600 mb-8">
            <div class="flex justify-center border-b border-gray-600">
                <h2 class="mb-8 text-3xl tracking-tight font-mono text-white">Subscription Management</h2>
            </div>
            <div class="my-8">
                <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Auto-Renewal</h2>
                <label class="relative inline-flex items-center cursor-pointer">
                    {{-- If auto renew is off + subscription is expired = disable auto-renew, bc they have to buy a new sub --}}
                    @if($latestSubscription->auto_renew == false && !auth()->user()->hasActiveSubscription())
                    <input disabled type="checkbox" id="autoRenewalToggle" value="" class="sr-only peer" {{ $latestSubscription->auto_renew ? 'checked' : '' }}>
                    @else
                    <input type="checkbox" id="autoRenewalToggle" value="" class="sr-only peer" {{ $latestSubscription->auto_renew ? 'checked' : '' }}>
                    @endif
                    <div class="w-11 h-6 bg-gray-200 rounded-full dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                    @if($latestSubscription->auto_renew)
                    <span id="autoRenewalLabel" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">On</span>
                    @else
                    <span id="autoRenewalLabel" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Off</span>
                    @endif
                </label>
            </div>
            {{-- If auto renew is off + subscription is expired = disable auto-renew, bc they have to buy a new sub --}}
            @if($latestSubscription->auto_renew == false && !auth()->user()->hasActiveSubscription())
            <div class="my-8">
                <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Payment Method</h2>
                <button disabled id="updatePaymentButton" data-subscription-id="{{ $latestSubscription->subscription_id }}" class="w-fit text-white bg-gray-700 cursor-pointer font-medium rounded-lg text-md px-5 py-2.5 text-center mr-3 md:mr-0 dark:bg-gray-600">Update Payment Method</button>
            </div>
            @else
            <div class="my-8">
                <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Payment Method</h2>
                <button id="updatePaymentButton" data-subscription-id="{{ $latestSubscription->subscription_id }}" class="w-fit text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-md px-5 py-2.5 text-center mr-3 md:mr-0 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Update Payment Method</button>
            </div>
            @endif
        </div>   
    </div>
    
    @if($latestBillingDetails)
    <div class="invoice-mgmt-container flex flex-col items-center">
        <div class="w-full max-w-4xl p-8 bg-gray-800 rounded border shadow border-gray-600 mb-8">
            <div class="flex justify-center border-b border-gray-600">
                <h2 class="mb-8 text-3xl tracking-tight font-mono text-white">Invoice & Tax</h2>
            </div>
            {{-- <form method="POST" action="{{route('updateInvoiceInformation')}}">
                @csrf
                <div class="my-8">
                    <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Business Name <span class="text-red-700">*</span></h2>
                    <div>
                        <input type="text" value="{{ $businessInformation->company_name ?? '' }}"  name="business-name" placeholder="Acme Corp." class="text-white bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    </div>
                </div>
                <div class="my-8">
                    <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Business Number</h2>
                    <div>
                        <input type="text" value="{{ $businessInformation->company_number ?? '' }}"  name="business-number" placeholder="123456789" class="text-white bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    </div>
                </div>
                <div class="my-8">
                    <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Tax ID</h2>
                    <div>
                        <input type="text" value="{{ $businessInformation->vat ?? '' }}" name="business-tax-id" placeholder="12-3456789" class="text-white bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    </div>
                </div>
                <div class="mb-8">
                    <button type="submit" class="w-fit text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-md px-5 py-2.5 text-center mr-3 md:mr-0 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Update</button>
                </div>
            </form> --}}
            <form action="{{route('updateAddress')}}" method="POST" class="border-t-[1px] border-gray-600">
                @csrf
                <div class="my-8">
                    <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Street</h2>
                    <div>
                        <input type="text" value="{{ $businessInformation->street ?? '' }}" name="business-street" placeholder="1234 Street" class="text-white bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    </div>
                </div>
                <div class="my-8">
                    <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Region</h2>
                    <div>
                        <input type="text" value="{{ $businessInformation->region ?? '' }}" name="business-region" placeholder="Quebec" class="text-white bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    </div>
                </div>
                <div class="my-8">
                    <h2 class="mb-2 text-xl tracking-tight font-medium text-white">City</h2>
                    <div>
                        <input type="text" value="{{ $businessInformation->city ?? '' }}" name="business-city" placeholder="Montreal" class="text-white bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    </div>
                </div>
                <div class="my-8">
                    <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Postal Code <span class="text-xs italic">(Required for some countries)</span></h2>
                    <div>
                        <input type="text" value="{{ $businessInformation->postal_code ?? '' }}" name="business-postal-code" placeholder="10010" class="text-white bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    </div>
                </div>
                <div class="my-8">
                    <h2 class="mb-2 text-xl tracking-tight font-medium text-white">Country <span class="text-red-700">*</span></h2>
                    <select id="business-country" name="business-country" onchange="this.classList.remove('text-gray-400');" class="text-gray-400 bg-gray-50 border border-gray-300 text-md rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        <option {{ $businessInformation->country === null ? 'selected' : '' }}></option>
                        <option value="AX">Aland Islands</option>
                        <option value="AL">Albania</option>
                        <option value="DZ">Algeria</option>
                        <option value="AS">American Samoa</option>
                        <option value="AD">Andorra</option>
                        <option value="AO">Angola</option>
                        <option value="AI">Anguilla</option>
                        <option value="AQ">Antarctica</option>
                        <option value="AG">Antigua and Barbuda</option>
                        <option value="AR">Argentina</option>
                        <option value="AM">Armenia</option>
                        <option value="AW">Aruba</option>
                        <option value="AU">Australia</option>
                        <option value="AT">Austria</option>
                        <option value="AZ">Azerbaijan</option>
                        <option value="BS">Bahamas</option>
                        <option value="BH">Bahrain</option>
                        <option value="BD">Bangladesh</option>
                        <option value="BB">Barbados</option>
                        <option value="BE">Belgium</option>
                        <option value="BZ">Belize</option>
                        <option value="BJ">Benin</option>
                        <option value="BM">Bermuda</option>
                        <option value="BT">Bhutan</option>
                        <option value="BO">Bolivia</option>
                        <option value="BQ">Bonaire, Sint Eustatius and Saba</option>
                        <option value="BA">Bosnia and Herzegovina</option>
                        <option value="BW">Botswana</option>
                        <option value="BV">Bouvet Island</option>
                        <option value="BR">Brazil</option>
                        <option value="IO">British Indian Ocean Territory</option>
                        <option value="BN">Brunei Darussalam</option>
                        <option value="BG">Bulgaria</option>
                        <option value="BF">Burkina Faso</option>
                        <option value="BI">Burundi</option>
                        <option value="KH">Cambodia</option>
                        <option value="CM">Cameroon</option>
                        <option value="CA">Canada</option>
                        <option value="CV">Cape Verde</option>
                        <option value="KY">Cayman Islands</option>
                        <option value="TD">Chad</option>
                        <option value="CL">Chile</option>
                        <option value="CN">China</option>
                        <option value="CX">Christmas Island</option>
                        <option value="CC">Cocos (Keeling) Islands</option>
                        <option value="CO">Colombia</option>
                        <option value="KM">Comoros</option>
                        <option value="CG">Congo</option>
                        <option value="CK">Cook Islands</option>
                        <option value="CR">Costa Rica</option>
                        <option value="CI">Cote D'Ivoire</option>
                        <option value="HR">Croatia</option>
                        <option value="CW">Curacao</option>
                        <option value="CY">Cyprus</option>
                        <option value="CZ">Czech Republic</option>
                        <option value="DK">Denmark</option>
                        <option value="DJ">Djibouti</option>
                        <option value="DM">Dominica</option>
                        <option value="DO">Dominican Republic</option>
                        <option value="EC">Ecuador</option>
                        <option value="EG">Egypt</option>
                        <option value="SV">El Salvador</option>
                        <option value="GQ">Equatorial Guinea</option>
                        <option value="ER">Eritrea</option>
                        <option value="EE">Estonia</option>
                        <option value="ET">Ethiopia</option>
                        <option value="FK">Falkland Islands (Malvinas)</option>
                        <option value="FO">Faroe Islands</option>
                        <option value="FJ">Fiji</option>
                        <option value="FI">Finland</option>
                        <option value="FR">France</option>
                        <option value="GF">French Guiana</option>
                        <option value="PF">French Polynesia</option>
                        <option value="TF">French Southern Territories</option>
                        <option value="GA">Gabon</option>
                        <option value="GM">Gambia</option>
                        <option value="GE">Georgia</option>
                        <option value="DE">Germany</option>
                        <option value="GH">Ghana</option>
                        <option value="GI">Gibraltar</option>
                        <option value="GR">Greece</option>
                        <option value="GL">Greenland</option>
                        <option value="GD">Grenada</option>
                        <option value="GP">Guadeloupe</option>
                        <option value="GU">Guam</option>
                        <option value="GT">Guatemala</option>
                        <option value="GG">Guernsey</option>
                        <option value="GN">Guinea</option>
                        <option value="GW">Guinea-Bissau</option>
                        <option value="GY">Guyana</option>
                        <option value="HM">Heard Island and Mcdonald Islands</option>
                        <option value="VA">Holy See (Vatican City State)</option>
                        <option value="HN">Honduras</option>
                        <option value="HK">Hong Kong</option>
                        <option value="HU">Hungary</option>
                        <option value="IS">Iceland</option>
                        <option value="IN">India</option>
                        <option value="ID">Indonesia</option>
                        <option value="IQ">Iraq</option>
                        <option value="IE">Ireland</option>
                        <option value="IM">Isle of Man</option>
                        <option value="IL">Israel</option>
                        <option value="IT">Italy</option>
                        <option value="JM">Jamaica</option>
                        <option value="JP">Japan</option>
                        <option value="JE">Jersey</option>
                        <option value="JO">Jordan</option>
                        <option value="KZ">Kazakhstan</option>
                        <option value="KE">Kenya</option>
                        <option value="KI">Kiribati</option>
                        <option value="KP">Korea, Democratic People's Republic of</option>
                        <option value="KR">Korea, Republic of</option>
                        <option value="XK">Kosovo</option>
                        <option value="KW">Kuwait</option>
                        <option value="KG">Kyrgyzstan</option>
                        <option value="LA">Lao People's Democratic Republic</option>
                        <option value="LV">Latvia</option>
                        <option value="LB">Lebanon</option>
                        <option value="LS">Lesotho</option>
                        <option value="LR">Liberia</option>
                        <option value="LI">Liechtenstein</option>
                        <option value="LT">Lithuania</option>
                        <option value="LU">Luxembourg</option>
                        <option value="MO">Macao</option>
                        <option value="MK">Macedonia, the Former Yugoslav Republic of</option>
                        <option value="MG">Madagascar</option>
                        <option value="MW">Malawi</option>
                        <option value="MY">Malaysia</option>
                        <option value="MV">Maldives</option>
                        <option value="MT">Malta</option>
                        <option value="MH">Marshall Islands</option>
                        <option value="MQ">Martinique</option>
                        <option value="MR">Mauritania</option>
                        <option value="MU">Mauritius</option>
                        <option value="YT">Mayotte</option>
                        <option value="MX">Mexico</option>
                        <option value="FM">Micronesia, Federated States of</option>
                        <option value="MD">Moldova, Republic of</option>
                        <option value="MC">Monaco</option>
                        <option value="MN">Mongolia</option>
                        <option value="ME">Montenegro</option>
                        <option value="MS">Montserrat</option>
                        <option value="MA">Morocco</option>
                        <option value="MZ">Mozambique</option>
                        <option value="NA">Namibia</option>
                        <option value="NR">Nauru</option>
                        <option value="NP">Nepal</option>
                        <option value="NL">Netherlands</option>
                        <option value="AN">Netherlands Antilles</option>
                        <option value="NC">New Caledonia</option>
                        <option value="NZ">New Zealand</option>
                        <option value="NE">Niger</option>
                        <option value="NG">Nigeria</option>
                        <option value="NU">Niue</option>
                        <option value="NF">Norfolk Island</option>
                        <option value="MP">Northern Mariana Islands</option>
                        <option value="NO">Norway</option>
                        <option value="OM">Oman</option>
                        <option value="PK">Pakistan</option>
                        <option value="PW">Palau</option>
                        <option value="PS">Palestinian Territory, Occupied</option>
                        <option value="PA">Panama</option>
                        <option value="PG">Papua New Guinea</option>
                        <option value="PY">Paraguay</option>
                        <option value="PE">Peru</option>
                        <option value="PH">Philippines</option>
                        <option value="PN">Pitcairn</option>
                        <option value="PL">Poland</option>
                        <option value="PT">Portugal</option>
                        <option value="PR">Puerto Rico</option>
                        <option value="QA">Qatar</option>
                        <option value="RE">Reunion</option>
                        <option value="RO">Romania</option>
                        <option value="RU">Russian Federation</option>
                        <option value="RW">Rwanda</option>
                        <option value="BL">Saint Barthelemy</option>
                        <option value="SH">Saint Helena</option>
                        <option value="KN">Saint Kitts and Nevis</option>
                        <option value="LC">Saint Lucia</option>
                        <option value="MF">Saint Martin</option>
                        <option value="PM">Saint Pierre and Miquelon</option>
                        <option value="VC">Saint Vincent and the Grenadines</option>
                        <option value="WS">Samoa</option>
                        <option value="SM">San Marino</option>
                        <option value="ST">Sao Tome and Principe</option>
                        <option value="SA">Saudi Arabia</option>
                        <option value="SN">Senegal</option>
                        <option value="RS">Serbia</option>
                        <option value="CS">Serbia and Montenegro</option>
                        <option value="SC">Seychelles</option>
                        <option value="SL">Sierra Leone</option>
                        <option value="SG">Singapore</option>
                        <option value="SX">Sint Maarten</option>
                        <option value="SK">Slovakia</option>
                        <option value="SI">Slovenia</option>
                        <option value="SB">Solomon Islands</option>
                        <option value="ZA">South Africa</option>
                        <option value="GS">South Georgia and the South Sandwich Islands</option>
                        <option value="ES">Spain</option>
                        <option value="LK">Sri Lanka</option>
                        <option value="SR">Suriname</option>
                        <option value="SJ">Svalbard and Jan Mayen</option>
                        <option value="SZ">Swaziland</option>
                        <option value="SE">Sweden</option>
                        <option value="CH">Switzerland</option>
                        <option value="TW">Taiwan, Province of China</option>
                        <option value="TJ">Tajikistan</option>
                        <option value="TZ">Tanzania, United Republic of</option>
                        <option value="TH">Thailand</option>
                        <option value="TL">Timor-Leste</option>
                        <option value="TG">Togo</option>
                        <option value="TK">Tokelau</option>
                        <option value="TO">Tonga</option>
                        <option value="TT">Trinidad and Tobago</option>
                        <option value="TN">Tunisia</option>
                        <option value="TR">Turkey</option>
                        <option value="TM">Turkmenistan</option>
                        <option value="TC">Turks and Caicos Islands</option>
                        <option value="TV">Tuvalu</option>
                        <option value="UG">Uganda</option>
                        <option value="UA">Ukraine</option>
                        <option value="AE">United Arab Emirates</option>
                        <option value="GB">United Kingdom</option>
                        <option value="US">United States</option>
                        <option value="UM">United States Minor Outlying Islands</option>
                        <option value="UY">Uruguay</option>
                        <option value="UZ">Uzbekistan</option>
                        <option value="VU">Vanuatu</option>
                        <option value="VN">Viet Nam</option>
                        <option value="VG">Virgin Islands, British</option>
                        <option value="VI">Virgin Islands, U.s.</option>
                        <option value="WF">Wallis and Futuna</option>
                        <option value="EH">Western Sahara</option>
                        <option value="ZM">Zambia</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-fit text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-md px-5 py-2.5 text-center mr-3 md:mr-0 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Update</button>
                </div>
            </form>
        </div>   
    </div>
    @endif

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
                        @if ($transactions->isEmpty())
                            <tr class="bg-gray-50 dark:bg-gray-900">
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500 text-white">
                                    No order history found
                                </td>
                            </tr>
                        @else
                        @foreach ($transactions as $transaction)
                            <tr class="dark:bg-gray-900 border-b dark:border-gray-700">
                                <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                                    @if($transaction->last4)
                                    **** {{ $transaction->last4 }}
                                    @else
                                    Pending
                                    @endif
                                </th>
                                <td class="px-6 py-4 text-white">
                                    {{ \Carbon\Carbon::parse($transaction->created_at)->format('Y-m-d') }}
                                </td>
                                <td class="px-6 py-4 text-white">
                                    ${{ $transaction->amount }}
                                </td>
                                <td class="px-6 py-4">                                  
                                @if ($transaction->is_refunded)
                                <div class="text-xs text-gray-700 bg-gray-100 text-base rounded-full w-max py-1 px-4">
                                    Refund
                                </div>
                                @else
                                <div class="text-xs text-green-700 bg-green-100 text-base rounded-full w-max py-1 px-4">
                                    Paid
                                </div>
                                @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($transaction->transaction_id === NULL)
                                    <a href="#" class="text-white">Pending</a>
                                    @else
                                    <a href="{{ route('generateInvoice', ['transaction_id' => $transaction->transaction_id]) }}" class="hover:underline text-blue-600 hover:text-blue-500">Invoice</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>   
    </div> --}}
</div>
@include('partials.footer')
@endsection

@section('js-files')
<script src="https://cdn.paddle.com/paddle/v2/paddle.js"></script>
<script>
Paddle.Environment.set("{{ env('PADDLE_MODE') }}");
Paddle.Setup({
    token: '{{ env('PADDLE_CLIENT_TOKEN') }}',
});
</script>
{{-- Set country value --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var countrySelect = document.getElementById("business-country");
        var businessCountry = "{{ $businessInformation->country }}";

        // Loop through the options and set the selected attribute if it matches the businessCountry
        for (var i = 0; i < countrySelect.options.length; i++) {
            if (countrySelect.options[i].value === businessCountry) {
                countrySelect.options[i].setAttribute("selected", "selected");
                break; // Exit the loop once a match is found
            }
        }

        // Add or remove classes based on the value of businessCountry
        if (businessCountry !== null) {
            countrySelect.classList.add("text-white");
            countrySelect.classList.remove("text-gray-400");
        }
    });
</script>
{{-- Updating payment method --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('updatePaymentButton').addEventListener('click', function() {
            const subscriptionId = this.getAttribute('data-subscription-id');
            fetch(`/update/payment/${subscriptionId}`)
                .then(response => response.json())
                .then(data => {
                    const transactionId = data.transactionId;

                    // Call the openCheckout function with the transaction ID
                    openCheckout(transactionId);
                })
                .catch(error => {
                    console.error('Error fetching transaction ID:', error);
                });
        });

        // Define the openCheckout function (as previously shown)
        function openCheckout(transactionId) {
            Paddle.Checkout.open({
                settings: {
                    theme: "light",
                },
                transactionId: transactionId
            });
        }
    });
</script>

<script>
const autoRenewalToggle = document.getElementById('autoRenewalToggle');
const subscriptionId = '{{ $latestSubscription->subscription_id }}';
const toggleLabel = document.getElementById('autoRenewalLabel');

autoRenewalToggle.addEventListener('change', function () {
    // Disable the toggle immediately
    autoRenewalToggle.disabled = true;

    // Set the label based on the checkbox state
    toggleLabel.textContent = this.checked ? 'On' : 'Off';

    if (this.checked) {
        // Toggle is being turned on
        reinstateSubscription();
    } else {
        // Toggle is being turned off
        cancelSubscription();
    }
});

function cancelSubscription() {
    fetch(`/cancel/${subscriptionId}`)
        .then(response => {
            if (response.ok) {
                // Subscription canceled successfully, keep toggle off
                autoRenewalToggle.checked = false;
                toggleLabel.textContent = 'Off';
            } else {
                // Error occurred, revert toggle to on
                autoRenewalToggle.checked = true;
                toggleLabel.textContent = 'On';
            }
        })
        .catch(error => {
            // Handle error here
            autoRenewalToggle.checked = true;
            toggleLabel.textContent = 'On';
        })
        .finally(() => {
            // Re-enable the toggle after 5 seconds
            setTimeout(() => {
                autoRenewalToggle.disabled = false;
            }, 5000);
        });
}

function reinstateSubscription() {
    fetch(`/reinstate/${subscriptionId}`)
        .then(response => {
            if (response.ok) {
                // Subscription reinstated successfully, keep toggle on
                autoRenewalToggle.checked = true;
                toggleLabel.textContent = 'On';
            } else {
                // Error occurred, revert toggle to off
                autoRenewalToggle.checked = false;
                toggleLabel.textContent = 'Off';
            }
        })
        .catch(error => {
            // Handle error here
            autoRenewalToggle.checked = false;
            toggleLabel.textContent = 'Off';
        })
        .finally(() => {
            // Re-enable the toggle after 5 seconds
            setTimeout(() => {
                autoRenewalToggle.disabled = false;
            }, 5000);
        });
}

</script>

@endsection