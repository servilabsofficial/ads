/**
 * AdManager Pro - Main JavaScript
 */

// Chart.js Global Configuration
if (typeof Chart !== 'undefined') {
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.font.size = 12;
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.padding = 16;
    Chart.defaults.elements.line.tension = 0.4;
    Chart.defaults.elements.bar.borderRadius = 6;
    Chart.defaults.responsive = true;
    Chart.defaults.maintainAspectRatio = false;

    // Update chart colors based on theme
    const updateChartTheme = () => {
        const isDark = document.documentElement.classList.contains('dark');
        Chart.defaults.color = isDark ? '#94a3b8' : '#64748b';
        Chart.defaults.borderColor = isDark ? '#1e293b' : '#e2e8f0';
        Chart.defaults.plugins.legend.labels.color = isDark ? '#cbd5e1' : '#475569';
    };

    // Initial theme setup
    updateChartTheme();

    // Watch for theme changes
    const observer = new MutationObserver(() => {
        updateChartTheme();
        // Redraw all charts
        Object.values(Chart.instances).forEach(chart => chart.update());
    });
    observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
}

// Utility functions
const Utils = {
    formatCurrency(amount) {
        return new Intl.NumberFormat('es-UY', {
            style: 'currency',
            currency: 'USD',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(amount);
    },

    formatDate(dateStr) {
        const date = new Date(dateStr);
        return new Intl.DateTimeFormat('es-UY', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        }).format(date);
    },

    formatNumber(num) {
        return new Intl.NumberFormat('es-UY').format(num);
    },

    // Show toast notification
    showToast(message, type = 'success') {
        const toast = document.createElement('div');
        const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
        toast.className = `fixed bottom-6 right-6 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-[100] flex items-center gap-2 text-sm font-medium transform translate-y-4 opacity-0 transition-all duration-300`;

        const icon = type === 'success' ? '✓' : type === 'error' ? '✕' : 'ℹ';
        toast.innerHTML = `<span class="text-lg">${icon}</span>${message}`;

        document.body.appendChild(toast);

        requestAnimationFrame(() => {
            toast.style.transform = 'translateY(0)';
            toast.style.opacity = '1';
        });

        setTimeout(() => {
            toast.style.transform = 'translateY(4px)';
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    },

    // Confirm dialog
    confirm(message) {
        return new Promise((resolve) => {
            const overlay = document.createElement('div');
            overlay.className = 'fixed inset-0 modal-backdrop z-[90] flex items-center justify-center p-4';
            overlay.innerHTML = `
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-sm w-full p-6 transform scale-95 opacity-0 transition-all duration-200" id="confirm-dialog">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Confirm Action</h3>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">${message}</p>
                    <div class="flex gap-3 justify-end">
                        <button id="confirm-cancel" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition-colors">Cancel</button>
                        <button id="confirm-ok" class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors">Delete</button>
                    </div>
                </div>
            `;
            document.body.appendChild(overlay);

            requestAnimationFrame(() => {
                const dialog = document.getElementById('confirm-dialog');
                dialog.style.transform = 'scale(1)';
                dialog.style.opacity = '1';
            });

            const close = (result) => {
                const dialog = document.getElementById('confirm-dialog');
                dialog.style.transform = 'scale(0.95)';
                dialog.style.opacity = '0';
                setTimeout(() => overlay.remove(), 200);
                resolve(result);
            };

            document.getElementById('confirm-cancel').addEventListener('click', () => close(false));
            document.getElementById('confirm-ok').addEventListener('click', () => close(true));
            overlay.addEventListener('click', (e) => { if (e.target === overlay) close(false); });
        });
    },

    // Debounce function
    debounce(func, wait) {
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
};

// Chart creation helpers
const ChartFactory = {
    getColors(isDark) {
        return {
            primary: '#6366f1',
            primaryLight: isDark ? 'rgba(99, 102, 241, 0.2)' : 'rgba(99, 102, 241, 0.1)',
            green: '#22c55e',
            greenLight: isDark ? 'rgba(34, 197, 94, 0.2)' : 'rgba(34, 197, 94, 0.1)',
            blue: '#3b82f6',
            blueLight: isDark ? 'rgba(59, 130, 246, 0.2)' : 'rgba(59, 130, 246, 0.1)',
            orange: '#f97316',
            orangeLight: isDark ? 'rgba(249, 115, 22, 0.2)' : 'rgba(249, 115, 22, 0.1)',
            purple: '#8b5cf6',
            purpleLight: isDark ? 'rgba(139, 92, 246, 0.2)' : 'rgba(139, 92, 246, 0.1)',
            red: '#ef4444',
            yellow: '#eab308',
            grid: isDark ? '#1e293b' : '#f1f5f9',
            text: isDark ? '#94a3b8' : '#64748b'
        };
    },

    createRevenueChart(ctx) {
        const isDark = document.documentElement.classList.contains('dark');
        const colors = this.getColors(isDark);
        return new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Revenue',
                    data: [1200, 1900, 1500, 2800, 2200, 3100, 2800, 3500, 4200, 3800, 4500, 5200],
                    borderColor: colors.primary,
                    backgroundColor: colors.primaryLight,
                    fill: true,
                    borderWidth: 2,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointBackgroundColor: colors.primary,
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderWidth: 3,
                    pointHoverBorderColor: colors.primary,
                }, {
                    label: 'Expenses',
                    data: [800, 1100, 900, 1600, 1300, 1800, 1500, 2000, 2400, 2100, 2600, 2900],
                    borderColor: colors.orange,
                    backgroundColor: colors.orangeLight,
                    fill: true,
                    borderWidth: 2,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointBackgroundColor: colors.orange,
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderWidth: 3,
                    pointHoverBorderColor: colors.orange,
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: colors.grid },
                        ticks: {
                            callback: (val) => '$' + val.toLocaleString(),
                            color: colors.text
                        }
                    },
                    x: { grid: { display: false }, ticks: { color: colors.text } }
                },
                plugins: {
                    tooltip: {
                        backgroundColor: isDark ? '#1e293b' : '#fff',
                        titleColor: isDark ? '#f1f5f9' : '#1e293b',
                        bodyColor: isDark ? '#94a3b8' : '#64748b',
                        borderColor: isDark ? '#334155' : '#e2e8f0',
                        borderWidth: 1,
                        padding: 12,
                        displayColors: true,
                        callbacks: {
                            label: (ctx) => ` ${ctx.dataset.label}: $${ctx.parsed.y.toLocaleString()}`
                        }
                    }
                },
                interaction: { intersect: false, mode: 'index' }
            }
        });
    },

    createPlatformChart(ctx) {
        const isDark = document.documentElement.classList.contains('dark');
        const colors = this.getColors(isDark);
        return new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Instagram', 'Google Ads', 'Facebook', 'TikTok'],
                datasets: [{
                    data: [35, 30, 25, 10],
                    backgroundColor: [colors.purple, colors.blue, colors.primary, colors.orange],
                    borderWidth: 0,
                    spacing: 4,
                    borderRadius: 4
                }]
            },
            options: {
                cutout: '72%',
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true, pointStyleWidth: 10 } },
                    tooltip: {
                        backgroundColor: isDark ? '#1e293b' : '#fff',
                        titleColor: isDark ? '#f1f5f9' : '#1e293b',
                        bodyColor: isDark ? '#94a3b8' : '#64748b',
                        borderColor: isDark ? '#334155' : '#e2e8f0',
                        borderWidth: 1,
                        callbacks: {
                            label: (ctx) => ` ${ctx.label}: ${ctx.parsed}%`
                        }
                    }
                }
            }
        });
    },

    createBudgetChart(ctx) {
        const isDark = document.documentElement.classList.contains('dark');
        const colors = this.getColors(isDark);
        return new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['El Trigal', 'Don Pedro', 'La Esquina', 'Salud+', 'Mar Azul'],
                datasets: [{
                    label: 'Budget',
                    data: [650, 180, 120, 350, 200],
                    backgroundColor: [colors.primary, colors.green, colors.orange, colors.blue, colors.purple],
                    borderRadius: 8,
                    barPercentage: 0.6
                }]
            },
            options: {
                indexAxis: 'y',
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: colors.grid },
                        ticks: {
                            callback: (val) => '$' + val,
                            color: colors.text
                        }
                    },
                    y: { grid: { display: false }, ticks: { color: colors.text } }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: isDark ? '#1e293b' : '#fff',
                        titleColor: isDark ? '#f1f5f9' : '#1e293b',
                        bodyColor: isDark ? '#94a3b8' : '#64748b',
                        borderColor: isDark ? '#334155' : '#e2e8f0',
                        borderWidth: 1,
                        callbacks: {
                            label: (ctx) => ` Budget: $${ctx.parsed.x.toLocaleString()}`
                        }
                    }
                }
            }
        });
    },

    createAdsStatusChart(ctx) {
        const isDark = document.documentElement.classList.contains('dark');
        const colors = this.getColors(isDark);
        return new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Active', 'Paused', 'Draft', 'Completed'],
                datasets: [{
                    data: [3, 1, 1, 1],
                    backgroundColor: [colors.green, colors.yellow, colors.text, colors.blue],
                    borderWidth: 0,
                    spacing: 2
                }]
            },
            options: {
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 16, usePointStyle: true, pointStyleWidth: 10 } },
                    tooltip: {
                        backgroundColor: isDark ? '#1e293b' : '#fff',
                        titleColor: isDark ? '#f1f5f9' : '#1e293b',
                        bodyColor: isDark ? '#94a3b8' : '#64748b',
                        borderColor: isDark ? '#334155' : '#e2e8f0',
                        borderWidth: 1
                    }
                }
            }
        });
    }
};

// Delete handler with confirmation
async function handleDelete(url, itemName) {
    const confirmed = await Utils.confirm(`Are you sure you want to delete "${itemName}"? This action cannot be undone.`);
    if (confirmed) {
        // In demo mode, simulate deletion
        Utils.showToast(`${itemName} deleted successfully`);
        setTimeout(() => window.location.reload(), 1000);
    }
}

// Simulate sending proposal
async function sendProposal(id, businessName) {
    Utils.showToast(`Proposal for ${businessName} sent successfully!`);
    setTimeout(() => window.location.reload(), 1500);
}

// Simulate generating a report
function generateReport() {
    Utils.showToast('AI report generation started...', 'info');
    setTimeout(() => {
        Utils.showToast('Report generated successfully!');
        setTimeout(() => window.location.reload(), 1000);
    }, 2000);
}

// Search/filter table
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    if (!input) return;

    input.addEventListener('input', Utils.debounce(function() {
        const filter = this.value.toLowerCase();
        const table = document.getElementById(tableId);
        if (!table) return;

        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    }, 200));
}

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', () => {
    // Add fade-in animation to cards
    document.querySelectorAll('.card-hover').forEach((card, i) => {
        card.classList.add('fade-in-up');
        card.classList.add(`fade-in-up-${Math.min(i + 1, 6)}`);
    });
});
