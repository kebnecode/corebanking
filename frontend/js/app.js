// Core Banking System - Main Application
class App {
    constructor() {
        this.initialized = false;
        this.loading = false;
    }
    
    async init() {
        if (this.initialized) return;
        
        try {
            // Show loading screen
            this.showLoadingScreen();
            
            // Initialize components
            await this.initializeComponents();
            
            // Setup event listeners
            this.setupEventListeners();
            
            // Start router
            startRouter();
            
            // Hide loading screen
            this.hideLoadingScreen();
            
            this.initialized = true;
            console.log('AfriBank application initialized successfully');
        } catch (error) {
            console.error('Failed to initialize application:', error);
            this.hideLoadingScreen();
            showToast('Failed to initialize application', 'error');
        }
    }
    
    async initializeComponents() {
        // Initialize authentication state
        if (Auth.isAuthenticated()) {
            const user = Auth.getUser();
            updateUserDisplay(user);
        } else {
            updateGuestDisplay();
        }
        
        // Initialize service workers (if supported)
        if ('serviceWorker' in navigator) {
            try {
                await navigator.serviceWorker.register('/sw.js');
            } catch (error) {
                console.warn('Service worker registration failed:', error);
            }
        }
        
        // Initialize notifications
        this.initializeNotifications();
        
        // Initialize analytics
        this.initializeAnalytics();
    }
    
    setupEventListeners() {
        // Mobile menu toggle
        const navToggle = document.getElementById('nav-toggle');
        const navMenu = document.getElementById('nav-menu');
        
        if (navToggle && navMenu) {
            navToggle.addEventListener('click', () => {
                navMenu.classList.toggle('active');
            });
            
            // Close menu when clicking outside
            document.addEventListener('click', (e) => {
                if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
                    navMenu.classList.remove('active');
                }
            });
        }
        
        // Handle form submissions globally
        document.addEventListener('submit', (e) => {
            if (e.target.classList.contains('needs-validation')) {
                if (!e.target.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                e.target.classList.add('was-validated');
            }
        });
        
        // Handle navigation link clicks
        document.addEventListener('click', (e) => {
            if (e.target.matches('.nav-link')) {
                // Close mobile menu
                if (navMenu) {
                    navMenu.classList.remove('active');
                }
                
                // Update active link
                document.querySelectorAll('.nav-link').forEach(link => {
                    link.classList.remove('active');
                });
                e.target.classList.add('active');
            }
        });
        
        // Update active link based on current hash
        window.addEventListener('hashchange', () => {
            this.updateActiveNavLink();
        });
        
        // Set initial active link
        this.updateActiveNavLink();
        
        // Handle window resize
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                // Handle responsive adjustments
                this.handleResize();
            }, 250);
        });
        
        // Handle online/offline status
        window.addEventListener('online', () => {
            showToast('You are back online', 'success');
        });
        
        window.addEventListener('offline', () => {
            showToast('You are offline. Some features may be unavailable.', 'warning');
        });
    }
    
    updateActiveNavLink() {
        // Remove active class from all nav links
        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
        });
        
        // Get current hash and find matching nav link
        const currentHash = window.location.hash.split('/')[1] || '';
        const navLink = document.querySelector(`[data-page="${currentHash}"]`);
        
        if (navLink) {
            navLink.classList.add('active');
        } else if (currentHash === '') {
            // For home page
            const homeLink = document.querySelector('a[href="/"], a[href="#/"]');
            if (homeLink) {
                homeLink.classList.add('active');
            }
        }
    }
    
    initializeNotifications() {
        // Request notification permission
        if ('Notification' in window && Notification.permission === 'default') {
            setTimeout(() => {
                Notification.requestPermission();
            }, 1000);
        }
        
        // Setup periodic notification check
        setInterval(() => {
            this.checkNotifications();
        }, 30000); // Check every 30 seconds
    }
    
    async checkNotifications() {
        if (!Auth.isAuthenticated()) return;
        
        try {
            const response = await API.notification.getUnreadCount();
            const unreadCount = response.data.count;
            
            // Update notification badge
            const notificationBadge = document.querySelector('.notification-badge');
            if (notificationBadge) {
                notificationBadge.textContent = unreadCount;
                notificationBadge.style.display = unreadCount > 0 ? 'block' : 'none';
            }
            
            // Show browser notification for new notifications
            if (unreadCount > 0 && document.hidden) {
                this.showBrowserNotification(`You have ${unreadCount} unread notifications`);
            }
        } catch (error) {
            console.error('Failed to check notifications:', error);
        }
    }
    
    showBrowserNotification(message) {
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification('AfriBank', {
                body: message,
                icon: '/favicon.ico',
                tag: 'afribank-notification'
            });
        }
    }
    
    initializeAnalytics() {
        // Initialize basic analytics
        if (window.gtag) {
            gtag('config', 'GA_MEASUREMENT_ID', {
                page_title: document.title,
                page_location: window.location.href
            });
        }
        
        // Track page views
        window.addEventListener('hashchange', () => {
            if (window.gtag) {
                gtag('config', 'GA_MEASUREMENT_ID', {
                    page_title: document.title,
                    page_location: window.location.href
                });
            }
        });
    }
    
    handleResize() {
        // Handle responsive adjustments
        const isMobile = window.innerWidth <= 768;
        
        // Adjust components based on screen size
        if (isMobile) {
            // Mobile-specific adjustments
            document.body.classList.add('mobile-view');
        } else {
            // Desktop-specific adjustments
            document.body.classList.remove('mobile-view');
        }
    }
    
    showLoadingScreen() {
        const loadingScreen = document.getElementById('loading-screen');
        const mainApp = document.getElementById('main-app');
        
        if (loadingScreen) {
            loadingScreen.classList.remove('hidden');
        }
        if (mainApp) {
            mainApp.classList.add('hidden');
        }
    }
    
    hideLoadingScreen() {
        const loadingScreen = document.getElementById('loading-screen');
        const mainApp = document.getElementById('main-app');
        
        if (loadingScreen) {
            loadingScreen.classList.add('hidden');
        }
        if (mainApp) {
            mainApp.classList.remove('hidden');
        }
    }
    
    setLoading(state) {
        this.loading = state;
        const loadingElements = document.querySelectorAll('.loading-indicator');
        loadingElements.forEach(el => {
            if (state) {
                el.classList.add('loading');
            } else {
                el.classList.remove('loading');
            }
        });
    }
    
    destroy() {
        // Cleanup resources
        this.initialized = false;
        console.log('AfriBank application destroyed');
    }
}

// Global application instance
const app = new App();

// Global utility functions
function navigateTo(path) {
    window.location.hash = path;
}

function showLoading(show = true) {
    app.setLoading(show);
}

function showToast(message, type = 'info', duration = CONFIG.TOAST_DURATION) {
    const toastContainer = document.getElementById('toast-container');
    if (!toastContainer) return;
    
    const toastId = Utils.generateId();
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.id = toastId;
    
    const iconMap = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };
    
    toast.innerHTML = `
        <div class="toast-icon">
            <i class="fas ${iconMap[type] || iconMap.info}"></i>
        </div>
        <div class="toast-content">
            <h4>${type.charAt(0).toUpperCase() + type.slice(1)}</h4>
            <p>${message}</p>
        </div>
        <button class="toast-close" onclick="removeToast('${toastId}')">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto remove after duration
    if (duration > 0) {
        setTimeout(() => {
            removeToast(toastId);
        }, duration);
    }
    
    return toastId;
}

function removeToast(toastId) {
    const toast = document.getElementById(toastId);
    if (toast) {
        toast.style.animation = 'toastSlideOut 0.3s ease-in';
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }
}

function showConfirmModal(message, onConfirm, onCancel) {
    const modalId = Utils.generateId();
    const modal = document.createElement('div');
    modal.className = 'modal-overlay';
    modal.id = modalId;
    
    modal.innerHTML = `
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Confirm Action</h3>
            </div>
            <div class="modal-body">
                <p>${message}</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeModal('${modalId}')">
                    Cancel
                </button>
                <button class="btn btn-danger" id="confirm-btn-${modalId}">
                    Confirm
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Add event listeners
    document.getElementById(`confirm-btn-${modalId}`).addEventListener('click', () => {
        if (onConfirm) onConfirm();
        closeModal(modalId);
    });
    
    if (onCancel) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                onCancel();
                closeModal(modalId);
            }
        });
    }
    
    return modalId;
}

function showModal(title, content, options = {}) {
    const modalId = Utils.generateId();
    const modal = document.createElement('div');
    modal.className = 'modal-overlay';
    modal.id = modalId;
    
    const footer = options.hideFooter ? '' : `
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('${modalId}')">
                Close
            </button>
        </div>
    `;
    
    modal.innerHTML = `
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">${title}</h3>
                ${options.hideClose ? '' : `<button class="btn-close" onclick="closeModal('${modalId}')">&times;</button>`}
            </div>
            <div class="modal-body">
                ${content}
            </div>
            ${footer}
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Handle escape key
    const handleEscape = (e) => {
        if (e.key === 'Escape' && !options.disableEscape) {
            closeModal(modalId);
            document.removeEventListener('keydown', handleEscape);
        }
    };
    
    document.addEventListener('keydown', handleEscape);
    
    return modalId;
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.remove();
    }
}

function updateUserDisplay(user) {
    if (!user) return;
    
    const userNameElement = document.getElementById('user-name');
    const userRoleElement = document.getElementById('user-role');
    const userInfoDiv = document.getElementById('user-info');
    const userAvatarDiv = document.getElementById('user-avatar');
    const logoutBtn = document.getElementById('logout-btn');
    const authLinksDiv = document.getElementById('auth-links');
    
    if (userNameElement) {
        userNameElement.textContent = `${user.first_name} ${user.last_name}`;
    }
    
    if (userRoleElement) {
        userRoleElement.textContent = user.roles?.[0] || 'Customer';
    }
    
    // Show user info and hide auth links when authenticated
    if (userInfoDiv) userInfoDiv.style.display = 'block';
    if (userAvatarDiv) userAvatarDiv.style.display = 'block';
    if (logoutBtn) logoutBtn.style.display = 'block';
    if (authLinksDiv) authLinksDiv.style.display = 'none';
}

function updateGuestDisplay() {
    const userInfoDiv = document.getElementById('user-info');
    const userAvatarDiv = document.getElementById('user-avatar');
    const logoutBtn = document.getElementById('logout-btn');
    const authLinksDiv = document.getElementById('auth-links');
    
    // Hide user info and show auth links when not authenticated
    if (userInfoDiv) userInfoDiv.style.display = 'none';
    if (userAvatarDiv) userAvatarDiv.style.display = 'none';
    if (logoutBtn) logoutBtn.style.display = 'none';
    if (authLinksDiv) authLinksDiv.style.display = 'block';
}

// Add logout functionality
document.addEventListener('DOMContentLoaded', () => {
    // Add logout button event listener
    const logoutBtn = document.getElementById('logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', () => {
            Auth.logout();
            updateGuestDisplay();
            navigateTo('/');
            showToast('Successfully logged out', 'success');
        });
    }
    
    // Initialize application
    app.init();
});

// Form validation helpers
function validateForm(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    const errors = {};
    
    // Required field validation
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        if (!data[field.name]) {
            errors[field.name] = 'This field is required';
            field.classList.add('is-invalid');
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    // Email validation
    const emailFields = form.querySelectorAll('input[type="email"]');
    emailFields.forEach(field => {
        if (data[field.name] && !Utils.validateEmail(data[field.name])) {
            errors[field.name] = 'Please enter a valid email address';
            field.classList.add('is-invalid');
        }
    });
    
    // Phone validation
    const phoneFields = form.querySelectorAll('input[type="tel"]');
    phoneFields.forEach(field => {
        if (data[field.name] && !Utils.validatePhone(data[field.name])) {
            errors[field.name] = 'Please enter a valid phone number';
            field.classList.add('is-invalid');
        }
    });
    
    // Password validation
    const passwordFields = form.querySelectorAll('input[type="password"]');
    passwordFields.forEach(field => {
        if (data[field.name] && data[field.name].length < CONFIG.MIN_PASSWORD_LENGTH) {
            errors[field.name] = `Password must be at least ${CONFIG.MIN_PASSWORD_LENGTH} characters`;
            field.classList.add('is-invalid');
        }
    });
    
    return {
        isValid: Object.keys(errors).length === 0,
        errors,
        data
    };
}

// Data display helpers
function displayAccounts(accounts) {
    const container = document.getElementById('accounts-list');
    if (!accounts || accounts.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-wallet"></i>
                <h3>No Accounts Found</h3>
                <p>You don't have any accounts yet.</p>
                <button class="btn btn-primary" onclick="showCreateAccountModal()">
                    <i class="fas fa-plus"></i> Create Account
                </button>
            </div>
        `;
        return;
    }
    
    const accountsHtml = accounts.map(account => `
        <div class="account-card">
            <div class="account-header">
                <div class="account-info">
                    <h3>${account.account_type}</h3>
                    <p class="account-number">${Utils.maskAccount(account.account_number)}</p>
                </div>
                <div class="account-status">
                    <span class="badge badge-${account.status === 'active' ? 'success' : 'warning'}">
                        ${account.status}
                    </span>
                </div>
            </div>
            <div class="account-balance">
                <div class="balance-amount">${Utils.formatCurrency(account.balance)}</div>
                <div class="balance-currency">${account.currency}</div>
            </div>
            <div class="account-actions">
                <button class="btn btn-sm btn-outline" onclick="showAccountDetails('${account.id}')">
                    <i class="fas fa-eye"></i> View Details
                </button>
                <button class="btn btn-sm btn-primary" onclick="showTransferModal('${account.id}')">
                    <i class="fas fa-exchange-alt"></i> Transfer
                </button>
            </div>
        </div>
    `).join('');
    
    container.innerHTML = `
        <div class="accounts-grid">
            ${accountsHtml}
        </div>
    `;
}

function displayRecentTransactions(transactions) {
    const container = document.getElementById('recent-transactions');
    if (!transactions || transactions.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-exchange-alt"></i>
                <p>No recent transactions</p>
            </div>
        `;
        return;
    }
    
    const transactionsHtml = transactions.map(transaction => `
        <div class="transaction-item">
            <div class="transaction-icon transaction-icon-${transaction.type}">
                <i class="fas ${transaction.type === 'credit' ? 'fa-arrow-down' : 'fa-arrow-up'}"></i>
            </div>
            <div class="transaction-details">
                <div class="transaction-title">${transaction.description}</div>
                <div class="transaction-description">${transaction.reference}</div>
            </div>
            <div class="transaction-amount ${transaction.type}">
                ${transaction.type === 'credit' ? '+' : '-'}${Utils.formatCurrency(transaction.amount)}
            </div>
        </div>
    `).join('');
    
    container.innerHTML = transactionsHtml;
}

// Initialize application when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    app.init();
});

// Additional page handlers for new services
function showInvestmentsPage() {
    loadPage('/pages/investments.html', () => {
        // Initialize investment page functionality
        initializeInvestmentCalculators();
        loadInvestmentPortfolio();
        loadInvestmentProducts();
    });
}

function showForexPage() {
    loadPage('/pages/forex.html', () => {
        // Initialize forex page functionality
        loadExchangeRates();
        initializeCurrencyConverter();
        loadExchangeHistory();
    });
}

function showNotificationsPage() {
    loadPage('/pages/notifications.html', () => {
        // Initialize notifications page functionality
        loadNotifications();
        initializeNotificationPreferences();
        loadNotificationHistory();
    });
}

function showTransactionsPage() {
    loadPage('/pages/transactions.html', () => {
        // Initialize transactions page functionality
        loadTransactions();
        initializeFilters();
        loadSpendingCategories();
    });
}

function showProfilePage() {
    loadPage('/pages/profile.html', () => {
        // Initialize profile page functionality
        loadProfileData();
        initializeProfileForm();
        loadKYCStatus();
    });
}

// Page loading helper
function loadPage(pagePath, callback) {
    fetch(pagePath)
        .then(response => response.text())
        .then(html => {
            document.getElementById('content-container').innerHTML = html;
            if (callback) callback();
        })
        .catch(error => {
            console.error('Failed to load page:', error);
            document.getElementById('content-container').innerHTML = `
                <div class="error-page">
                    <div class="error-content">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h2>Page Load Error</h2>
                        <p>Failed to load the requested page.</p>
                        <button class="btn btn-primary" onclick="navigateTo('/dashboard')">
                            <i class="fas fa-home"></i> Go to Dashboard
                        </button>
                    </div>
                </div>
            `;
        });
}

// Investment page functions
function initializeInvestmentCalculators() {
    const principalInput = document.getElementById('fd-principal');
    const tenureSelect = document.getElementById('fd-tenure');
    const rateInput = document.getElementById('fd-interest-rate');
    
    if (principalInput && tenureSelect && rateInput) {
        [principalInput, tenureSelect, rateInput].forEach(element => {
            element.addEventListener('input', calculateFDRates);
        });
        calculateFDRates();
    }
}

function calculateFDRates() {
    const principal = parseFloat(document.getElementById('fd-principal').value) || 0;
    const tenure = parseInt(document.getElementById('fd-tenure').value) || 12;
    const rate = parseFloat(document.getElementById('fd-interest-rate').value) || 12;
    
    const interest = (principal * rate * tenure) / (12 * 100);
    const maturity = principal + interest;
    const monthly = interest / tenure;
    
    document.getElementById('fd-principal-display').textContent = Utils.formatCurrency(principal);
    document.getElementById('fd-interest').textContent = Utils.formatCurrency(interest);
    document.getElementById('fd-maturity').textContent = Utils.formatCurrency(maturity);
    document.getElementById('fd-monthly').textContent = Utils.formatCurrency(monthly);
}

function loadInvestmentPortfolio() {
    API.investment.getPortfolio()
        .then(data => {
            displayInvestmentPortfolio(data.investments);
        })
        .catch(error => {
            console.error('Failed to load portfolio:', error);
        });
}

function loadInvestmentProducts() {
    API.investment.getInvestmentProducts()
        .then(data => {
            displayInvestmentProducts(data.products);
        })
        .catch(error => {
            console.error('Failed to load products:', error);
        });
}

// Forex page functions
function loadExchangeRates() {
    // Simulate loading exchange rates
    const rates = [
        { currency: 'USD', country: 'United States', buy: 1500, sell: 1510, mid: 1505, change: '+0.5%' },
        { currency: 'EUR', country: 'Eurozone', buy: 1650, sell: 1660, mid: 1655, change: '-0.2%' },
        { currency: 'GBP', country: 'United Kingdom', buy: 1900, sell: 1910, mid: 1905, change: '+1.2%' },
        { currency: 'GHS', country: 'Ghana', buy: 120, sell: 125, mid: 122.5, change: '+2.1%' }
    ];
    
    displayExchangeRates(rates);
    updateLastUpdatedTime();
}

function initializeCurrencyConverter() {
    const amountInput = document.getElementById('convert-amount');
    const fromSelect = document.getElementById('from-currency');
    const toSelect = document.getElementById('to-currency');
    
    if (amountInput && fromSelect && toSelect) {
        [amountInput, fromSelect, toSelect].forEach(element => {
            element.addEventListener('input', convertCurrency);
        });
        convertCurrency();
    }
}

function convertCurrency() {
    const amount = parseFloat(document.getElementById('convert-amount').value) || 0;
    const fromCurrency = document.getElementById('from-currency').value;
    const toCurrency = document.getElementById('to-currency').value;
    
    // Simulate exchange rates (in production, get from API)
    const rates = {
        'NGN': 1,
        'USD': 1505,
        'EUR': 1655,
        'GBP': 1905,
        'GHS': 122.5,
        'KES': 12.5,
        'ZAR': 85
    };
    
    const rate = rates[toCurrency] / rates[fromCurrency];
    const convertedAmount = amount * rate;
    const fees = convertedAmount * 0.005; // 0.5% fee
    const totalAmount = convertedAmount - fees;
    
    document.getElementById('converted-amount').textContent = Utils.formatCurrency(convertedAmount, toCurrency);
    document.getElementById('exchange-rate').textContent = `1 ${fromCurrency} = ${rate.toFixed(4)} ${toCurrency}`;
    document.getElementById('exchange-fees').textContent = Utils.formatCurrency(fees, toCurrency);
    document.getElementById('total-amount').textContent = Utils.formatCurrency(totalAmount, toCurrency);
}

function loadExchangeHistory() {
    // Load recent exchange transactions
    // Implementation would fetch from API
}

function updateLastUpdatedTime() {
    const now = new Date();
    document.getElementById('last-updated-time').textContent = Utils.formatTime(now);
}

// Notification page functions
function loadNotifications() {
    API.notification.getNotifications()
        .then(data => {
            displayNotifications(data.notifications);
            updateNotificationStats(data.stats);
        })
        .catch(error => {
            console.error('Failed to load notifications:', error);
        });
}

function initializeNotificationPreferences() {
    // Initialize preference toggle switches
    const toggles = document.querySelectorAll('.toggle-input');
    toggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            saveNotificationPreference(this.id, this.checked);
        });
    });
}

function loadNotificationHistory() {
    // Load notification history
    // Implementation would fetch from API
}

// Transaction page functions
function loadTransactions() {
    const params = {
        page: 1,
        limit: 20,
        // Add filter parameters
    };
    
    API.transaction.getTransactions(params)
        .then(data => {
            displayTransactions(data.transactions);
            updateTransactionStats(data.stats);
            setupPagination(data.pagination);
        })
        .catch(error => {
            console.error('Failed to load transactions:', error);
        });
}

function initializeFilters() {
    // Initialize filter event handlers
    document.getElementById('apply-filters')?.addEventListener('click', applyTransactionFilters);
    document.getElementById('reset-filters')?.addEventListener('click', resetTransactionFilters);
}

function loadSpendingCategories() {
    API.reporting.getSpendingInsights()
        .then(data => {
            displaySpendingCategories(data.categories);
            renderSpendingChart(data.chartData);
        })
        .catch(error => {
            console.error('Failed to load spending categories:', error);
        });
}

// Profile page functions
function loadProfileData() {
    API.customer.getProfile()
        .then(data => {
            populateProfileForm(data.profile);
            updateAccountInfo(data.accountInfo);
        })
        .catch(error => {
            console.error('Failed to load profile:', error);
        });
}

function initializeProfileForm() {
    const form = document.getElementById('profile-form');
    if (form) {
        form.addEventListener('submit', handleProfileUpdate);
    }
    
    // Setup avatar upload
    document.getElementById('avatar-overlay')?.addEventListener('click', () => {
        document.getElementById('avatar-upload').click();
    });
    
    document.getElementById('avatar-upload')?.addEventListener('change', handleAvatarUpload);
}

function loadKYCStatus() {
    API.customer.getKYCStatus()
        .then(data => {
            updateKYCStatus(data.status);
            displayRequiredDocuments(data.documents);
        })
        .catch(error => {
            console.error('Failed to load KYC status:', error);
        });
}

// Helper functions for displaying data
function displayInvestmentPortfolio(investments) {
    const container = document.getElementById('investment-portfolio');
    if (!investments || investments.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-chart-pie"></i>
                <h3>No Investments Yet</h3>
                <p>Start building your investment portfolio today</p>
                <button class="btn btn-primary" onclick="showInvestmentModal()">
                    <i class="fas fa-plus"></i> Create Investment
                </button>
            </div>
        `;
        return;
    }
    
    // Display investments in grid
    const html = investments.map(investment => `
        <div class="investment-card">
            <div class="investment-header">
                <h3>${investment.product_name}</h3>
                <span class="badge badge-${investment.status}">${investment.status}</span>
            </div>
            <div class="investment-details">
                <div class="detail-item">
                    <label>Amount</label>
                    <span>${Utils.formatCurrency(investment.amount)}</span>
                </div>
                <div class="detail-item">
                    <label>Returns</label>
                    <span>${Utils.formatCurrency(investment.returns)}</span>
                </div>
                <div class="detail-item">
                    <label>Maturity Date</label>
                    <span>${Utils.formatDate(investment.maturity_date)}</span>
                </div>
            </div>
        </div>
    `).join('');
    
    container.innerHTML = `<div class="investments-grid">${html}</div>`;
}

function displayExchangeRates(rates) {
    const tbody = document.getElementById('rates-tbody');
    const html = rates.map(rate => `
        <tr>
            <td><strong>${rate.currency}</strong></td>
            <td>${rate.country}</td>
            <td>${Utils.formatCurrency(rate.buy, rate.currency)}</td>
            <td>${Utils.formatCurrency(rate.sell, rate.currency)}</td>
            <td>${Utils.formatCurrency(rate.mid, rate.currency)}</td>
            <td class="${rate.change.startsWith('+') ? 'positive' : 'negative'}">${rate.change}</td>
        </tr>
    `).join('');
    
    tbody.innerHTML = html;
}

function displayNotifications(notifications) {
    const container = document.getElementById('notifications-list');
    if (!notifications || notifications.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-bell"></i>
                <h3>No Notifications</h3>
                <p>You're all caught up!</p>
            </div>
        `;
        return;
    }
    
    const html = notifications.map(notification => `
        <div class="notification-item ${notification.read ? 'read' : 'unread'}">
            <div class="notification-icon">
                <i class="fas ${getNotificationIcon(notification.type)}"></i>
            </div>
            <div class="notification-content">
                <h4>${notification.title}</h4>
                <p>${notification.message}</p>
                <div class="notification-meta">
                    <span class="time">${Utils.formatTime(notification.created_at)}</span>
                    <span class="category">${notification.category}</span>
                </div>
            </div>
            <div class="notification-actions">
                <button class="btn-icon" onclick="markNotificationAsRead('${notification.id}')">
                    <i class="fas fa-check"></i>
                </button>
            </div>
        </div>
    `).join('');
    
    container.innerHTML = html;
}

function displayTransactions(transactions) {
    const tbody = document.getElementById('transactions-tbody');
    if (!transactions || transactions.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center">
                    <i class="fas fa-exchange-alt"></i>
                    <p>No transactions found</p>
                </td>
            </tr>
        `;
        return;
    }
    
    const html = transactions.map(transaction => `
        <tr>
            <td>${Utils.formatDate(transaction.created_at, 'datetime')}</td>
            <td>${transaction.description}</td>
            <td>${transaction.reference}</td>
            <td><span class="badge badge-${transaction.type}">${transaction.type}</span></td>
            <td>${Utils.maskAccount(transaction.account_number)}</td>
            <td class="amount-col ${transaction.type}">
                ${transaction.type === 'credit' ? '+' : '-'}${Utils.formatCurrency(transaction.amount)}
            </td>
            <td><span class="badge badge-${transaction.status}">${transaction.status}</span></td>
            <td>
                <button class="btn btn-sm btn-outline" onclick="showTransactionDetails('${transaction.id}')">
                    <i class="fas fa-eye"></i>
                </button>
            </td>
        </tr>
    `).join('');
    
    tbody.innerHTML = html;
}

function populateProfileForm(profile) {
    document.getElementById('first-name').value = profile.first_name || '';
    document.getElementById('last-name').value = profile.last_name || '';
    document.getElementById('email').value = profile.email || '';
    document.getElementById('phone').value = profile.phone || '';
    document.getElementById('date-of-birth').value = profile.date_of_birth || '';
    document.getElementById('gender').value = profile.gender || '';
    document.getElementById('nationality').value = profile.nationality || 'NG';
    document.getElementById('address').value = profile.address || '';
    
    // Set profile avatar
    if (profile.avatar) {
        document.getElementById('profile-avatar').src = profile.avatar;
    }
}

// Utility functions
function getNotificationIcon(type) {
    const icons = {
        'transaction': 'fa-exchange-alt',
        'security': 'fa-shield-alt',
        'system': 'fa-cog',
        'promotion': 'fa-gift',
        'alert': 'fa-exclamation-circle'
    };
    return icons[type] || 'fa-bell';
}

function updateNotificationStats(stats) {
    document.getElementById('unread-count').textContent = stats.unread || 0;
    document.getElementById('today-count').textContent = stats.today || 0;
    document.getElementById('week-count').textContent = stats.week || 0;
}

function updateTransactionStats(stats) {
    document.getElementById('total-transactions').textContent = stats.total || 0;
    document.getElementById('credit-total').textContent = Utils.formatCurrency(stats.credits || 0);
    document.getElementById('debit-total').textContent = Utils.formatCurrency(stats.debits || 0);
}

function saveNotificationPreference(preference, value) {
    // Save preference to API
    API.notification.updatePreferences({ [preference]: value })
        .then(() => {
            showToast('Preferences updated successfully', 'success');
        })
        .catch(error => {
            console.error('Failed to save preferences:', error);
            showToast('Failed to update preferences', 'error');
        });
}

// Export for use in modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { App, app };
}