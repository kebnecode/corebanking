// Enhanced Interswitch Payment Integration
class InterswitchPayment {
    constructor() {
        // Interswitch WebPay configuration
        this.config = {
            merchantId: 'YOUR_MERCHANT_ID', // Replace with actual merchant ID
            serviceId: 'YOUR_SERVICE_ID',   // Replace with actual service ID
            apiKey: 'YOUR_API_KEY',         // Replace with actual API key
            apiToken: 'YOUR_API_TOKEN',     // Replace with actual API token
            baseUrl: 'https://webpay.interswitchng.com', // Production URL
            // baseUrl: 'https://sandbox.interswitchng.com', // Sandbox URL for testing
            redirectUrl: `${window.location.origin}/payment/callback`,
            gatewayUrl: 'https://webpay.interswitchng.com/collections/w/pay',
            currency: 'NGN',
            country: 'NG'
        };
        
        // Payment channels
        this.channels = {
            CARD: 'CARD',
            BANK_TRANSFER: 'BANK_TRANSFER',
            USSD: 'USSD',
            QR: 'QR',
            WALLET: 'WALLET'
        };
        
        // Transaction status
        this.status = {
            PENDING: 'PENDING',
            SUCCESS: 'SUCCESS',
            FAILED: 'FAILED',
            CANCELLED: 'CANCELLED'
        };
    }
    
    // Initialize payment transaction
    async initializePayment(paymentData) {
        try {
            showLoading(true);
            
            // Validate payment data
            const validation = this.validatePaymentData(paymentData);
            if (!validation.isValid) {
                throw new Error(validation.error);
            }
            
            // Generate transaction reference
            const transactionRef = this.generateTransactionRef();
            
            // Prepare payment payload
            const payload = {
                merchant_id: this.config.merchantId,
                service_id: this.config.serviceId,
                transaction_reference: transactionRef,
                amount: Math.round(paymentData.amount * 100), // Convert to kobo
                currency: paymentData.currency || this.config.currency,
                customer_email: paymentData.customerEmail,
                customer_name: paymentData.customerName,
                customer_phone: paymentData.customerPhone,
                redirect_url: this.config.redirectUrl,
                payment_item_id: paymentData.itemId || '1',
                payment_item_name: paymentData.description || 'Payment',
                site_redirect_url: this.config.redirectUrl,
                pay_item_id: paymentData.itemId || '1',
                pay_item_name: paymentData.description || 'Payment',
                txn_ref: transactionRef,
                amount_in_kobo: Math.round(paymentData.amount * 100)
            };
            
            // Save transaction to local storage for reference
            const transaction = {
                reference: transactionRef,
                amount: paymentData.amount,
                currency: paymentData.currency,
                description: paymentData.description,
                customerEmail: paymentData.customerEmail,
                status: this.status.PENDING,
                createdAt: new Date().toISOString()
            };
            
            Utils.setStorage(`interswitch_transaction_${transactionRef}`, transaction);
            
            // Redirect to Interswitch payment page
            this.redirectToPaymentGateway(payload);
            
            return {
                success: true,
                reference: transactionRef,
                message: 'Redirecting to payment gateway...'
            };
            
        } catch (error) {
            console.error('Payment initialization error:', error);
            showToast(error.message || 'Failed to initialize payment', 'error');
            throw error;
        } finally {
            showLoading(false);
        }
    }
    
    // Redirect to Interswitch payment gateway
    redirectToPaymentGateway(payload) {
        // Create form and submit to Interswitch
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = this.config.gatewayUrl;
        form.style.display = 'none';
        
        // Add required fields
        Object.keys(payload).forEach(key => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = payload[key];
            form.appendChild(input);
        });
        
        // Add hash for security (simplified - in production use proper HMAC)
        const hashString = `${payload.txn_ref}${payload.amount_in_kobo}${payload.redirect_url}${this.config.merchantId}`;
        const hash = this.generateHash(hashString);
        
        const hashInput = document.createElement('input');
        hashInput.type = 'hidden';
        hashInput.name = 'hash';
        hashInput.value = hash;
        form.appendChild(hashInput);
        
        document.body.appendChild(form);
        form.submit();
    }
    
    // Handle payment callback
    handleCallback() {
        const urlParams = new URLSearchParams(window.location.search);
        const transactionRef = urlParams.get('txnref');
        const payRef = urlParams.get('payRef');
        const retRef = urlParams.get('retRef');
        const cardNum = urlParams.get('cardNum');
        const mac = urlParams.get('mac');
        
        if (!transactionRef) {
            showToast('Invalid payment callback', 'error');
            return;
        }
        
        // Verify transaction
        this.verifyTransaction(transactionRef, payRef, mac)
            .then(result => {
                if (result.success) {
                    showToast('Payment successful!', 'success');
                    // Update transaction status
                    this.updateTransactionStatus(transactionRef, this.status.SUCCESS, payRef);
                    // Trigger success callback
                    if (window.paymentSuccessCallback) {
                        window.paymentSuccessCallback(result);
                    }
                } else {
                    showToast('Payment verification failed', 'error');
                    this.updateTransactionStatus(transactionRef, this.status.FAILED);
                    if (window.paymentFailedCallback) {
                        window.paymentFailedCallback(result);
                    }
                }
            })
            .catch(error => {
                console.error('Callback verification error:', error);
                showToast('Payment verification error', 'error');
                this.updateTransactionStatus(transactionRef, this.status.FAILED);
            });
    }
    
    // Verify transaction with Interswitch
    async verifyTransaction(transactionRef, payRef, mac) {
        try {
            // In production, call Interswitch verification API
            // This is a simplified verification for demonstration
            
            // Verify MAC (Message Authentication Code)
            const expectedMac = this.generateHash(`${transactionRef}${payRef}${this.config.merchantId}`);
            
            if (mac !== expectedMac) {
                throw new Error('Invalid transaction verification');
            }
            
            // Get transaction details from local storage
            const transaction = Utils.getStorage(`interswitch_transaction_${transactionRef}`);
            if (!transaction) {
                throw new Error('Transaction not found');
            }
            
            // In real implementation, you would call Interswitch API to verify
            // const response = await fetch(`${this.config.baseUrl}/api/v2/verify`, {
            //     method: 'POST',
            //     headers: {
            //         'Authorization': `Bearer ${this.config.apiToken}`,
            //         'Content-Type': 'application/json'
            //     },
            //     body: JSON.stringify({
            //         transaction_reference: transactionRef,
            //         payment_reference: payRef
            //     })
            // });
            
            // const result = await response.json();
            
            // For demo purposes, simulate successful verification
            return {
                success: true,
                transactionRef: transactionRef,
                payRef: payRef,
                amount: transaction.amount,
                currency: transaction.currency,
                status: this.status.SUCCESS
            };
            
        } catch (error) {
            console.error('Transaction verification error:', error);
            return {
                success: false,
                error: error.message
            };
        }
    }
    
    // Update transaction status
    updateTransactionStatus(transactionRef, status, payRef = null) {
        const transaction = Utils.getStorage(`interswitch_transaction_${transactionRef}`);
        if (transaction) {
            transaction.status = status;
            transaction.payRef = payRef;
            transaction.updatedAt = new Date().toISOString();
            Utils.setStorage(`interswitch_transaction_${transactionRef}`, transaction);
        }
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
    
    // Generate transaction reference
    generateTransactionRef() {
        const timestamp = Date.now().toString();
        const random = Math.random().toString(36).substr(2, 9);
        return `ISW-${timestamp}-${random}`.toUpperCase();
    }
    
    // Generate hash for security (simplified)
    generateHash(string) {
        // In production, use proper HMAC-SHA512 with your API key
        // This is a simplified version for demonstration
        let hash = 0;
        for (let i = 0; i < string.length; i++) {
            const char = string.charCodeAt(i);
            hash = ((hash << 5) - hash) + char;
            hash = hash & hash; // Convert to 32-bit integer
        }
        return Math.abs(hash).toString(16);
    }
    
    // Get payment channels
    getPaymentChannels() {
        return [
            {
                id: this.channels.CARD,
                name: 'Debit/Credit Card',
                icon: 'fas fa-credit-card',
                description: 'Pay with your debit or credit card'
            },
            {
                id: this.channels.BANK_TRANSFER,
                name: 'Bank Transfer',
                icon: 'fas fa-university',
                description: 'Transfer directly from your bank account'
            },
            {
                id: this.channels.USSD,
                name: 'USSD',
                icon: 'fas fa-mobile-alt',
                description: 'Pay using USSD codes from your mobile phone'
            },
            {
                id: this.channels.QR,
                name: 'QR Code',
                icon: 'fas fa-qrcode',
                description: 'Scan QR code to make payment'
            },
            {
                id: this.channels.WALLET,
                name: 'Mobile Wallet',
                icon: 'fas fa-wallet',
                description: 'Pay using your mobile wallet'
            }
        ];
    }
    
    // Format amount for display
    formatAmount(amount) {
        return Utils.formatCurrency(amount, 'NGN');
    }
    
    // Get transaction history
    getTransactionHistory() {
        const transactions = [];
        for (let i = 0; i < localStorage.length; i++) {
            const key = localStorage.key(i);
            if (key && key.startsWith('interswitch_transaction_')) {
                const transaction = Utils.getStorage(key);
                if (transaction) {
                    transactions.push(transaction);
                }
            }
        }
        
        // Sort by date (newest first)
        return transactions.sort((a, b) => 
            new Date(b.createdAt) - new Date(a.createdAt)
        );
    }
    
    // Cancel payment
    cancelPayment(transactionRef) {
        this.updateTransactionStatus(transactionRef, this.status.CANCELLED);
        showToast('Payment cancelled', 'info');
    }
}

// Create global instance
const interswitch = new InterswitchPayment();

// Export for use in modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = InterswitchPayment;
}