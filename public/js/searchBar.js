const searchInput = document.getElementById('searchInputField');
const searchSuggestionsContainer = document.getElementById('searchSuggestionsContainer');
const loadingIcon = document.getElementById('loading-icon');
const searchIcon = document.getElementById('search-icon');

// Document wide event listener
document.addEventListener('click', function(event) {
    const withinInput = searchInput.contains(event.target);
    const withinSuggestions = searchSuggestionsContainer.contains(event.target);

    if (!withinInput && !withinSuggestions) {
        searchSuggestionsContainer.classList.add('hidden');
    }
});

searchInput.addEventListener('input', debounce(function(e) {
    const query = searchInput.value.trim();

    if (query.length === 0) {
        searchSuggestionsContainer.classList.add('hidden');
        searchSuggestionsContainer.innerHTML = '';
        loadingIcon.classList.add('hidden'); // Hide loading icon
        searchIcon.classList.add('hidden'); // Also hide search icon
        return;
    }

    fetch(`/search/suggestions?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(suggestions => {
            if (suggestions.length > 0) {
                displaySuggestions(suggestions);
            } else {
                searchSuggestionsContainer.classList.add('hidden');
                searchSuggestionsContainer.innerHTML = '';
            }
        })
        .catch(error => {
            console.error('Error fetching suggestions:', error);
            searchSuggestionsContainer.classList.add('hidden');
        });

    loadingIcon.classList.add('hidden'); // Hide loading icon
    searchIcon.classList.remove('hidden'); // Show search icon
}, 300)); // Adjust the delay as needed

searchInput.addEventListener('input', () => {
    const query = searchInput.value.trim();

    if (query.length > 0) {
        loadingIcon.classList.remove('hidden'); // Show loading icon
        searchIcon.classList.add('hidden'); // Hide search icon
    } else {
        loadingIcon.classList.add('hidden'); // Hide loading icon
        searchIcon.classList.add('hidden'); // Also hide search icon
    }
});
function debounce(func, delay) {
    let debounceTimer;
    return function() {
        const context = this;
        const args = arguments;
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => func.apply(context, args), delay);
    }
}

searchInput.addEventListener('focus', function() {
    const suggestions = searchSuggestionsContainer.children;
    const numberOfSuggestions = suggestions.length;

    if (searchInput.value.trim().length > 0 && numberOfSuggestions > 0) {
        searchSuggestionsContainer.classList.remove('hidden');
    }
});

searchInput.addEventListener('keydown', (e) => {
    const suggestions = searchSuggestionsContainer.children;
    const numberOfSuggestions = suggestions.length;

    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        if (numberOfSuggestions === 0) return;

        if (e.key === 'ArrowDown') {
            // Move down in the suggestion list
            activeSuggestionIndex = (activeSuggestionIndex + 1) % numberOfSuggestions;
        } else {
            // Move up in the suggestion list
            if (activeSuggestionIndex === -1) {
                activeSuggestionIndex = numberOfSuggestions - 1; // Start from the last item
            } else {
                activeSuggestionIndex = (activeSuggestionIndex - 1 + numberOfSuggestions) % numberOfSuggestions;
            }
        }

        // Update the UI
        setActiveSuggestion(activeSuggestionIndex);

        // Update the search input text
        searchInput.value = suggestions[activeSuggestionIndex].textContent.trim();
        e.preventDefault(); // Prevent the default action to keep the focus on the input
    }
});


let activeSuggestionIndex = -1;

function displaySuggestions(suggestions) {
    const codeSearchCheckbox = document.getElementById('codeSearchCheckbox');
    
    if (codeSearchCheckbox && codeSearchCheckbox.checked) {
        // If the checkbox is checked, do not display suggestions
        searchSuggestionsContainer.innerHTML = ''; // Clear previous results
        searchSuggestionsContainer.classList.add('hidden');
        return;
    }

    searchSuggestionsContainer.innerHTML = ''; // Clear previous results
    activeSuggestionIndex = -1; // Reset the active suggestion index

    suggestions.forEach((suggestion, index) => {
        const div = document.createElement('div');
        div.className = 'result-item flex flex-row items-center min-h-[30px] cursor-pointer';
        div.innerHTML = `<i class="fa fa-search text-gray-400 ml-3 mr-4"></i><div>${suggestion}</div>`;

        // Set up mouseenter event listener for each suggestion
        div.addEventListener('mouseenter', () => {
            setActiveSuggestion(index);
        });

        // Set up click event listener for each suggestion
        div.addEventListener('click', () => {
            searchInput.value = suggestion; // Update the input field
            document.getElementById('searchForm').submit(); // Submit the form
        });

        searchSuggestionsContainer.appendChild(div);
    });

    searchSuggestionsContainer.classList.remove('hidden');
}

function setActiveSuggestion(index) {
    // Remove bg-gray-700 from all suggestions
    document.querySelectorAll('.result-item').forEach(item => {
        item.classList.remove('bg-gray-700');
    });

    // Add bg-gray-700 to the active suggestion
    const activeItem = searchSuggestionsContainer.children[index];
    if (activeItem) {
        activeItem.classList.add('bg-gray-700');
    }

    // Update the active suggestion index
    activeSuggestionIndex = index;
}

////// Scrolling in the search option //////
const scrollContainer = document.querySelector('.hide-scrollbar');
const leftButton = document.getElementById('arrow-scroll-bar-left');
const rightButton = document.getElementById('arrow-scroll-bar-right');

function toggleButtonVisibility() {
    const maxScrollLeft = scrollContainer.scrollWidth - scrollContainer.clientWidth;

    // Hide or show the left button
    if (scrollContainer.scrollLeft === 0) {
    leftButton.classList.add('hidden');
    } else {
    leftButton.classList.remove('hidden');
    }

    // Hide or show the right button
    if (scrollContainer.scrollLeft >= maxScrollLeft - 1) {
    rightButton.classList.add('hidden');
    } else {
    rightButton.classList.remove('hidden');
    }
}

// Scroll the container to the right
rightButton.addEventListener('click', function() {
    scrollContainer.scrollBy({ left: 300, behavior: 'smooth' });
    // Check and adjust button visibility after scrolling
    setTimeout(toggleButtonVisibility, 200);
});

// Scroll the container to the left
leftButton.addEventListener('click', function() {
    scrollContainer.scrollBy({ left: -300, behavior: 'smooth' });
    // Check and adjust button visibility after scrolling
    setTimeout(toggleButtonVisibility, 200);
});

// Initial check and adjust button visibility
toggleButtonVisibility();

// Add the scroll event listener to the container
scrollContainer.addEventListener('scroll', toggleButtonVisibility);

// Focus on search bar only in the main page
const currentPath = window.location.pathname;
if (currentPath === '/') {
  searchInput.focus();
}