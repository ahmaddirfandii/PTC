/**
 * Handle job application functionality
 */

/**
 * Apply for a job
 * @param {number} jobId - The ID of the job to apply for
 * @param {HTMLElement} button - The apply button element
 */
function applyForJob(jobId, button) {
    const applyText = document.getElementById(`apply-text-${jobId}`);
    const spinner = document.getElementById(`apply-spinner-${jobId}`);
    const applyUrl = button.getAttribute('data-apply-url');
    const statusUrl = button.getAttribute('data-status-url');
    
    // Show loading state
    applyText.textContent = 'Mengirim...';
    spinner.classList.remove('hidden');
    button.disabled = true;
    
    // First, check if already applied
    fetch(statusUrl, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        if (data.applied) {
            // Already applied, update button state
            updateApplyButton(button, data);
            
            // If not yet clicked, track the view
            if (!data.clicked_at) {
                trackJobClick(data.application_id);
            }
            
            // Open the external URL
            if (data.external_url) {
                window.open(data.external_url, '_blank');
            }
        } else {
            // Not applied yet, submit application
            return fetch(applyUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                credentials: 'same-origin'
            });
        }
    })
    .then(response => {
        if (response && response.ok) {
            return response.json();
        }
    })
    .then(data => {
        if (data && data.success) {
            // Update button state
            updateApplyButton(button, data);
            
            // Show success message
            showToast('Lamaran berhasil dikirim', 'success');
            
            // Track the click and open external URL
            if (data.application && data.application.external_url) {
                trackJobClick(data.application.id);
                window.open(data.application.external_url, '_blank');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Terjadi kesalahan saat mengirim lamaran', 'error');
    })
    .finally(() => {
        // Reset button state
        applyText.textContent = 'Lamar Sekarang';
        spinner.classList.add('hidden');
        button.disabled = false;
    });
}

/**
 * Track when a user clicks on the external application link
 * @param {number} applicationId - The ID of the application
 */
function trackJobClick(applicationId) {
    fetch(`/job/track-click/${applicationId}`, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        credentials: 'same-origin'
    }).catch(error => {
        console.error('Error tracking click:', error);
    });
}

/**
 * Update the apply button based on application status
 * @param {HTMLElement} button - The button element to update
 * @param {Object} data - Application data
 */
function updateApplyButton(button, data) {
    const applyText = document.getElementById(`apply-text-${data.lowongan_id || data.id}`);
    
    if (data.status === 'clicked') {
        button.classList.remove('bg-green-600', 'hover:bg-green-700');
        button.classList.add('bg-green-100', 'text-green-800', 'cursor-default');
        applyText.textContent = 'Sudah Dikirim';
        button.disabled = true;
    } else if (data.status === 'applied') {
        button.classList.remove('bg-green-600', 'hover:bg-green-700');
        button.classList.add('bg-yellow-100', 'text-yellow-800');
        applyText.textContent = 'Menunggu';
        button.onclick = function() {
            if (data.external_url) {
                trackJobClick(data.application_id);
                window.open(data.external_url, '_blank');
            }
        };
    }
}

/**
 * Show a toast notification
 * @param {string} message - The message to display
 * @param {string} type - The type of notification (success, error, warning, info)
 */
function showToast(message, type = 'info') {
    // Check if toast container exists, if not create it
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.className = 'fixed bottom-4 right-4 z-50 space-y-2';
        document.body.appendChild(toastContainer);
    }
    
    // Create toast element
    const toast = document.createElement('div');
    const types = {
        success: 'bg-green-100 border-green-500 text-green-700',
        error: 'bg-red-100 border-red-500 text-red-700',
        warning: 'bg-yellow-100 border-yellow-500 text-yellow-700',
        info: 'bg-blue-100 border-blue-500 text-blue-700'
    };
    
    toast.className = `border-l-4 p-4 rounded shadow-lg ${types[type] || types.info} max-w-xs`;
    toast.role = 'alert';
    
    const messageEl = document.createElement('div');
    messageEl.className = 'text-sm';
    messageEl.textContent = message;
    
    toast.appendChild(messageEl);
    toastContainer.appendChild(toast);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        toast.classList.add('opacity-0', 'transition-opacity', 'duration-300');
        setTimeout(() => {
            toast.remove();
            // Remove container if no more toasts
            if (toastContainer.children.length === 0) {
                toastContainer.remove();
            }
        }, 300);
    }, 5000);
}

// Global function to be called from onclick attribute
window.applyForJob = function(jobId, button) {
    const applyUrl = button.getAttribute('data-apply-url');
    const statusUrl = button.getAttribute('data-status-url');
    const applyText = document.getElementById(`apply-text-${jobId}`);
    const spinner = document.getElementById(`apply-spinner-${jobId}`);
    
    // Show loading state
    applyText.textContent = 'Mengirim...';
    if (spinner) spinner.classList.remove('hidden');
    button.disabled = true;
    
    // First, check if already applied
    fetch(applyUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update button state
            if (data.application) {
                updateApplyButton(button, data.application);
                
                // If there's an external URL, open it in a new tab
                if (data.application.external_url) {
                    trackJobClick(data.application.id);
                    window.open(data.application.external_url, '_blank');
                }
            }
            
            // Show success message
            showToast('Lamaran berhasil dikirim', 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Terjadi kesalahan saat mengirim lamaran', 'error');
    })
    .finally(() => {
        // Reset button state
        if (applyText) applyText.textContent = 'Lamar Sekarang';
        if (spinner) spinner.classList.add('hidden');
        button.disabled = false;
    });
};

// Initialize job application buttons on page load
function initializeJobApplications() {
    console.log('Job Application JS initialized');
    
    // Check status of all job applications on the page
    document.querySelectorAll('[data-status-url]').forEach(button => {
        const statusUrl = button.getAttribute('data-status-url');
        if (statusUrl) {
            fetch(statusUrl, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.applied) {
                    updateApplyButton(button, data);
                }
            })
            .catch(error => console.error('Error checking application status:', error));
        }
    });
}

// Initialize when the DOM is fully loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeJobApplications);
} else {
    initializeJobApplications();
}
