/**
 * Marketing Manager Pro - Main Application JavaScript
 */

// ============================================
// Chart.js Global Configuration
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Set Chart.js defaults based on theme
    updateChartDefaults();

    // Watch for dark mode changes
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === 'class') {
                updateChartDefaults();
                // Re-render charts if they exist
                if (typeof initDashboardCharts === 'function') {
                    initDashboardCharts();
                }
            }
        });
    });
    observer.observe(document.documentElement, { attributes: true });
});

function isDarkMode() {
    return document.documentElement.classList.contains('dark');
}

function updateChartDefaults() {
    const dark = isDarkMode();
    Chart.defaults.color = dark ? '#9ca3af' : '#6b7280';
    Chart.defaults.borderColor = dark ? 'rgba(75, 85, 99, 0.3)' : 'rgba(229, 231, 235, 0.8)';
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.pointStyle = 'circle';
    Chart.defaults.plugins.legend.labels.padding = 20;
    Chart.defaults.scale = Chart.defaults.scale || {};
}

function getChartColors() {
    return {
        primary: '#6366f1',
        primaryLight: 'rgba(99, 102, 241, 0.15)',
        success: '#22c55e',
        successLight: 'rgba(34, 197, 94, 0.15)',
        warning: '#f59e0b',
        warningLight: 'rgba(245, 158, 11, 0.15)',
        danger: '#ef4444',
        dangerLight: 'rgba(239, 68, 68, 0.15)',
        info: '#3b82f6',
        infoLight: 'rgba(59, 130, 246, 0.15)',
        purple: '#8b5cf6',
        purpleLight: 'rgba(139, 92, 246, 0.15)',
        grid: isDarkMode() ? 'rgba(75, 85, 99, 0.3)' : 'rgba(229, 231, 235, 0.8)',
    };
}

// ============================================
// Utility Functions
// ============================================

/**
 * Format currency
 */
function formatCurrency(amount, currency = 'USD') {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: currency,
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(amount);
}

/**
 * Format number with commas
 */
function formatNumber(num) {
    return new Intl.NumberFormat('en-US').format(num);
}

/**
 * Debounce function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Show toast notification
 */
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        info: 'bg-blue-500',
        warning: 'bg-amber-500',
    };
    const icons = {
        success: 'check_circle',
        error: 'error',
        info: 'info',
        warning: 'warning',
    };

    toast.className = `fixed bottom-4 right-4 z-50 flex items-center gap-2 px-4 py-3 rounded-xl text-white text-sm font-medium shadow-xl ${colors[type]} transition-all duration-300 translate-y-4 opacity-0`;
    toast.innerHTML = `<span class="material-icons-round text-lg">${icons[type]}</span> ${message}`;
    document.body.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.remove('translate-y-4', 'opacity-0');
    });

    setTimeout(() => {
        toast.classList.add('translate-y-4', 'opacity-0');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

/**
 * Confirm dialog
 */
function confirmAction(message) {
    return confirm(message);
}

/**
 * Delete item with confirmation
 */
function deleteItem(url, itemName) {
    if (confirmAction(`Are you sure you want to delete "${itemName}"? This action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;

        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = 'csrf_token';
        csrfInput.value = document.querySelector('meta[name="csrf-token"]')?.content || '';
        form.appendChild(csrfInput);

        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'delete';
        form.appendChild(actionInput);

        document.body.appendChild(form);
        form.submit();
    }
}

// ============================================
// Search & Filter Functions
// ============================================

/**
 * Filter table rows based on search input
 */
function filterTable(searchInputId, tableBodyId) {
    const input = document.getElementById(searchInputId);
    const tbody = document.getElementById(tableBodyId);
    if (!input || !tbody) return;

    input.addEventListener('input', debounce(function() {
        const query = this.value.toLowerCase().trim();
        const rows = tbody.querySelectorAll('tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    }, 200));
}

/**
 * Filter cards based on search input
 */
function filterCards(searchInputId, containerSelector) {
    const input = document.getElementById(searchInputId);
    const container = document.querySelector(containerSelector);
    if (!input || !container) return;

    input.addEventListener('input', debounce(function() {
        const query = this.value.toLowerCase().trim();
        const cards = container.querySelectorAll('[data-searchable]');

        cards.forEach(card => {
            const text = card.getAttribute('data-searchable').toLowerCase();
            card.style.display = text.includes(query) ? '' : 'none';
        });
    }, 200));
}

// ============================================
// Form Handling
// ============================================

/**
 * Initialize form validation
 */
function initFormValidation(formId) {
    const form = document.getElementById(formId);
    if (!form) return;

    form.addEventListener('submit', function(e) {
        const required = form.querySelectorAll('[required]');
        let valid = true;

        required.forEach(field => {
            if (!field.value.trim()) {
                valid = false;
                field.classList.add('border-red-500');
                field.classList.remove('border-gray-300', 'dark:border-gray-600');
            } else {
                field.classList.remove('border-red-500');
                field.classList.add('border-gray-300', 'dark:border-gray-600');
            }
        });

        if (!valid) {
            e.preventDefault();
            showToast('Please fill in all required fields.', 'error');
        }
    });
}

// ============================================
// Counter Animation
// ============================================

function animateCounter(element, target, duration = 1000) {
    const start = 0;
    const startTime = performance.now();
    const isDecimal = String(target).includes('.');
    const prefix = element.dataset.prefix || '';
    const suffix = element.dataset.suffix || '';

    function update(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3); // ease-out cubic
        const current = start + (target - start) * eased;

        if (isDecimal) {
            element.textContent = prefix + current.toFixed(1) + suffix;
        } else {
            element.textContent = prefix + formatNumber(Math.round(current)) + suffix;
        }

        if (progress < 1) {
            requestAnimationFrame(update);
        }
    }

    requestAnimationFrame(update);
}

/**
 * Initialize all counter animations on page
 */
function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    counters.forEach(counter => {
        const target = parseFloat(counter.dataset.counter);
        animateCounter(counter, target);
    });
}

// Initialize counters when page loads
document.addEventListener('DOMContentLoaded', initCounters);

// ============================================
// Simulate API calls (stubs)
// ============================================

/**
 * Simulate AI Business Discovery API call
 */
async function discoverBusinesses(location, category) {
    showToast('Discovering businesses...', 'info');

    // Simulate API delay
    await new Promise(resolve => setTimeout(resolve, 2000));

    // Return dummy discovered businesses
    return [
        { name: 'Mini Market Express', category: 'Convenience Store', location: location, score: 87 },
        { name: 'Parrillada El Gaucho', category: 'Restaurant', location: location, score: 92 },
        { name: 'Lavadero Clean Plus', category: 'Laundry Service', location: location, score: 74 },
    ];
}

/**
 * Simulate AI Proposal Generation
 */
async function generateProposal(reportId, businessName) {
    showToast('Generating AI proposal...', 'info');

    // Simulate API delay
    await new Promise(resolve => setTimeout(resolve, 2500));

    showToast('Proposal generated successfully!', 'success');
    return {
        success: true,
        proposal: `AI-generated marketing proposal for ${businessName}. Includes social media strategy, local SEO optimization, and targeted advertising recommendations.`,
    };
}

/**
 * Simulate sending a proposal
 */
async function sendProposal(proposalId) {
    showToast('Sending proposal...', 'info');

    // Simulate API delay
    await new Promise(resolve => setTimeout(resolve, 1500));

    showToast('Proposal sent successfully!', 'success');
    return { success: true };
}
