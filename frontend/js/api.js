// Core Banking System - API Client
class ApiClient {
    constructor() {
        this.baseURL = CONFIG.API_BASE_URL;
        this.timeout = CONFIG.API_TIMEOUT;
    }
    
    // Get authentication headers
    getAuthHeaders() {
        const token = Utils.getStorage(CONFIG.TOKEN_KEY);
        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        };
        
        if (token) {
            headers['Authorization'] = `Bearer ${token}`;
        }
        
        return headers;
    }
    
    // Make HTTP request
    async request(endpoint, options = {}) {
        const url = `${this.baseURL}${endpoint}`;
        const config = {
            method: options.method || 'GET',
            headers: {
                ...this.getAuthHeaders(),
                ...options.headers
            },
            ...options
        };
        
        // Add timeout
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), this.timeout);
        config.signal = controller.signal;
        
        try {
            const response = await fetch(url, config);
            clearTimeout(timeoutId);
            
            // Handle authentication errors
            if (response.status === 401) {
                Auth.logout();
                window.location.hash = '#/login';
                throw new Error('Authentication required');
            }
            
            // Handle server errors
            if (!response.ok) {
                const errorData = await response.json().catch(() => ({}));
                throw new Error(errorData.message || `HTTP ${response.status}: ${response.statusText}`);
            }
            
            // Return JSON for non-204 responses
            if (response.status !== 204) {
                return await response.json();
            }
            
            return { success: true };
        } catch (error) {
            if (error.name === 'AbortError') {
                throw new Error('Request timeout');
            }
            throw error;
        }
    }
    
    // GET request
    async get(endpoint, params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const url = queryString ? `${endpoint}?${queryString}` : endpoint;
        return this.request(url, { method: 'GET' });
    }
    
    // POST request
    async post(endpoint, data = {}) {
        return this.request(endpoint, {
            method: 'POST',
            body: JSON.stringify(data)
        });
    }
    
    // PUT request
    async put(endpoint, data = {}) {
        return this.request(endpoint, {
            method: 'PUT',
            body: JSON.stringify(data)
        });
    }
    
    // PATCH request
    async patch(endpoint, data = {}) {
        return this.request(endpoint, {
            method: 'PATCH',
            body: JSON.stringify(data)
        });
    }
    
    // DELETE request
    async delete(endpoint) {
        return this.request(endpoint, { method: 'DELETE' });
    }
    
    // Upload file
    async upload(endpoint, formData) {
        const headers = this.getAuthHeaders();
        delete headers['Content-Type']; // Let browser set multipart boundary
        
        return this.request(endpoint, {
            method: 'POST',
            body: formData,
            headers
        });
    }
}

// Service-specific API clients
class AuthAPI extends ApiClient {
    async login(credentials) {
        return this.post(CONFIG.SERVICES.AUTH + '/login', credentials);
    }
    
    async register(userData) {
        return this.post(CONFIG.SERVICES.AUTH + '/register', userData);
    }
    
    async logout() {
        return this.post(CONFIG.SERVICES.AUTH + '/logout');
    }
    
    async refreshToken() {
        const refreshToken = Utils.getStorage(CONFIG.REFRESH_TOKEN_KEY);
        return this.post(CONFIG.SERVICES.AUTH + '/refresh', { refresh_token: refreshToken });
    }
    
    async forgotPassword(email) {
        return this.post(CONFIG.SERVICES.AUTH + '/forgot-password', { email });
    }
    
    async resetPassword(data) {
        return this.post(CONFIG.SERVICES.AUTH + '/reset-password', data);
    }
    
    async verifyEmail(token) {
        return this.post(CONFIG.SERVICES.AUTH + '/verify-email', { token });
    }
    
    async changePassword(data) {
        return this.post(CONFIG.SERVICES.AUTH + '/change-password', data);
    }
}

class CustomerAPI extends ApiClient {
    async getProfile() {
        return this.get(CONFIG.SERVICES.CUSTOMER + '/profile');
    }
    
    async updateProfile(data) {
        return this.put(CONFIG.SERVICES.CUSTOMER + '/profile', data);
    }
    
    async getKYCStatus() {
        return this.get(CONFIG.SERVICES.CUSTOMER + '/kyc/status');
    }
    
    async submitKYC(data) {
        const formData = new FormData();
        Object.keys(data).forEach(key => {
            if (data[key] instanceof File) {
                formData.append(key, data[key]);
            } else {
                formData.append(key, data[key]);
            }
        });
        return this.upload(CONFIG.SERVICES.CUSTOMER + '/kyc', formData);
    }
    
    async getBeneficiaries() {
        return this.get(CONFIG.SERVICES.CUSTOMER + '/beneficiaries');
    }
    
    async addBeneficiary(data) {
        return this.post(CONFIG.SERVICES.CUSTOMER + '/beneficiaries', data);
    }
    
    async updateBeneficiary(id, data) {
        return this.put(`${CONFIG.SERVICES.CUSTOMER}/beneficiaries/${id}`, data);
    }
    
    async deleteBeneficiary(id) {
        return this.delete(`${CONFIG.SERVICES.CUSTOMER}/beneficiaries/${id}`);
    }
}

class AccountAPI extends ApiClient {
    async getAccounts() {
        return this.get(CONFIG.SERVICES.ACCOUNT + '/list');
    }
    
    async getAccount(id) {
        return this.get(`${CONFIG.SERVICES.ACCOUNT}/${id}`);
    }
    
    async createAccount(data) {
        return this.post(CONFIG.SERVICES.ACCOUNT + '/create', data);
    }
    
    async getBalance(accountId) {
        return this.get(`${CONFIG.SERVICES.ACCOUNT}/${accountId}/balance`);
    }
    
    async getStatement(accountId, params = {}) {
        return this.get(`${CONFIG.SERVICES.ACCOUNT}/${accountId}/statement`, params);
    }
    
    async freezeAccount(accountId) {
        return this.post(`${CONFIG.SERVICES.ACCOUNT}/${accountId}/freeze`);
    }
    
    async unfreezeAccount(accountId) {
        return this.post(`${CONFIG.SERVICES.ACCOUNT}/${accountId}/unfreeze`);
    }
}

class TransactionAPI extends ApiClient {
    async getTransactions(params = {}) {
        return this.get(CONFIG.SERVICES.TRANSACTION + '/list', params);
    }
    
    async getTransaction(id) {
        return this.get(`${CONFIG.SERVICES.TRANSACTION}/${id}`);
    }
    
    async transfer(data) {
        return this.post(CONFIG.SERVICES.TRANSACTION + '/transfer', data);
    }
    
    async internalTransfer(data) {
        return this.post(CONFIG.SERVICES.TRANSACTION + '/internal-transfer', data);
    }
    
    async interbankTransfer(data) {
        return this.post(CONFIG.SERVICES.TRANSACTION + '/interbank-transfer', data);
    }
    
    async scheduleTransfer(data) {
        return this.post(CONFIG.SERVICES.TRANSACTION + '/schedule', data);
    }
    
    async getRecurringPayments() {
        return this.get(CONFIG.SERVICES.TRANSACTION + '/recurring');
    }
    
    async createRecurringPayment(data) {
        return this.post(CONFIG.SERVICES.TRANSACTION + '/recurring', data);
    }
    
    async cancelRecurringPayment(id) {
        return this.delete(`${CONFIG.SERVICES.TRANSACTION}/recurring/${id}`);
    }
}

class PaymentAPI extends ApiClient {
    async getBillers() {
        return this.get(CONFIG.SERVICES.PAYMENT + '/billers');
    }
    
    async getBillerCategories() {
        return this.get(CONFIG.SERVICES.PAYMENT + '/biller-categories');
    }
    
    async validateBillPayment(data) {
        return this.post(CONFIG.SERVICES.PAYMENT + '/validate-bill', data);
    }
    
    async payBill(data) {
        return this.post(CONFIG.SERVICES.PAYMENT + '/pay-bill', data);
    }
    
    async buyAirtime(data) {
        return this.post(CONFIG.SERVICES.PAYMENT + '/airtime', data);
    }
    
    async buyData(data) {
        return this.post(CONFIG.SERVICES.PAYMENT + '/data', data);
    }
    
    async getPaymentHistory(params = {}) {
        return this.get(CONFIG.SERVICES.PAYMENT + '/history', params);
    }
}

class LoanAPI extends ApiClient {
    async getLoanProducts() {
        return this.get(CONFIG.SERVICES.LOAN + '/products');
    }
    
    async getLoans() {
        return this.get(CONFIG.SERVICES.LOAN + '/list');
    }
    
    async getLoan(id) {
        return this.get(`${CONFIG.SERVICES.LOAN}/${id}`);
    }
    
    async applyForLoan(data) {
        return this.post(CONFIG.SERVICES.LOAN + '/apply', data);
    }
    
    async getLoanSchedule(loanId) {
        return this.get(`${CONFIG.SERVICES.LOAN}/${loanId}/schedule`);
    }
    
    async makeRepayment(data) {
        return this.post(CONFIG.SERVICES.LOAN + '/repayment', data);
    }
    
    async getRepaymentHistory(loanId) {
        return this.get(`${CONFIG.SERVICES.LOAN}/${loanId}/repayments`);
    }
}

class CardAPI extends ApiClient {
    async getCards() {
        return this.get(CONFIG.SERVICES.CARD + '/list');
    }
    
    async getCard(id) {
        return this.get(`${CONFIG.SERVICES.CARD}/${id}`);
    }
    
    async requestCard(data) {
        return this.post(CONFIG.SERVICES.CARD + '/request', data);
    }
    
    async activateCard(cardId, data) {
        return this.post(`${CONFIG.SERVICES.CARD}/${cardId}/activate`, data);
    }
    
    async blockCard(cardId) {
        return this.post(`${CONFIG.SERVICES.CARD}/${cardId}/block`);
    }
    
    async unblockCard(cardId) {
        return this.post(`${CONFIG.SERVICES.CARD}/${cardId}/unblock`);
    }
    
    async setCardLimit(cardId, data) {
        return this.post(`${CONFIG.SERVICES.CARD}/${cardId}/limit`, data);
    }
    
    async getCardTransactions(cardId, params = {}) {
        return this.get(`${CONFIG.SERVICES.CARD}/${cardId}/transactions`, params);
    }
}

class NotificationAPI extends ApiClient {
    async getNotifications(params = {}) {
        return this.get(CONFIG.SERVICES.NOTIFICATION + '/list', params);
    }
    
    async markAsRead(id) {
        return this.put(`${CONFIG.SERVICES.NOTIFICATION}/${id}/read`);
    }
    
    async markAllAsRead() {
        return this.put(CONFIG.SERVICES.NOTIFICATION + '/read-all');
    }
    
    async getUnreadCount() {
        return this.get(CONFIG.SERVICES.NOTIFICATION + '/unread-count');
    }
    
    async updatePreferences(data) {
        return this.put(CONFIG.SERVICES.NOTIFICATION + '/preferences', data);
    }
}

class InvestmentAPI extends ApiClient {
    async getInvestmentProducts() {
        return this.get(CONFIG.SERVICES.INVESTMENT + '/products');
    }
    
    async getInvestments() {
        return this.get(CONFIG.SERVICES.INVESTMENT + '/list');
    }
    
    async getInvestment(id) {
        return this.get(`${CONFIG.SERVICES.INVESTMENT}/${id}`);
    }
    
    async createInvestment(data) {
        return this.post(CONFIG.SERVICES.INVESTMENT + '/create', data);
    }
    
    async getPortfolio() {
        return this.get(CONFIG.SERVICES.INVESTMENT + '/portfolio');
    }
    
    async getFixedDeposits() {
        return this.get(CONFIG.SERVICES.INVESTMENT + '/fixed-deposits');
    }
    
    async createFixedDeposit(data) {
        return this.post(CONFIG.SERVICES.INVESTMENT + '/fixed-deposit', data);
    }
}

class ReportingAPI extends ApiClient {
    async getDashboardStats() {
        return this.get(CONFIG.SERVICES.REPORTING + '/dashboard');
    }
    
    async getTransactionReport(params = {}) {
        return this.get(CONFIG.SERVICES.REPORTING + '/transactions', params);
    }
    
    async getFinancialReport(params = {}) {
        return this.get(CONFIG.SERVICES.REPORTING + '/financial', params);
    }
    
    async exportReport(type, params = {}) {
        return this.get(`${CONFIG.SERVICES.REPORTING}/export/${type}`, params);
    }
    
    async getSpendingInsights(params = {}) {
        return this.get(CONFIG.SERVICES.REPORTING + '/spending-insights', params);
    }
    
    async getBudgetAnalysis(params = {}) {
        return this.get(CONFIG.SERVICES.REPORTING + '/budget-analysis', params);
    }
}

// Export API instances
const API = {
    auth: new AuthAPI(),
    customer: new CustomerAPI(),
    account: new AccountAPI(),
    transaction: new TransactionAPI(),
    payment: new PaymentAPI(),
    loan: new LoanAPI(),
    card: new CardAPI(),
    notification: new NotificationAPI(),
    investment: new InvestmentAPI(),
    reporting: new ReportingAPI()
};

// Export for use in modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { ApiClient, API };
}