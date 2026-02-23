// Core Banking System - Authentication Module
class Auth {
    static async login(credentials) {
        try {
            showLoading(true);
            const response = await API.auth.login(credentials);
            
            // Store tokens
            Utils.setStorage(CONFIG.TOKEN_KEY, response.data.token);
            Utils.setStorage(CONFIG.REFRESH_TOKEN_KEY, response.data.refresh_token);
            Utils.setStorage(CONFIG.USER_KEY, response.data.user);
            
            // Update UI
            updateUserDisplay(response.data.user);
            showToast('Login successful', 'success');
            navigateTo('/dashboard');
            
            return response;
        } catch (error) {
            showToast(error.message || 'Login failed', 'error');
            throw error;
        } finally {
            showLoading(false);
        }
    }
    
    static async register(userData) {
        try {
            showLoading(true);
            const response = await API.auth.register(userData);
            showToast('Registration successful! Please check your email for verification.', 'success');
            return response;
        } catch (error) {
            showToast(error.message || 'Registration failed', 'error');
            throw error;
        } finally {
            showLoading(false);
        }
    }
    
    static async logout() {
        try {
            await API.auth.logout();
        } catch (error) {
            console.error('Logout error:', error);
        } finally {
            // Clear all storage
            Utils.removeStorage(CONFIG.TOKEN_KEY);
            Utils.removeStorage(CONFIG.REFRESH_TOKEN_KEY);
            Utils.removeStorage(CONFIG.USER_KEY);
            Utils.removeStorage('dashboard_cache');
            
            // Redirect to login
            window.location.hash = '#/login';
            window.location.reload();
        }
    }
    
    static async refreshToken() {
        try {
            const refreshToken = Utils.getStorage(CONFIG.REFRESH_TOKEN_KEY);
            if (!refreshToken) {
                throw new Error('No refresh token available');
            }
            
            const response = await API.auth.refreshToken();
            
            // Update tokens
            Utils.setStorage(CONFIG.TOKEN_KEY, response.data.token);
            Utils.setStorage(CONFIG.REFRESH_TOKEN_KEY, response.data.refresh_token);
            
            return response.data.token;
        } catch (error) {
            console.error('Token refresh failed:', error);
            this.logout();
            throw error;
        }
    }
    
    static async forgotPassword(email) {
        try {
            showLoading(true);
            await API.auth.forgotPassword(email);
            showToast('Password reset instructions sent to your email', 'success');
        } catch (error) {
            showToast(error.message || 'Failed to send reset instructions', 'error');
            throw error;
        } finally {
            showLoading(false);
        }
    }
    
    static async resetPassword(data) {
        try {
            showLoading(true);
            await API.auth.resetPassword(data);
            showToast('Password reset successful', 'success');
            navigateTo('/login');
        } catch (error) {
            showToast(error.message || 'Password reset failed', 'error');
            throw error;
        } finally {
            showLoading(false);
        }
    }
    
    static async changePassword(data) {
        try {
            showLoading(true);
            await API.auth.changePassword(data);
            showToast('Password changed successfully', 'success');
        } catch (error) {
            showToast(error.message || 'Password change failed', 'error');
            throw error;
        } finally {
            showLoading(false);
        }
    }
    
    static isAuthenticated() {
        const token = Utils.getStorage(CONFIG.TOKEN_KEY);
        if (!token) return false;
        
        // Check if token is expired
        return !Utils.isTokenExpired(token);
    }
    
    static getUser() {
        return Utils.getStorage(CONFIG.USER_KEY);
    }
    
    static getToken() {
        return Utils.getStorage(CONFIG.TOKEN_KEY);
    }
    
    static hasRole(requiredRole) {
        const user = this.getUser();
        if (!user || !user.roles) return false;
        return user.roles.includes(requiredRole);
    }
    
    static hasPermission(permission) {
        const user = this.getUser();
        if (!user || !user.permissions) return false;
        return user.permissions.includes(permission);
    }
    
    static requireAuth() {
        if (!this.isAuthenticated()) {
            navigateTo('/login');
            return false;
        }
        return true;
    }
    
    static requireRole(role) {
        if (!this.requireAuth()) return false;
        if (!this.hasRole(role)) {
            showToast('Access denied: Insufficient permissions', 'error');
            navigateTo('/dashboard');
            return false;
        }
        return true;
    }
    
    static async handleTokenExpiration() {
        try {
            await this.refreshToken();
            return true;
        } catch (error) {
            this.logout();
            return false;
        }
    }
}

// Authentication event handlers
function setupAuthHandlers() {
    // Login form submission
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const rememberMe = document.getElementById('remember-me')?.checked;
            
            if (!email || !password) {
                showToast('Please fill in all required fields', 'error');
                return;
            }
            
            try {
                await Auth.login({ email, password, remember_me: rememberMe });
            } catch (error) {
                console.error('Login error:', error);
            }
        });
    }
    
    // Registration form submission
    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(registerForm);
            const data = Object.fromEntries(formData);
            
            // Validation
            if (!Utils.validateEmail(data.email)) {
                showToast('Please enter a valid email address', 'error');
                return;
            }
            
            if (data.password !== data.confirm_password) {
                showToast('Passwords do not match', 'error');
                return;
            }
            
            if (data.password.length < CONFIG.MIN_PASSWORD_LENGTH) {
                showToast(`Password must be at least ${CONFIG.MIN_PASSWORD_LENGTH} characters`, 'error');
                return;
            }
            
            try {
                await Auth.register(data);
            } catch (error) {
                console.error('Registration error:', error);
            }
        });
    }
    
    // Logout button
    const logoutBtn = document.getElementById('logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', () => {
            showConfirmModal('Are you sure you want to logout?', async () => {
                await Auth.logout();
            });
        });
    }
    
    // Forgot password form
    const forgotPasswordForm = document.getElementById('forgot-password-form');
    if (forgotPasswordForm) {
        forgotPasswordForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const email = document.getElementById('forgot-email').value;
            
            if (!Utils.validateEmail(email)) {
                showToast('Please enter a valid email address', 'error');
                return;
            }
            
            try {
                await Auth.forgotPassword(email);
            } catch (error) {
                console.error('Forgot password error:', error);
            }
        });
    }
    
    // Reset password form
    const resetPasswordForm = document.getElementById('reset-password-form');
    if (resetPasswordForm) {
        resetPasswordForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(resetPasswordForm);
            const data = Object.fromEntries(formData);
            
            if (data.password !== data.confirm_password) {
                showToast('Passwords do not match', 'error');
                return;
            }
            
            if (data.password.length < CONFIG.MIN_PASSWORD_LENGTH) {
                showToast(`Password must be at least ${CONFIG.MIN_PASSWORD_LENGTH} characters`, 'error');
                return;
            }
            
            const token = Utils.getQueryParam('token');
            if (!token) {
                showToast('Invalid reset token', 'error');
                navigateTo('/login');
                return;
            }
            
            try {
                await Auth.resetPassword({ ...data, token });
            } catch (error) {
                console.error('Reset password error:', error);
            }
        });
    }
    
    // Change password form
    const changePasswordForm = document.getElementById('change-password-form');
    if (changePasswordForm) {
        changePasswordForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(changePasswordForm);
            const data = Object.fromEntries(formData);
            
            if (data.new_password !== data.confirm_password) {
                showToast('New passwords do not match', 'error');
                return;
            }
            
            if (data.new_password.length < CONFIG.MIN_PASSWORD_LENGTH) {
                showToast(`Password must be at least ${CONFIG.MIN_PASSWORD_LENGTH} characters`, 'error');
                return;
            }
            
            try {
                await Auth.changePassword(data);
                changePasswordForm.reset();
            } catch (error) {
                console.error('Change password error:', error);
            }
        });
    }
}

// Authentication pages
function showLoginPage() {
    if (Auth.isAuthenticated()) {
        navigateTo('/dashboard');
        return;
    }
    
    const content = `
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <div class="logo">
                        <i class="fas fa-building"></i>
                        <h1>AfriBank</h1>
                    </div>
                    <p>Welcome back! Please sign in to your account</p>
                </div>
                
                <form id="login-form" class="auth-form">
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    
                    <div class="form-check">
                        <input type="checkbox" id="remember-me" class="form-check-input">
                        <label class="form-check-label" for="remember-me">Remember me</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </button>
                </form>
                
                <div class="auth-footer">
                    <a href="#/forgot-password">Forgot Password?</a>
                    <span>Don't have an account? <a href="#/register">Register</a></span>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
    setupAuthHandlers();
}

function showRegisterPage() {
    const content = `
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <div class="logo">
                        <i class="fas fa-building"></i>
                        <h1>AfriBank</h1>
                    </div>
                    <p>Create your account to get started</p>
                </div>
                
                <form id="register-form" class="auth-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                    </div>
                    
                    <div class="form-check">
                        <input type="checkbox" id="terms" class="form-check-input" required>
                        <label class="form-check-label" for="terms">
                            I agree to the <a href="#/terms" target="_blank">Terms of Service</a> and <a href="#/privacy" target="_blank">Privacy Policy</a>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-user-plus"></i> Create Account
                    </button>
                </form>
                
                <div class="auth-footer">
                    <span>Already have an account? <a href="#/login">Sign In</a></span>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
    setupAuthHandlers();
}

function showForgotPasswordPage() {
    const content = `
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <div class="logo">
                        <i class="fas fa-building"></i>
                        <h1>AfriBank</h1>
                    </div>
                    <p>Enter your email to reset your password</p>
                </div>
                
                <form id="forgot-password-form" class="auth-form">
                    <div class="form-group">
                        <label class="form-label" for="forgot-email">Email Address</label>
                        <input type="email" id="forgot-email" name="email" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> Send Reset Link
                    </button>
                </form>
                
                <div class="auth-footer">
                    <a href="#/login">Back to Login</a>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
    setupAuthHandlers();
}

function showResetPasswordPage() {
    const content = `
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <div class="logo">
                        <i class="fas fa-building"></i>
                        <h1>AfriBank</h1>
                    </div>
                    <p>Enter your new password</p>
                </div>
                
                <form id="reset-password-form" class="auth-form">
                    <div class="form-group">
                        <label class="form-label" for="password">New Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-key"></i> Reset Password
                    </button>
                </form>
            </div>
        </div>
    `;
    
    document.getElementById('content-container').innerHTML = content;
    setupAuthHandlers();
}

// Export for use in modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = Auth;
}