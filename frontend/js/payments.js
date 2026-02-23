// Enhanced Payments Integration with Real Interswitch
class PaymentsService {
    constructor() {
        this.interswitch = new InterswitchPayment();
        this.paymentMethods = [
            {
                id: 'interswitch',
                name: 'Interswitch',
                logo: '/images/interswitch-logo.png',
                description: 'Secure payments with Interswitch',
                supports: ['card', 'bank_transfer', 'ussd', 'wallet']
            },
            {
                id: 'bank_transfer',
                name: 'Direct Bank Transfer',
                logo: '/images/bank-transfer.png',
                description: 'Transfer directly from your bank',
                supports: ['nibss', 'rtgs']
            },
            {
                id: 'mobile_money',
                name: 'Mobile Money',
                logo: '/images/mobile-money.png',
                description: 'Pay with your mobile wallet',
                supports: ['mtn', 'glo', 'airtel', '9mobile']
            }
        ];
    }
    
    // Initialize payment with Interswitch
    async initiatePayment(paymentData) {
        try {
            showLoading(true);
            
            // Validate payment data
            const validation = this.validatePaymentData(paymentData);
            if (!validation.isValid) {
                throw new Error(validation.error);
            }
            
            // Determine payment method
            if (paymentData.method === 'interswitch') {
                return await this.initiateInterswitchPayment(paymentData);
            } else if (paymentData.method === 'bank_transfer') {
                return await this.initiateBankTransfer(paymentData);
            } else if (paymentData.method === 'mobile_money') {
                return await this.initiateMobileMoney(paymentData);
            } else {
                throw new Error('Unsupported payment method');
            }
            
        } catch (error) {
            console.error('Payment initialization error:', error);
            showToast(error.message || 'Failed to initialize payment', 'error');
            throw error;
        } finally {
            showLoading(false);
        }
    }
    
    // Interswitch payment integration
    async initiateInterswitchPayment(paymentData) {
        // Prepare payment data for Interswitch
        const interswitchData = {
            amount: paymentData.amount,
            currency: paymentData.currency || 'NGN',
            customerEmail: paymentData.customerEmail,
            customerName: paymentData.customerName,
            customerPhone: paymentData.customerPhone,
            description: paymentData.description || 'Payment',
            itemId: paymentData.itemId || '1',
            channel: paymentData.channel || 'CARD' // CARD, BANK_TRANSFER, USSD, etc.
        };
        
        // Initialize payment with Interswitch
        const result = await this.interswitch.initializePayment(interswitchData);
        
        // Save payment record
        const paymentRecord = {
            reference: result.reference,
            amount: paymentData.amount,
            currency: paymentData.currency,
            method: 'interswitch',
            status: 'PENDING',
            description: paymentData.description,
            createdAt: new Date().toISOString()
        };
        
        Utils.setStorage(`payment_${result.reference}`, paymentRecord);
        
        return result;
    }
    
    // Bank transfer payment
    async initiateBankTransfer(paymentData) {
        // Generate transfer reference
        const reference = this.generateReference('BANK');
        
        // Save payment record
        const paymentRecord = {
            reference: reference,
            amount: paymentData.amount,
            currency: paymentData.currency,
            method: 'bank_transfer',
            status: 'PENDING',
            description: paymentData.description,
            bankDetails: paymentData.bankDetails,
            createdAt: new Date().toISOString()
        };
        
        Utils.setStorage(`payment_${reference}`, paymentRecord);
        
        // Return bank transfer details
        return {
            success: true,
            reference: reference,
            message: 'Bank transfer initiated',
            bankDetails: {
                accountName: 'AFRIBANK PLC',
                accountNumber: '0123456789',
                bankName: 'AfriBank',
                narration: `Payment ${reference}`
            }
        };
    }
    
    // Mobile money payment
    async initiateMobileMoney(paymentData) {
        // Generate reference
        const reference = this.generateReference('MOBILE');
        
        // Save payment record
        const paymentRecord = {
            reference: reference,
            amount: paymentData.amount,
            currency: paymentData.currency,
            method: 'mobile_money',
            status: 'PENDING',
            description: paymentData.description,
            provider: paymentData.provider,
            phoneNumber: paymentData.phoneNumber,
            createdAt: new Date().toISOString()
        };
        
        Utils.setStorage(`payment_${reference}`, paymentRecord);
        
        // Simulate mobile money payment
        setTimeout(() => {
            this.processMobileMoneyPayment(reference);
        }, 30000); // Process after 30 seconds
        
        return {
            success: true,
            reference: reference,
            message: 'Mobile money payment initiated',
            instructions: `Dial *170# and follow prompts. Reference: ${reference}`
        };
    }
    
    // Process mobile money payment (simulated)
    processMobileMoneyPayment(reference) {
        const payment = Utils.getStorage(`payment_${reference}`);
        if (payment && payment.status === 'PENDING') {
            payment.status = 'SUCCESS';
            payment.processedAt = new Date().toISOString();
            Utils.setStorage(`payment_${reference}`, payment);
            
            // Show success notification
            showToast('Mobile money payment successful!', 'success');
            
            // Trigger callback if exists
            if (window.paymentSuccessCallback) {
                window.paymentSuccessCallback({
                    reference: reference,
                    amount: payment.amount,
                    status: 'SUCCESS'
                });
            }
        }
    }
    
    // Handle payment callback
    handlePaymentCallback() {
        // Check if this is an Interswitch callback
        if (window.location.search.includes('txnref')) {
            this.interswitch.handleCallback();
        }
        
        // Handle other payment callbacks
        const urlParams = new URLSearchParams(window.location.search);
        const reference = urlParams.get('reference');
        const status = urlParams.get('status');
        
        if (reference && status) {
            this.updatePaymentStatus(reference, status);
        }
    }
    
    // Update payment status
    updatePaymentStatus(reference, status) {
        const payment = Utils.getStorage(`payment_${reference}`);
        if (payment) {
            payment.status = status.toUpperCase();
            payment.updatedAt = new Date().toISOString();
            
            if (status === 'SUCCESS') {
                payment.processedAt = new Date().toISOString();
            }
            
            Utils.setStorage(`payment_${reference}`, payment);
            
            // Show notification
            if (status === 'SUCCESS') {
                showToast('Payment successful!', 'success');
            } else if (status === 'FAILED') {
                showToast('Payment failed', 'error');
            }
        }
    }
    
    // Get payment methods
    getPaymentMethods() {
        return this.paymentMethods;
    }
    
    // Get payment history
    getPaymentHistory(filters = {}) {
        const payments = [];
        for (let i = 0; i < localStorage.length; i++) {
            const key = localStorage.key(i);
            if (key && key.startsWith('payment_')) {
                const payment = Utils.getStorage(key);
                if (payment) {
                    payments.push(payment);
                }
            }
        }
        
        // Apply filters
        let filtered = payments;
        
        if (filters.method) {
            filtered = filtered.filter(p => p.method === filters.method);
        }
        
        if (filters.status) {
            filtered = filtered.filter(p => p.status === filters.status);
        }
        
        if (filters.dateFrom) {
            filtered = filtered.filter(p => new Date(p.createdAt) >= new Date(filters.dateFrom));
        }
        
        if (filters.dateTo) {
            filtered = filtered.filter(p => new Date(p.createdAt) <= new Date(filters.dateTo));
        }
        
        // Sort by date (newest first)
        return filtered.sort((a, b) => new Date(b.createdAt) - new Date(a.createdAt));
    }
    
    // Validate payment data
    validatePaymentData(data) {
        const required = ['amount', 'customerEmail', 'customerName'];
        const missing = required.filter(field => !data[field]);
        
        if (missing.length > 0) {
            return {
                isValid: false,
                error: `Missing required fields: ${missing.join(', ')}`
            };
        }
        
        if (data.amount <= 0) {
            return {
                isValid: false,
                error: 'Amount must be greater than zero'
            };
        }
        
        if (!Utils.validateEmail(data.customerEmail)) {
            return {
                isValid: false,
                error: 'Invalid email address'
            };
        }
        
        return { isValid: true };
    }
    
    // Generate payment reference
    generateReference(prefix = 'PAY') {
        const timestamp = Date.now().toString();
        const random = Math.random().toString(36).substr(2, 9);
        return `${prefix}-${timestamp}-${random}`.toUpperCase();
    }
    
    // Format payment amount
    formatAmount(amount, currency = 'NGN') {
        return Utils.formatCurrency(amount, currency);
    }
    
    // Get payment status badge class
    getStatusBadgeClass(status) {
        const classes = {
            'PENDING': 'badge-warning',
            'SUCCESS': 'badge-success',
            'FAILED': 'badge-danger',
            'CANCELLED': 'badge-secondary'
        };
        return classes[status] || 'badge-secondary';
    }
    
    // Get payment method icon
    getMethodIcon(method) {
        const icons = {
            'interswitch': 'fas fa-credit-card',
            'bank_transfer': 'fas fa-university',
            'mobile_money': 'fas fa-mobile-alt'
        };
        return icons[method] || 'fas fa-money-bill';
    }
}

// Create global payments service instance
const paymentsService = new PaymentsService();

// Export for use in modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = PaymentsService;
}