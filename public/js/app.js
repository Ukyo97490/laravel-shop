// CSRF Token setup
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

// Add CSRF token to all fetch requests
window.fetch = new Proxy(window.fetch, {
    apply(fetch, that, args) {
        const [resource, config = {}] = args;
        
        if (config.method && config.method !== 'GET') {
            config.headers = {
                ...config.headers,
                'X-CSRF-TOKEN': csrfToken || ''
            };
        }
        
        return fetch.apply(that, [resource, config]);
    }
});

// Alert auto-hide
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 5000);
    });
});

// Confirm delete
document.querySelectorAll('form[onsubmit*="confirm"]').forEach(form => {
    form.addEventListener('submit', function(e) {
        if (!confirm('Êtes-vous sûr de vouloir effectuer cette action ?')) {
            e.preventDefault();
        }
    });
});
