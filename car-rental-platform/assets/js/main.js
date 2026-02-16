// Main JavaScript file for CarGo Rental System

document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const navLinks = document.querySelector('.nav-links');
    
    if(mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });
    }
    
    // Price range slider
    const minPrice = document.querySelector('input[name="min_price"]');
    const maxPrice = document.querySelector('input[name="max_price"]');
    
    if(minPrice && maxPrice) {
        minPrice.addEventListener('change', validatePriceRange);
        maxPrice.addEventListener('change', validatePriceRange);
    }
    
    function validatePriceRange() {
        if(minPrice.value && maxPrice.value) {
            if(parseFloat(minPrice.value) > parseFloat(maxPrice.value)) {
                alert('Minimum price cannot be greater than maximum price');
                maxPrice.value = '';
            }
        }
    }
    
    // Booking date validation
    const startDate = document.querySelector('input[name="start_date"]');
    const endDate = document.querySelector('input[name="end_date"]');
    
    if(startDate && endDate) {
        startDate.addEventListener('change', function() {
            endDate.min = startDate.value;
            if(endDate.value && new Date(endDate.value) < new Date(startDate.value)) {
                endDate.value = '';
            }
        });
    }
    
    // Form validation
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', validateForm);
    });
    
    function validateForm(e) {
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if(!field.value.trim()) {
                field.classList.add('error');
                isValid = false;
            } else {
                field.classList.remove('error');
            }
        });
        
        if(!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields');
        }
    }
    
    // Booking type toggle
    const bookingType = document.querySelector('select[name="booking_type"]');
    const bulkDaysField = document.querySelector('.bulk-days-field');
    
    if(bookingType && bulkDaysField) {
        bookingType.addEventListener('change', function() {
            if(this.value === 'bulk') {
                bulkDaysField.style.display = 'block';
            } else {
                bulkDaysField.style.display = 'none';
            }
        });
    }
    
    // Add to favorites (pin) animation
    const pinButtons = document.querySelectorAll('.btn-pin');
    pinButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if(!this.classList.contains('pinned')) {
                this.classList.add('pinned');
                // Optional: Add animation
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 200);
            }
        });
    });
    
    // Search form auto-submit on filter change
    const filterInputs = document.querySelectorAll('.filters-sidebar input, .filters-sidebar select');
    const filterForm = document.querySelector('.filters-sidebar form');
    
    if(filterForm) {
        filterInputs.forEach(input => {
            input.addEventListener('change', function() {
                // Optional: Auto-submit after short delay
                // setTimeout(() => filterForm.submit(), 500);
            });
        });
    }
    
    // Loading state for buttons
    const submitButtons = document.querySelectorAll('button[type="submit"]');
    submitButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            if(this.form && this.form.checkValidity()) {
                this.classList.add('loading');
                this.disabled = true;
                setTimeout(() => {
                    this.classList.remove('loading');
                    this.disabled = false;
                }, 2000);
            }
        });
    });
    
    // Tooltips for status badges
    const statusBadges = document.querySelectorAll('.status-badge');
    statusBadges.forEach(badge => {
        badge.setAttribute('title', `Current status: ${badge.textContent}`);
    });
    
    // Smooth scroll to top
    const scrollTopBtn = document.createElement('button');
    scrollTopBtn.innerHTML = '↑';
    scrollTopBtn.className = 'scroll-top-btn';
    scrollTopBtn.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #3498db;
        color: white;
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        font-size: 20px;
        cursor: pointer;
        display: none;
        z-index: 1000;
    `;
    
    document.body.appendChild(scrollTopBtn);
    
    window.addEventListener('scroll', function() {
        if(window.pageYOffset > 300) {
            scrollTopBtn.style.display = 'block';
        } else {
            scrollTopBtn.style.display = 'none';
        }
    });
    
    scrollTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Initialize any tooltips
    if(typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
});

// AJAX function for dynamic content loading
function loadContent(url, targetElement) {
    fetch(url)
        .then(response => response.text())
        .then(data => {
            document.querySelector(targetElement).innerHTML = data;
        })
        .catch(error => console.error('Error:', error));
}

// Function to calculate rental days
function calculateDays(startDate, endDate) {
    const start = new Date(startDate);
    const end = new Date(endDate);
    const diffTime = Math.abs(end - start);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays + 1; // Including both start and end dates
}

// Format currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

// Show notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'success' ? '#27ae60' : '#e74c3c'};
        color: white;
        border-radius: 5px;
        z-index: 9999;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Add animation keyframes
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .loading {
        position: relative;
        color: transparent !important;
    }
    
    .loading::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        top: 50%;
        left: 50%;
        margin-left: -8px;
        margin-top: -8px;
        border: 2px solid white;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 0.8s linear infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    .error {
        border-color: #e74c3c !important;
    }
    
    .error:focus {
        box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1) !important;
    }
`;

document.head.appendChild(style);