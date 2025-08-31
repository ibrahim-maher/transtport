<?php
// app/Modules/Admin/Views/partials/footer-scripts.blade.php
?>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center opacity-0 invisible transition-all duration-300">
    <div class="bg-white rounded-2xl p-8 flex flex-col items-center shadow-2xl">
        <div class="w-12 h-12 border-4 border-primary border-t-secondary rounded-full animate-spin mb-4"></div>
        <p class="text-lg font-semibold text-primary">Loading...</p>
    </div>
</div>

<!-- Toast Notification Container -->
<div id="toastContainer" class="fixed top-4 right-4 z-50 space-y-2"></div>

<!-- Bootstrap JS for Dropdown -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Sidebar Management with Enhanced Animations
function toggleSidebar() {
    const sidebar = document.getElementById('adminSidebar');
    const content = document.getElementById('adminContent');
    const overlay = document.getElementById('sidebarOverlay');
    
    if (window.innerWidth < 1024) {
        // Mobile behavior
        sidebar.classList.toggle('-translate-x-full');
        if (overlay) {
            overlay.classList.toggle('opacity-0');
            overlay.classList.toggle('invisible');
        }
    } else {
        // Desktop behavior - collapse/expand
        const isCollapsed = sidebar.classList.contains('collapsed');
        if (isCollapsed) {
            sidebar.classList.remove('collapsed', 'w-20');
            sidebar.classList.add('w-72');
            content.classList.remove('lg:ml-20');
            content.classList.add('lg:ml-72');
            
            // Show text elements
            document.querySelectorAll('.sidebar-nav-text, .sidebar-brand-text, .sidebar-section-title, .sidebar-user-info').forEach(el => {
                el.classList.remove('opacity-0', 'w-0', 'overflow-hidden');
            });
        } else {
            sidebar.classList.add('collapsed', 'w-20');
            sidebar.classList.remove('w-72');
            content.classList.add('lg:ml-20');
            content.classList.remove('lg:ml-72');
            
            // Hide text elements
            document.querySelectorAll('.sidebar-nav-text, .sidebar-brand-text, .sidebar-section-title, .sidebar-user-info').forEach(el => {
                el.classList.add('opacity-0', 'w-0', 'overflow-hidden');
            });
        }
        
        // Save state
        localStorage.setItem('sidebar-collapsed', !isCollapsed);
    }
}

// Initialize sidebar state
document.addEventListener('DOMContentLoaded', function() {
    const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
    
    if (isCollapsed && window.innerWidth >= 1024) {
        const sidebar = document.getElementById('adminSidebar');
        const content = document.getElementById('adminContent');
        
        sidebar.classList.add('collapsed', 'w-20');
        sidebar.classList.remove('w-72');
        content.classList.add('lg:ml-20');
        content.classList.remove('lg:ml-72');
        
        document.querySelectorAll('.sidebar-nav-text, .sidebar-brand-text, .sidebar-section-title, .sidebar-user-info').forEach(el => {
            el.classList.add('opacity-0', 'w-0', 'overflow-hidden');
        });
    }
    
    // Initialize stagger animations
    initializeAnimations();
    
    // Initialize tooltips for collapsed sidebar
    initializeTooltips();
});

// Handle overlay clicks on mobile
document.addEventListener('click', function(e) {
    const overlay = document.getElementById('sidebarOverlay');
    const sidebar = document.getElementById('adminSidebar');
    
    if (overlay && !overlay.classList.contains('invisible') && e.target === overlay) {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('opacity-0', 'invisible');
    }
});

// Responsive handling
window.addEventListener('resize', function() {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    if (window.innerWidth >= 1024) {
        sidebar.classList.remove('-translate-x-full');
        if (overlay) {
            overlay.classList.add('opacity-0', 'invisible');
        }
    } else {
        // Reset desktop collapsed state on mobile
        sidebar.classList.remove('collapsed', 'w-20');
        sidebar.classList.add('w-72');
        document.querySelectorAll('.sidebar-nav-text, .sidebar-brand-text, .sidebar-section-title, .sidebar-user-info').forEach(el => {
            el.classList.remove('opacity-0', 'w-0', 'overflow-hidden');
        });
    }
});

// Initialize staggered animations
function initializeAnimations() {
    // Animate cards with stagger effect
    const cards = document.querySelectorAll('.stat-card, .admin-card, [class*="animate-fade-in"]');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('animate-fade-in');
    });
    
    // Animate navigation links
    const navLinks = document.querySelectorAll('.sidebar-nav-link');
    navLinks.forEach((link, index) => {
        link.style.animationDelay = `${index * 0.05}s`;
        link.classList.add('animate-slide-in-left');
    });
}

// Initialize tooltips for collapsed sidebar
function initializeTooltips() {
    const navLinks = document.querySelectorAll('.sidebar-nav-link');
    
    navLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            const sidebar = document.getElementById('adminSidebar');
            if (sidebar.classList.contains('collapsed')) {
                const text = this.querySelector('.sidebar-nav-text').textContent;
                showTooltip(this, text);
            }
        });
        
        link.addEventListener('mouseleave', function() {
            hideTooltip();
        });
    });
}

// Tooltip functionality
let tooltipElement = null;

function showTooltip(element, text) {
    hideTooltip(); // Remove any existing tooltip
    
    tooltipElement = document.createElement('div');
    tooltipElement.className = 'fixed bg-gray-900 text-white px-3 py-2 rounded-lg text-sm z-50 pointer-events-none transition-opacity duration-200';
    tooltipElement.textContent = text;
    
    document.body.appendChild(tooltipElement);
    
    const rect = element.getBoundingClientRect();
    tooltipElement.style.left = (rect.right + 10) + 'px';
    tooltipElement.style.top = (rect.top + rect.height / 2 - tooltipElement.offsetHeight / 2) + 'px';
    
    // Fade in
    setTimeout(() => {
        if (tooltipElement) {
            tooltipElement.style.opacity = '1';
        }
    }, 10);
}

function hideTooltip() {
    if (tooltipElement) {
        tooltipElement.remove();
        tooltipElement = null;
    }
}

// Enhanced Loading Management
function showLoading() {
    const overlay = document.getElementById('loadingOverlay');
    overlay.classList.remove('opacity-0', 'invisible');
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    overlay.classList.add('opacity-0', 'invisible');
}

// Enhanced Toast Notification System
function showToast(message, type = 'info', duration = 5000) {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    
    const colors = {
        success: 'from-green-500 to-emerald-600',
        error: 'from-red-500 to-pink-600',
        warning: 'from-yellow-500 to-orange-600',
        info: 'from-blue-500 to-cyan-600'
    };
    
    const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle',
        warning: 'fas fa-exclamation-triangle',
        info: 'fas fa-info-circle'
    };
    
    toast.className = `bg-gradient-to-r ${colors[type]} text-white px-6 py-4 rounded-xl shadow-2xl transform transition-all duration-300 translate-x-full opacity-0 min-w-[300px] backdrop-blur-sm border border-white/20`;
    toast.innerHTML = `
        <div class="flex items-center space-x-3">
            <i class="${icons[type]} text-xl flex-shrink-0"></i>
            <p class="font-medium flex-1">${message}</p>
            <button onclick="this.parentElement.parentElement.remove()" 
                    class="text-white/80 hover:text-white transition-colors duration-200 ml-4">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    container.appendChild(toast);
    
    // Animate in
    setTimeout(() => {
        toast.classList.remove('translate-x-full', 'opacity-0');
    }, 100);
    
    // Auto remove
    setTimeout(() => {
        toast.classList.add('translate-x-full', 'opacity-0');
        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 300);
    }, duration);
}

// Global utilities
window.AdminApp = {
    showLoading,
    hideLoading,
    showToast,
    
    showButtonLoading: function(button) {
        if (button) {
            button.disabled = true;
            const originalText = button.innerHTML;
            button.dataset.originalText = originalText;
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
            button.classList.add('opacity-70');
        }
    },
    
    hideButtonLoading: function(button) {
        if (button && button.dataset.originalText) {
            button.disabled = false;
            button.innerHTML = button.dataset.originalText;
            delete button.dataset.originalText;
            button.classList.remove('opacity-70');
        }
    },
    
    formatNumber: function(num) {
        return new Intl.NumberFormat().format(num || 0);
    },
    
    formatCurrency: function(num, currency = '$') {
        return currency + new Intl.NumberFormat().format(num || 0);
    },
    
    formatDate: function(date) {
        return new Date(date).toLocaleDateString();
    },
    
    formatDateTime: function(date) {
        return new Date(date).toLocaleString();
    },
    
    // Confirmation modal
    confirm: function(title, message, callback) {
        if (confirm(`${title}\n\n${message}`)) {
            callback();
        }
    }
};

// Auto-hide loading on page load complete
window.addEventListener('load', function() {
    setTimeout(hideLoading, 500);
});

// Enhanced search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[placeholder="Search for something..."]');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function(e) {
            const query = e.target.value.toLowerCase();
            if (query.length > 2) {
                // Implement search logic here
                console.log('Searching for:', query);
            }
        }, 300));
    }
});

// Debounce utility function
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

// Page visibility change handling
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        // Page is hidden - pause animations if needed
        document.querySelectorAll('[class*="animate-"]').forEach(el => {
            el.style.animationPlayState = 'paused';
        });
    } else {
        // Page is visible - resume animations
        document.querySelectorAll('[class*="animate-"]').forEach(el => {
            el.style.animationPlayState = 'running';
        });
    }
});

// Smooth scroll for anchor links
document.addEventListener('click', function(e) {
    const link = e.target.closest('a[href^="#"]');
    if (link) {
        e.preventDefault();
        const target = document.querySelector(link.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Alt + S: Toggle sidebar
    if (e.altKey && e.key === 's') {
        e.preventDefault();
        toggleSidebar();
    }
    
    // Alt + D: Go to dashboard
    if (e.altKey && e.key === 'd') {
        e.preventDefault();
        window.location.href = '{{ route("admin.dashboard") }}';
    }
    
    // Escape: Close modals/dropdowns
    if (e.key === 'Escape') {
        // Close sidebar on mobile
        if (window.innerWidth < 1024) {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (sidebar && !sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.add('-translate-x-full');
                if (overlay) {
                    overlay.classList.add('opacity-0', 'invisible');
                }
            }
        }
        
        // Close notifications dropdown
        const notificationsDropdown = document.getElementById('notificationsDropdown');
        if (notificationsDropdown && !notificationsDropdown.classList.contains('opacity-0')) {
            notificationsDropdown.classList.add('opacity-0', 'invisible', 'scale-95');
            notificationsDropdown.classList.remove('opacity-100', 'visible', 'scale-100');
        }
    }
});

// Performance monitoring
if (window.performance && window.performance.mark) {
    window.performance.mark('admin-layout-loaded');
    
    // Log performance metrics
    window.addEventListener('load', function() {
        setTimeout(() => {
            const perfData = performance.getEntriesByType('navigation')[0];
            if (perfData) {
                console.log('Admin Layout Performance:', {
                    domContentLoaded: Math.round(perfData.domContentLoadedEventEnd - perfData.domContentLoadedEventStart),
                    loadComplete: Math.round(perfData.loadEventEnd - perfData.loadEventStart),
                    totalTime: Math.round(perfData.loadEventEnd - perfData.fetchStart)
                });
            }
        }, 1000);
    });
}

// Initialize theme preference
const initializeTheme = () => {
    const savedTheme = localStorage.getItem('admin-theme');
    if (savedTheme === 'dark') {
        document.documentElement.classList.add('dark');
    }
};

// Error handling for failed requests
window.addEventListener('unhandledrejection', function(e) {
    console.error('Unhandled promise rejection:', e.reason);
    showToast('An unexpected error occurred. Please try again.', 'error');
});

// Network status monitoring
window.addEventListener('online', function() {
    showToast('Connection restored', 'success', 3000);
});

window.addEventListener('offline', function() {
    showToast('Connection lost. Some features may not work.', 'warning', 5000);
});

// Form validation helper
window.AdminApp.validateForm = function(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('border-red-500');
            isValid = false;
        } else {
            field.classList.remove('border-red-500');
        }
    });
    
    return isValid;
};

// Auto-save functionality
window.AdminApp.autoSave = function(formId, endpoint, interval = 30000) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    let isDirty = false;
    
    // Mark form as dirty when changed
    form.addEventListener('input', () => {
        isDirty = true;
    });
    
    // Auto-save interval
    setInterval(() => {
        if (isDirty) {
            const formData = new FormData(form);
            
            fetch(endpoint, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Draft saved automatically', 'info', 2000);
                    isDirty = false;
                }
            })
            .catch(error => {
                console.error('Auto-save failed:', error);
            });
        }
    }, interval);
};

// Initialize everything
document.addEventListener('DOMContentLoaded', function() {
    initializeTheme();
    
    // Add loading states to forms
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                AdminApp.showButtonLoading(submitButton);
            }
        });
    });
    
    // Initialize tooltips
    const tooltipElements = document.querySelectorAll('[title]');
    tooltipElements.forEach(el => {
        el.addEventListener('mouseenter', function() {
            const title = this.getAttribute('title');
            if (title) {
                showTooltip(this, title);
                this.setAttribute('data-original-title', title);
                this.removeAttribute('title');
            }
        });
        
        el.addEventListener('mouseleave', function() {
            hideTooltip();
            const originalTitle = this.getAttribute('data-original-title');
            if (originalTitle) {
                this.setAttribute('title', originalTitle);
                this.removeAttribute('data-original-title');
            }
        });
    });
});

console.log('Admin layout initialized with Tailwind CSS and enhanced animations');
console.log('Keyboard shortcuts: Alt+S (toggle sidebar), Alt+D (dashboard), Escape (close)');
console.log('Global AdminApp utilities available:', Object.keys(window.AdminApp));
</script>