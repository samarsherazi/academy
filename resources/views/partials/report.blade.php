{{-- Report button overlay & form --}}
<div id="report-overlay" class="fixed inset-0 bg-gray-900 opacity-50 z-50 hidden"></div>
<div id="report-success-message" class="fixed inset-0 flex items-center justify-center z-50 hidden bg-gray-800 bg-opacity-90">
    <div class="bg-gray-900 rounded-lg p-6">
        <p class="text-white text-center">Your report has been submitted successfully!</p>
        <button id="report-closeSuccessMessage" class="text-white bg-blue-700 hover:bg-blue-600 font-medium mt-4 rounded-lg text-sm px-5 py-2.5 text-center dark:focus:ring-blue-800">Close</button>
    </div>
</div>
<div id="report-error-message" class="fixed inset-0 flex items-center justify-center z-50 hidden bg-gray-800 bg-opacity-90">
    <div class="bg-gray-900 rounded-lg p-6">
        <p class="text-white text-center">There was an issue submitting your report. Please try again later.</p>
        <button id="report-closeErrorMessage" class="text-white bg-blue-700 hover:bg-blue-600 font-medium mt-4 rounded-lg text-sm px-5 py-2.5 text-center dark:focus:ring-blue-800">Close</button>
    </div>
</div>
<div id="report-form-container" class="fixed inset-0 flex items-center justify-center z-50 hidden bg-gray-800 bg-opacity-90">
    <div class="bg-gray-900 rounded-lg p-6 w-96">
        <h2 class="text-white text-center text-2xl mb-4">Report a Bug</h2>
        <form method="POST" action="{{ route('reportSnippet') }}" id="report-form" data-action="{{ route('reportSnippet') }}">
            <input type="hidden" name="snippetId" value="" id="report-snippetId">
            <div class="mb-4">
                <label class="block text-white text-sm mb-2">
                    Select a reason: <span class="text-red-500">*</span>
                </label>
                <div class="flex flex-col space-y-2">
                    <label class="flex items-center text-white">
                        <input type="radio" name="reason" value="reason1" class="mr-2" required>
                        The description contains inaccuracies or errors.
                    </label>
                    <label class="flex items-center text-white">
                        <input type="radio" name="reason" value="reason2" class="mr-2">
                        One or more referenced modules are inaccurate.
                    </label>
                    <label class="flex items-center text-white">
                        <input type="radio" name="reason" value="reason3" class="mr-2">
                        The usage instructions are inaccurate or contain errors.
                    </label>
                    <label class="flex items-center text-white">
                        <input type="radio" name="reason" value="reason4" class="mr-2">
                        One or more associated external files contain inaccuracies.
                    </label>
                    <label class="flex items-center text-white">
                        <input type="radio" name="reason" value="reason5" class="mr-2">
                        There is an error in the provided code.
                    </label>
                    <label class="flex items-center text-white">
                        <input type="radio" name="reason" value="reason6" class="mr-2">
                        Other (please be specific)
                    </label>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-white text-sm mb-2">
                    Additional Information: <span class="text-red-500">*</span>
                </label>
                <textarea name="reportComments" id="reportComments" rows="4" maxlength="1000" class="w-full bg-gray-700 text-white rounded-md px-3 py-2" style="resize: none;" required></textarea>
            </div>
            <div class="flex justify-between">
                <button type="submit" class="text-white bg-blue-700 hover:bg-blue-600 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:focus:ring-blue-800">Submit</button>
                <button id="closePopup" type="button" class="text-white bg-gray-700 hover:bg-gray-600 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:focus:ring-gray-800">Close</button>
            </div>
        </form>
    </div>
</div>
{{-- Report button overlay & form end --}}