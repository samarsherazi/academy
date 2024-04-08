    const flagIcons = document.querySelectorAll('.flag-icon');
    const reportOverlay = document.getElementById('report-overlay');
    const reportFormContainer = document.getElementById('report-form-container');
    const reportForm = document.getElementById('report-form');
    const closePopupBtn = document.getElementById('closePopup');
    const snippetIdInput = document.getElementById('report-snippetId');
    // Success message popup elements
    const successMessage = document.getElementById('report-success-message');
    const closeSuccessMessageBtn = document.getElementById('report-closeSuccessMessage');
    // Error message popup elements
    const errorMessage = document.getElementById('report-error-message');
    const closeErrorMessageBtn = document.getElementById('report-closeErrorMessage');

    // Function to reset form elements
    function resetFormElements() {
        reportOverlay.classList.add('hidden');
        reportFormContainer.classList.add('hidden');

        // Reset radio btns & textarea & snippetId
        const textarea = document.getElementById('reportComments');
        const checkedRadioButton = document.querySelector('input[name="reason"]:checked');

        // Text area reset
        textarea.value = '';

        // Radio reset
        if (checkedRadioButton) {
            checkedRadioButton.checked = false;
        }

        // Snippet Id Reset
        snippetIdInput.value = '';
    }

    function submitForm() {
        const actionUrl = reportForm.getAttribute('data-action'); // Get the action URL from the form
        const csrfToken = document.querySelector('input[name=_token]').value; // Get the CSRF token
    
        // Prepare the form data
        const formData = new FormData();
        formData.append('snippetId', reportForm.snippetId.value);
        formData.append('reason', reportForm.reason.value);
        formData.append('reportComments', reportForm.reportComments.value);
    
        // Send the POST request
        fetch(actionUrl, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            }
        })
        .then(response => {
            if (!response.ok) {
                throw response;
            }
            return response.json();
        })
        .then(data => {
            // Handle success
            console.log('Success:', data);
            reportFormContainer.classList.add('hidden');
            reportOverlay.classList.add('hidden');
            successMessage.classList.remove('hidden');
            resetFormElements(); // Reset form elements after submission
        })
        .catch(error => {
            reportFormContainer.classList.add('hidden');
            reportOverlay.classList.add('hidden');
            errorMessage.classList.remove('hidden');
            resetFormElements(); // Reset form elements after submission
        });
    }

    // Add an event listener on every flag icon
    flagIcons.forEach(icon => {
        icon.addEventListener('click', function () { // When clicked, update the snippetId
            const snippetId = this.getAttribute('data-snippet-id');
            snippetIdInput.value = snippetId;

            // Show the overlay and report form
            reportOverlay.classList.remove('hidden');
            reportFormContainer.classList.remove('hidden');
        });
    });

    // Reset form elements on close button click
    closePopupBtn.addEventListener('click', resetFormElements);

    // Event listener for submitting the form successfully
    reportForm.addEventListener('submit', function (e) {
        e.preventDefault(); // Prevent the default form submission
        submitForm();
    });

    // Event listener for closing the success message popup
    closeSuccessMessageBtn.addEventListener('click', function () {
        successMessage.classList.add('hidden');
    });

    closeErrorMessageBtn.addEventListener('click', function () {
        errorMessage.classList.add('hidden');
    });