function refreshCSRFToken() {
    fetch('/refresh-csrf-token', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        document.querySelector('input[name="_token"]').value = data.token;
    })
    .catch(error => {
        console.error('CSRF token refresh failed:', error);
    });
}

// Refresh the CSRF token initially
refreshCSRFToken();

// Set up a periodic refresh of the CSRF token
const csrfRefreshInterval = 900000; // 15 minutes
setInterval(refreshCSRFToken, csrfRefreshInterval);