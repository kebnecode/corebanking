// Core Banking System - Utility Functions
class Utils {
    // Format currency
    static formatCurrency(amount, currency = 'NGN') {
        const formatter = new Intl.NumberFormat('en-NG', {
            style: 'currency',
            currency: currency,
            minimumFractionDigits: 2
        });
        return formatter.format(amount);
    }
    
    // Format date
    static formatDate(date, format = 'short') {
        const options = {
            short: { year: 'numeric', month: 'short', day: 'numeric' },
            long: { year: 'numeric', month: 'long', day: 'numeric' },
            datetime: { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            }
        };
        
        return new Date(date).toLocaleDateString('en-NG', options[format]);
    }
    
    // Format time
    static formatTime(date) {
        return new Date(date).toLocaleTimeString('en-NG', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }
    
    // Generate random ID
    static generateId() {
        return Math.random().toString(36).substr(2, 9);
    }
    
    // Validate email
    static validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    // Validate phone number (Nigerian format)
    static validatePhone(phone) {
        const re = /^(\+?234|0)[789]\d{9}$/;
        return re.test(phone.replace(/\s/g, ''));
    }
    
    // Validate BVN
    static validateBVN(bvn) {
        return /^\d{11}$/.test(bvn);
    }
    
    // Validate account number
    static validateAccountNumber(account) {
        return /^\d{10}$/.test(account);
    }
    
    // Mask sensitive data
    static maskString(str, visibleChars = 4) {
        if (!str || str.length <= visibleChars) return str;
        const visible = str.slice(-visibleChars);
        const masked = '*'.repeat(str.length - visibleChars);
        return masked + visible;
    }
    
    // Mask account number
    static maskAccount(account) {
        if (!account) return '';
        return account.replace(/(\d{6})\d{4}(\d{4})/, '$1****$2');
    }
    
    // Mask card number
    static maskCard(card) {
        if (!card) return '';
        return card.replace(/(\d{4})\d{8}(\d{4})/, '$1********$2');
    }
    
    // Calculate percentage
    static calculatePercentage(part, whole) {
        if (whole === 0) return 0;
        return Math.round((part / whole) * 100);
    }
    
    // Format percentage
    static formatPercentage(value) {
        return value.toFixed(2) + '%';
    }
    
    // Debounce function
    static debounce(func, wait) {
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
    
    // Throttle function
    static throttle(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }
    
    // Local storage helpers
    static setStorage(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
            return true;
        } catch (error) {
            console.error('Storage error:', error);
            return false;
        }
    }
    
    static getStorage(key) {
        try {
            const item = localStorage.getItem(key);
            return item ? JSON.parse(item) : null;
        } catch (error) {
            console.error('Storage error:', error);
            return null;
        }
    }
    
    static removeStorage(key) {
        try {
            localStorage.removeItem(key);
            return true;
        } catch (error) {
            console.error('Storage error:', error);
            return false;
        }
    }
    
    // Session storage helpers
    static setSession(key, value) {
        try {
            sessionStorage.setItem(key, JSON.stringify(value));
            return true;
        } catch (error) {
            console.error('Session storage error:', error);
            return false;
        }
    }
    
    static getSession(key) {
        try {
            const item = sessionStorage.getItem(key);
            return item ? JSON.parse(item) : null;
        } catch (error) {
            console.error('Session storage error:', error);
            return null;
        }
    }
    
    // Query parameter helpers
    static getQueryParam(param) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(param);
    }
    
    static setQueryParam(param, value) {
        const url = new URL(window.location);
        url.searchParams.set(param, value);
        window.history.replaceState({}, '', url);
    }
    
    // Copy to clipboard
    static async copyToClipboard(text) {
        try {
            await navigator.clipboard.writeText(text);
            return true;
        } catch (error) {
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.select();
            try {
                document.execCommand('copy');
                return true;
            } catch (err) {
                return false;
            } finally {
                document.body.removeChild(textArea);
            }
        }
    }
    
    // File download
    static downloadFile(data, filename, type = 'application/json') {
        const blob = new Blob([data], { type });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
    }
    
    // Parse JWT token
    static parseJwt(token) {
        try {
            const base64Url = token.split('.')[1];
            const base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
            const jsonPayload = decodeURIComponent(atob(base64).split('').map(function(c) {
                return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
            }).join(''));
            return JSON.parse(jsonPayload);
        } catch (error) {
            return null;
        }
    }
    
    // Check if token is expired
    static isTokenExpired(token) {
        const payload = this.parseJwt(token);
        if (!payload) return true;
        const expiry = payload.exp * 1000;
        return Date.now() >= expiry;
    }
    
    // Format phone number
    static formatPhone(phone) {
        if (!phone) return '';
        // Remove all non-digit characters
        const clean = phone.replace(/\D/g, '');
        // Format as +234 XXX XXX XXXX
        if (clean.length === 11 && clean.startsWith('0')) {
            return `+234 ${clean.slice(1, 4)} ${clean.slice(4, 7)} ${clean.slice(7)}`;
        } else if (clean.length === 13 && clean.startsWith('234')) {
            return `+${clean.slice(0, 3)} ${clean.slice(3, 6)} ${clean.slice(6, 9)} ${clean.slice(9)}`;
        }
        return phone;
    }
    
    // Capitalize first letter
    static capitalize(str) {
        if (!str) return '';
        return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
    }
    
    // Format name (capitalize each word)
    static formatName(name) {
        if (!name) return '';
        return name.split(' ').map(this.capitalize).join(' ');
    }
}

// Export for use in modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = Utils;
}