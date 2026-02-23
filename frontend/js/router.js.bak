// Core Banking System - Router
class Router {
    constructor() {
        this.routes = new Map();
        this.currentRoute = '';
        this.middleware = [];
    }
    
    // Add route
    addRoute(path, handler, ...middleware) {
        this.routes.set(path, {
            handler,
            middleware: [...this.middleware, ...middleware]
        });
        return this;
    }
    
    // Add global middleware
    use(middleware) {
        this.middleware.push(middleware);
        return this;
    }
    
    // Navigate to route
    navigate(path) {
        window.location.hash = path;
    }
    
    // Handle route change
    async handleRoute() {
        const hash = window.location.hash.slice(1) || '/';
        const route = this.routes.get(hash) || this.routes.get('/404');
        
        if (!route) {
            this.navigate('/404');
            return;
        }
        
        // Execute middleware
        for (const middleware of route.middleware) {
            const result = await middleware();
            if (result === false) return; // Stop execution if middleware returns false
        }
        
        // Execute route handler
        try {
            await route.handler();
            this.currentRoute = hash;
        } catch (error) {
            console.error('Route handler error:', error);
            showToast('An error occurred while loading the page', 'error');
        }
    }
    
    // Start router
    start() {
        window.addEventListener('hashchange', () => this.handleRoute());
        window.addEventListener('load', () => this.handleRoute());
        this.handleRoute(); // Handle initial route
    }
}

// Create router instance
const router = new Router();

// Route middleware
const requireAuth = () => {
    return Auth.requireAuth();
};

const requireAdmin = () => {
    return Auth.requireRole('admin');
};

const requireCustomer = () => {
    return Auth.requireRole('customer');
};

// Route handlers
router
    // Public routes
    .addRoute('/', showHomePage)
    .addRoute('/login', showLoginPage)
    .addRoute('/register', showRegisterPage)
    .addRoute('/forgot-password', showForgotPasswordPage)
    .addRoute('/reset-password', showResetPasswordPage)
    .addRoute('/terms', showTermsPage)
    .addRoute('/privacy', showPrivacyPage)
    
    // Protected customer routes
    .addRoute('/dashboard', showDashboardPage, requireAuth)
    .addRoute('/accounts', showAccountsPage, requireAuth)
    .addRoute('/accounts/:id', showAccountDetailsPage, requireAuth)
    .addRoute('/transfers', showTransfersPage, requireAuth)
    .addRoute('/payments', showPaymentsPage, requireAuth)
    .addRoute('/loans', showLoansPage, requireAuth)
    .addRoute('/loans/:id', showLoanDetailsPage, requireAuth)
    .addRoute('/cards', showCardsPage, requireAuth)
    .addRoute('/cards/:id', showCardDetailsPage, requireAuth)
    .addRoute('/investments', showInvestmentsPage, requireAuth)
    .addRoute('/forex', showForexPage, requireAuth)
    .addRoute('/notifications', showNotificationsPage, requireAuth)
    .addRoute('/transactions', showTransactionsPage, requireAuth)
    .addRoute('/profile', showProfilePage, requireAuth)
    .addRoute('/settings', showSettingsPage, requireAuth)
    .addRoute('/kyc', showKYCPage, requireAuth)
    .addRoute('/beneficiaries', showBeneficiariesPage, requireAuth)
    .addRoute('/statements', showStatementsPage, requireAuth)
    .addRoute('/reports', showReportsPage, requireAuth)
    
    // Admin routes
    .addRoute('/admin', showAdminDashboardPage, requireAdmin)
    .addRoute('/admin/users', showAdminUsersPage, requireAdmin)
    .addRoute('/admin/transactions', showAdminTransactionsPage, requireAdmin)
    .addRoute('/admin/reports', showAdminReportsPage, requireAdmin)
    .addRoute('/admin/settings', showAdminSettingsPage, requireAdmin)
    
    // 404 route
    .addRoute('/404', showNotFoundPage);

// Page handlers
function showHomePage() {
    const content = `
        <div class="welcome-section text-center mb-5">
            <h1 class="display-4 mb-3">Welcome to AfriBank</h1>
            <p class="lead mb-4">Your trusted partner in digital banking and financial services across Africa</p>
            <div class="welcome-features">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="feature-card p-4">
                            <i class="fas fa-shield-alt fa-2x text-primary mb-3"></i>
                            <h5>Secure Banking</h5>
                            <p>Bank with confidence using our military-grade security</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="feature-card p-4">
                            <i class="fas fa-globe-africa fa-2x text-success mb-3"></i>
                            <h5>Global Access</h5>
                            <p>Bank anywhere, anytime across Africa and beyond</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="feature-card p-4">
                            <i class="fas fa-chart-line fa-2x text-info mb-3"></i>
                            <h5>Smart Investments</h5>
                            <p>Grow your wealth with our investment solutions</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-actions mt-4">
                ${Auth.isAuthenticated() 
                    ? `<a href="#/dashboard" class="btn btn-primary btn-lg">Go to Dashboard</a>`
                    : `<a href="#/register" class="btn btn-primary btn-lg">Get Started</a>
                       <a href="#/login" class="btn btn-outline btn-lg">Sign In</a>`
                }
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
}

function showDashboardPage() {
    const content = `
        <div class="dashboard-header">
            <h1>Dashboard</h1>
            <p>Welcome back, ${Auth.getUser()?.first_name || 'Customer'}</p>
        </div>
        
        <div class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Total Balance</div>
                        <div class="stat-value" id="total-balance">₦0.00</div>
                    </div>
                    <div class="stat-icon stat-icon-primary">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-arrow-up"></i>
                    <span>+2.5% from last month</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Recent Transactions</div>
                        <div class="stat-value" id="transaction-count">0</div>
                    </div>
                    <div class="stat-icon stat-icon-success">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                </div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-arrow-up"></i>
                    <span>12 new transactions</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Active Loans</div>
                        <div class="stat-value" id="loan-count">0</div>
                    </div>
                    <div class="stat-icon stat-icon-warning">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                </div>
                <div class="stat-trend">
                    <span>No active loans</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Investments</div>
                        <div class="stat-value" id="investment-value">₦0.00</div>
                    </div>
                    <div class="stat-icon stat-icon-info">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-arrow-up"></i>
                    <span>+5.2% returns</span>
                </div>
            </div>
        </div>
        
        <div class="dashboard-content">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Recent Transactions</h2>
                    <a href="#/transactions" class="btn btn-sm btn-outline">View All</a>
                </div>
                <div class="card-body">
                    <div id="recent-transactions">
                        <div class="loading-placeholder">
                            <i class="fas fa-spinner fa-spin"></i>
                            <p>Loading transactions...</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Quick Actions</h2>
                </div>
                <div class="card-body">
                    <div class="quick-actions">
                        <button class="btn btn-primary" onclick="navigateTo('/transfers')">
                            <i class="fas fa-exchange-alt"></i> Transfer Money
                        </button>
                        <button class="btn btn-secondary" onclick="navigateTo('/payments')">
                            <i class="fas fa-credit-card"></i> Pay Bills
                        </button>
                        <button class="btn btn-primary" onclick="navigateTo('/loans')">
                            <i class="fas fa-hand-holding-usd"></i> Apply for Loan
                        </button>
                        <button class="btn btn-secondary" onclick="navigateTo('/investments')">
                            <i class="fas fa-chart-line"></i> Invest
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
    loadDashboardData();
}

function showAccountsPage() {
    const content = `
        <div class="page-header">
            <h1>My Accounts</h1>
            <button class="btn btn-primary" onclick="showCreateAccountModal()">
                <i class="fas fa-plus"></i> Create Account
            </button>
        </div>
        
        <div id="accounts-list">
            <div class="loading-placeholder">
                <i class="fas fa-spinner fa-spin"></i>
                <p>Loading accounts...</p>
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
    loadAccounts();
}

function showTransfersPage() {
    const content = `
        <div class="page-header">
            <h1>Transfers</h1>
        </div>
        
        <div class="transfer-container">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Make a Transfer</h2>
                </div>
                <div class="card-body">
                    <form id="transfer-form">
                        <div class="form-group">
                            <label class="form-label">From Account</label>
                            <select id="from-account" class="form-control" required>
                                <option value="">Select account</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Transfer Type</label>
                            <select id="transfer-type" class="form-control" required>
                                <option value="internal">Within AfriBank</option>
                                <option value="interbank">Other Banks</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">To Account</label>
                            <input type="text" id="to-account" class="form-control" placeholder="Account number" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Beneficiary Name</label>
                            <input type="text" id="beneficiary-name" class="form-control" required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Amount</label>
                                <input type="number" id="amount" class="form-control" placeholder="0.00" min="0" step="0.01" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Currency</label>
                                <select id="currency" class="form-control">
                                    <option value="NGN">NGN</option>
                                    <option value="USD">USD</option>
                                    <option value="EUR">EUR</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea id="description" class="form-control" rows="3"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Transaction PIN</label>
                            <input type="password" id="transaction-pin" class="form-control" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-exchange-alt"></i> Transfer Now
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Recent Transfers</h2>
                    <a href="#/transactions" class="btn btn-sm btn-outline">View All</a>
                </div>
                <div class="card-body">
                    <div id="recent-transfers">
                        <div class="loading-placeholder">
                            <i class="fas fa-spinner fa-spin"></i>
                            <p>Loading transfers...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
    setupTransferForm();
    loadRecentTransfers();
}

function showPaymentsPage() {
    const content = `
        <div class="page-header">
            <h1>Bill Payments</h1>
        </div>
        
        <div class="payments-container">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Quick Payments</h2>
                </div>
                <div class="card-body">
                    <div class="quick-payments">
                        <button class="payment-option" onclick="showAirtimeModal()">
                            <i class="fas fa-mobile-alt"></i>
                            <span>Airtime</span>
                        </button>
                        <button class="payment-option" onclick="showDataModal()">
                            <i class="fas fa-wifi"></i>
                            <span>Data</span>
                        </button>
                        <button class="payment-option" onclick="showElectricityModal()">
                            <i class="fas fa-bolt"></i>
                            <span>Electricity</span>
                        </button>
                        <button class="payment-option" onclick="showTVModal()">
                            <i class="fas fa-tv"></i>
                            <span>TV Subscription</span>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Bill Payment</h2>
                </div>
                <div class="card-body">
                    <form id="bill-payment-form">
                        <div class="form-group">
                            <label class="form-label">Bill Category</label>
                            <select id="bill-category" class="form-control" required>
                                <option value="">Select category</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Service Provider</label>
                            <select id="service-provider" class="form-control" required>
                                <option value="">Select provider</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Account/Bill Number</label>
                            <input type="text" id="bill-number" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Amount</label>
                            <input type="number" id="bill-amount" class="form-control" placeholder="0.00" min="0" step="0.01" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">From Account</label>
                            <select id="payment-account" class="form-control" required>
                                <option value="">Select account</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-credit-card"></i> Pay Bill
                        </button>
                    </form>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
    setupPaymentForm();
    loadBillCategories();
}

// Additional page handlers would continue here...
// For brevity, I'll create a few more key pages

function showLoansPage() {
    const content = `
        <div class="page-header">
            <h1>Loans</h1>
            <button class="btn btn-primary" onclick="showLoanApplicationModal()">
                <i class="fas fa-file-invoice"></i> Apply for Loan
            </button>
        </div>
        
        <div class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Total Loans</div>
                        <div class="stat-value" id="total-loans">₦0.00</div>
                    </div>
                    <div class="stat-icon stat-icon-primary">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Active Loans</div>
                        <div class="stat-value" id="active-loans">0</div>
                    </div>
                    <div class="stat-icon stat-icon-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">My Loans</h2>
            </div>
            <div class="card-body">
                <div id="loans-list">
                    <div class="loading-placeholder">
                        <i class="fas fa-spinner fa-spin"></i>
                        <p>Loading loans...</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Loan Products</h2>
            </div>
            <div class="card-body">
                <div id="loan-products">
                    <div class="loading-placeholder">
                        <i class="fas fa-spinner fa-spin"></i>
                        <p>Loading loan products...</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
    loadLoans();
    loadLoanProducts();
}

function showCardsPage() {
    const content = `
        <div class="page-header">
            <h1>My Cards</h1>
            <button class="btn btn-primary" onclick="showCardRequestModal()">
                <i class="fas fa-credit-card"></i> Request New Card
            </button>
        </div>
        
        <div id="cards-list">
            <div class="loading-placeholder">
                <i class="fas fa-spinner fa-spin"></i>
                <p>Loading cards...</p>
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
    loadCards();
}

function showInvestmentsPage() {
    const content = `
        <div class="page-header">
            <h1>Investments</h1>
        </div>
        
        <div class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Portfolio Value</div>
                        <div class="stat-value" id="portfolio-value">₦0.00</div>
                    </div>
                    <div class="stat-icon stat-icon-primary">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Total Returns</div>
                        <div class="stat-value" id="total-returns">₦0.00</div>
                    </div>
                    <div class="stat-icon stat-icon-success">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Investment Products</h2>
            </div>
            <div class="card-body">
                <div id="investment-products">
                    <div class="loading-placeholder">
                        <i class="fas fa-spinner fa-spin"></i>
                        <p>Loading investment products...</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">My Investments</h2>
            </div>
            <div class="card-body">
                <div id="my-investments">
                    <div class="loading-placeholder">
                        <i class="fas fa-spinner fa-spin"></i>
                        <p>Loading investments...</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
    loadInvestments();
}

function showNotificationsPage() {
    const content = `
        <div class="page-header">
            <h1>Notifications</h1>
            <button class="btn btn-outline" onclick="markAllNotificationsAsRead()">
                <i class="fas fa-check-double"></i> Mark All as Read
            </button>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div id="notifications-list">
                    <div class="loading-placeholder">
                        <i class="fas fa-spinner fa-spin"></i>
                        <p>Loading notifications...</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
    loadNotifications();
}

function showProfilePage() {
    const content = `
        <div class="page-header">
            <h1>My Profile</h1>
        </div>
        
        <div class="profile-container">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Personal Information</h2>
                </div>
                <div class="card-body">
                    <form id="profile-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">First Name</label>
                                <input type="text" id="first-name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Last Name</label>
                                <input type="text" id="last-name" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" id="email" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" id="phone" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" id="date-of-birth" class="form-control" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Profile
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Security Settings</h2>
                </div>
                <div class="card-body">
                    <button class="btn btn-outline" onclick="showChangePasswordModal()">
                        <i class="fas fa-key"></i> Change Password
                    </button>
                    <button class="btn btn-outline" onclick="showTransactionPinModal()">
                        <i class="fas fa-lock"></i> Set Transaction PIN
                    </button>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
    loadProfile();
    setupProfileForm();
}

// Admin pages
function showAdminDashboardPage() {
    const content = `
        <div class="page-header">
            <h1>Admin Dashboard</h1>
        </div>
        
        <div class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Total Users</div>
                        <div class="stat-value" id="total-users">0</div>
                    </div>
                    <div class="stat-icon stat-icon-primary">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Total Transactions</div>
                        <div class="stat-value" id="total-transactions">0</div>
                    </div>
                    <div class="stat-icon stat-icon-success">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Pending Approvals</div>
                        <div class="stat-value" id="pending-approvals">0</div>
                    </div>
                    <div class="stat-icon stat-icon-warning">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="admin-dashboard">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Recent Activity</h2>
                </div>
                <div class="card-body">
                    <div id="admin-activity">
                        <div class="loading-placeholder">
                            <i class="fas fa-spinner fa-spin"></i>
                            <p>Loading activity...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
    loadAdminDashboard();
}

// Error pages
function showNotFoundPage() {
    const content = `
        <div class="error-page">
            <div class="error-content">
                <i class="fas fa-exclamation-triangle"></i>
                <h1>404</h1>
                <h2>Page Not Found</h2>
                <p>The page you're looking for doesn't exist or has been moved.</p>
                <button class="btn btn-primary" onclick="navigateTo('/')">
                    <i class="fas fa-home"></i> Go Home
                </button>
            </div>
        </div>
    `;

    document.getElementById('content-container').innerHTML = content;
}

// Login and Register Pages
function showLoginPage() {
    const content = `
        <div class="centered-form">
            <div class="form-container">
                <div class="form-header">
                    <div class="logo text-center mb-4">
                        <i class="fas fa-building fa-3x text-primary mb-3"></i>
                        <h2>Welcome Back</h2>
                        <p>Sign in to your AfriBank account</p>
                    </div>
                </div>
                
                <form id="login-form" class="form-body">
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                        <div class="form-text text-right mt-1">
                            <a href="#/forgot-password" class="text-small" style="color: var(--primary); font-size: 0.8rem;">Forgot Password?</a>
                        </div>
                    </div>
                    
                    <div class="form-check mb-4">
                        <input type="checkbox" id="remember" name="remember" class="form-check-input">
                        <label for="remember" class="form-check-label">Remember me</label>
                    </div>
                    
                    <div class="form-buttons">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-sign-in-alt mr-2"></i> Sign In
                        </button>
                        
                        <button type="button" class="btn-secondary" onclick="navigateTo('/register')">
                            <i class="fas fa-user-plus mr-2"></i> Create Account
                        </button>
                    </div>
                </form>
                
                <div class="form-footer">
                    <p>Don't have an account? <a href="#/register">Sign up here</a></p>
                    <p><a href="#/">Back to Home</a></p>
                </div>
            </div>
        </div>
    `;

    document.getElementById('content-container').innerHTML = content;
    
    // Add login form submission handler
    document.getElementById('login-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const credentials = Object.fromEntries(formData);
        
        try {
            showLoading(true);
            const response = await API.auth.login(credentials);
            
            if (response.success) {
                Auth.setToken(response.token);
                Auth.setUser(response.user);
                
                showToast('Login successful!', 'success');
                
                // Redirect to dashboard after a short delay
                setTimeout(() => {
                    navigateTo('/dashboard');
                }, 1500);
            } else {
                showToast(response.message || 'Login failed', 'error');
            }
        } catch (error) {
            showToast(error.message || 'An error occurred during login', 'error');
        } finally {
            showLoading(false);
        }
    });
}

function showRegisterPage() {
    const content = `
        <div class="centered-form">
            <div class="form-container">
                <div class="form-header">
                    <div class="logo text-center mb-4">
                        <i class="fas fa-user-plus fa-3x text-success mb-3"></i>
                        <h2>Create Account</h2>
                        <p>Join AfriBank today and start banking with us</p>
                    </div>
                </div>
                
                <form id="register-form" class="form-body">
                    <div class="form-row" style="display: flex; gap: 1rem;">
                        <div class="form-group" style="flex: 1;">
                            <label for="first-name" class="form-label">First Name</label>
                            <input type="text" id="first-name" name="first_name" class="form-control" placeholder="Enter first name" required>
                        </div>
                        
                        <div class="form-group" style="flex: 1;">
                            <label for="last-name" class="form-label">Last Name</label>
                            <input type="text" id="last-name" name="last_name" class="form-control" placeholder="Enter last name" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-control" placeholder="Enter phone number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Create a strong password" required minlength="8">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm-password" class="form-label">Confirm Password</label>
                        <input type="password" id="confirm-password" name="confirm_password" class="form-control" placeholder="Confirm your password" required>
                    </div>
                    
                    <div class="form-check mb-4">
                        <input type="checkbox" id="terms" name="terms" class="form-check-input" required>
                        <label for="terms" class="form-check-label">I agree to the <a href="#/terms">Terms of Service</a> and <a href="#/privacy">Privacy Policy</a></label>
                    </div>
                    
                    <div class="form-check mb-4">
                        <input type="checkbox" id="marketing" name="marketing" class="form-check-input">
                        <label for="marketing" class="form-check-label">Subscribe to marketing emails and offers</label>
                    </div>
                    
                    <div class="form-buttons">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-user-plus mr-2"></i> Create Account
                        </button>
                        
                        <button type="button" class="btn-secondary" onclick="navigateTo('/login')">
                            <i class="fas fa-sign-in-alt mr-2"></i> Already have an account?
                        </button>
                    </div>
                </form>
                
                <div class="form-footer">
                    <p>Already have an account? <a href="#/login">Sign in here</a></p>
                    <p><a href="#/">Back to Home</a></p>
                </div>
            </div>
        </div>
    `;

    document.getElementById('content-container').innerHTML = content;
    
    // Add register form submission handler
    document.getElementById('register-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(this);
        const userData = Object.fromEntries(formData);
        
        // Validate passwords match
        if (userData.password !== userData.confirm_password) {
            showToast('Passwords do not match', 'error');
            return;
        }
        
        // Remove confirm_password from data
        delete userData.confirm_password;
        
        try {
            showLoading(true);
            const response = await API.auth.register(userData);
            
            if (response.success) {
                showToast('Registration successful! Please check your email to verify your account.', 'success');
                
                // Redirect to login after a short delay
                setTimeout(() => {
                    navigateTo('/login');
                }, 3000);
            } else {
                showToast(response.message || 'Registration failed', 'error');
            }
        } catch (error) {
            showToast(error.message || 'An error occurred during registration', 'error');
        } finally {
            showLoading(false);
        }
    });
    
    // Add real-time password confirmation validation
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm-password');
    
    confirmPasswordInput.addEventListener('input', function() {
        if (passwordInput.value !== confirmPasswordInput.value) {
            confirmPasswordInput.style.borderColor = 'var(--danger)';
        } else {
            confirmPasswordInput.style.borderColor = 'var(--lighter-gray)';
        }
    });
}

// Helper functions for pages
function loadDashboardData() {
    // Load dashboard statistics
    API.reporting.getDashboardStats()
        .then(data => {
            document.getElementById('total-balance').textContent = Utils.formatCurrency(data.total_balance);
            document.getElementById('transaction-count').textContent = data.transaction_count;
            document.getElementById('loan-count').textContent = data.active_loans;
            document.getElementById('investment-value').textContent = Utils.formatCurrency(data.investment_value);
        })
        .catch(error => {
            console.error('Failed to load dashboard data:', error);
        });
    
    // Load recent transactions
    API.transaction.getTransactions({ limit: 5 })
        .then(data => {
            displayRecentTransactions(data.transactions);
        })
        .catch(error => {
            console.error('Failed to load recent transactions:', error);
        });
}

function loadAccounts() {
    API.account.getAccounts()
        .then(data => {
            displayAccounts(data.accounts);
        })
        .catch(error => {
            console.error('Failed to load accounts:', error);
            document.getElementById('accounts-list').innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    Failed to load accounts: ${error.message}
                </div>
            `;
        });
}

// Additional helper functions would be implemented here...

// Start the router
function startRouter() {
    // Initialize the router
    router.start();
    
    // Add event listeners to navigation links
    document.addEventListener('click', handleNavClick);
}

// Handle navigation clicks
function handleNavClick(e) {
    const navLink = e.target.closest('.nav-link');
    if (navLink) {
        e.preventDefault();
        const href = navLink.getAttribute('href');
        if (href) {
            window.location.hash = href;
            
            // Update active state
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
            });
            navLink.classList.add('active');
        }
    }
}

// Export for use in modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { Router, router, startRouter, handleNavClick };
}