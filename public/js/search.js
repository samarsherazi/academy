document.addEventListener('DOMContentLoaded', function() {
    ///// Expand snippet /////
    const icons = document.querySelectorAll('.expand-snippet-icon');
    const titles = document.querySelectorAll('.expand-snippet-title');
    const extendedViews = document.querySelectorAll('.extended-view');

    // Add click event listeners to each icon and title
    for (let i = 0; i < icons.length; i++) {
    icons[i].addEventListener('click', function () {
        const extendedView = extendedViews[i];

        // Toggle between max height classes
        if (extendedView.classList.contains('hidden')) {
            extendedView.classList.remove('hidden');

        } else {
        extendedView.classList.add('hidden');
        }

        // Toggle rotation for the icon
        icons[i].classList.toggle('rotate-90');
    });

    titles[i].addEventListener('click', function () {
        const extendedView = extendedViews[i];

        // Toggle between max height classes
        if (extendedView.classList.contains('hidden')) {
            extendedView.classList.remove('hidden');

        } else {
        extendedView.classList.add('hidden');
        }

        // Toggle rotation for the icon
        icons[i].classList.toggle('rotate-90');
    });
    }
    ///// Expand snippet /////


    ///// Tooltip /////
    const toolTipContainers = document.querySelectorAll('.toolTipContainer');
    const toolTipDivs = document.querySelectorAll('.toolTipDiv');

    // Function to show the toolTipDiv
    function showToolTip(toolTipDiv) {
        toolTipDiv.classList.remove('hidden');
    }

    // Function to hide the toolTipDiv
    function hideToolTip(toolTipDiv) {
        toolTipDiv.classList.add('hidden');
    }

    // Set up mouseenter and mouseleave event listeners for each toolTipContainer
    toolTipContainers.forEach((container, i) => {
        container.addEventListener('mouseenter', function() {
            // Get the corresponding toolTipDiv for this container
            const currentToolTipDiv = toolTipDivs[i];
            showToolTip(currentToolTipDiv);
        });

        container.addEventListener('mouseleave', function() {
            // Get the corresponding toolTipDiv for this container
            const currentToolTipDiv = toolTipDivs[i];
            hideToolTip(currentToolTipDiv);
        });
    });
    ///// Tooltip /////

    ///// Copy button /////
    const copyButtons = document.querySelectorAll('.copyBtn');
    const codeSnippets = document.querySelectorAll('.codeSnippet');
    
    copyButtons.forEach((button, index) => {
        button.addEventListener('click', function() {
            // Get the corresponding codeSnippet
            const code = codeSnippets[index].textContent;
    
            // Copy the code to the clipboard
            navigator.clipboard.writeText(code).then(() => {
                // Find the span element that contains the "Copy Code" text
                const copyTextSpan = button.querySelector('.copyBtnText');
    
                // Change the button text to "Copied!"
                if (copyTextSpan) {
                    const originalText = copyTextSpan.textContent;
                    copyTextSpan.textContent = 'Copied!';
    
                    // Revert back to "Copy Code" after 5 seconds
                    setTimeout(() => {
                        copyTextSpan.textContent = originalText;
                    }, 5000);
                }
    
            }).catch(err => {
                console.log("Error!");
            });
        });
    });
    ///// Copy button /////

    //// Star Button /////

    function showStarErrorModal() {
        document.getElementById('max-stars-reached').classList.remove('hidden');
    }

    function showRateLimitModal() {
        document.getElementById('rate-limit-reached').classList.remove('hidden');
    }
    
    document.querySelectorAll('.starBtn').forEach(button => {
        button.addEventListener('click', function() {
            // Disable the button
            this.disabled = true;
    
            const encryptedSnippetId = this.getAttribute('data-snippet-id');
            fetch(`/snippets/${encryptedSnippetId}/star`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    // If response status is 403, throw an error with the status code
                    if (response.status === 403) {
                        showStarErrorModal();
                        throw new Error('HTTP Error 403');
                    }
                    // Handle 429
                    if (response.status === 429) {
                        showRateLimitModal();
                        throw new Error('HTTP Error 429: Too Many Requests');
                    }
                    throw new Error('An error occurred.');
                }
                return response.json();
            })
            .then(data => {
                const starSvg = this.querySelector('.starColor');
    
                // Toggle the star color based on whether the user has starred the snippet
                if (data.userHasStarred) {
                    starSvg.setAttribute('fill', 'gold');
                } else {
                    starSvg.setAttribute('fill', 'currentColor');
                }
    
                // Update the star count
                const starCountSpan = this.querySelector('.starBtnStars');
                if(starCountSpan) {
                    starCountSpan.innerText = data.newStarCount;
                }
            })
            .catch(error => {
                console.error('Error:', error);
            })
            .finally(() => {
                // Re-enable the button
                this.disabled = false;
            });
        });
    });
    //// Star Button /////
});
