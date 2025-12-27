/**
 * Authentication Utilities
 * Handle user authentication and session management
 */

/**
 * Check if user is authenticated
 */
function isAuthenticated() {
    return localStorage.getItem('auth_token') !== null;
}

/**
 * Get current user from localStorage
 */
function getCurrentUser() {
    const userStr = localStorage.getItem('user');
    return userStr ? JSON.parse(userStr) : null;
}

/**
 * Save user data to localStorage
 */
function saveUser(user) {
    localStorage.setItem('user', JSON.stringify(user));
}

/**
 * Login user
 */
async function login(email, password) {
    try {
        const response = await api.post('/api/auth/login', { email, password });

        if (response.success) {
            // Save token and user data
            api.setToken(response.data.token);
            localStorage.setItem('refresh_token', response.data.refresh_token);
            saveUser(response.data.user);

            return response.data.user;
        }
    } catch (error) {
        throw error;
    }
}

/**
 * Register new user
 */
async function register(name, email, password, role = 'ibu') {
    try {
        const response = await api.post('/api/auth/register', {
            name,
            email,
            password,
            role
        });

        return response.success;
    } catch (error) {
        throw error;
    }
}

/**
 * Logout user
 */
async function logout() {
    try {
        await api.post('/api/auth/logout');
    } catch (error) {
        console.error('Logout error:', error);
    } finally {
        // Always remove local data
        api.removeToken();
        window.location.href = '/kind-well/clients/views/auth/login.html';
    }
}

/**
 * Require authentication
 * Redirect to login if not authenticated
 */
function requireAuth() {
    if (!isAuthenticated()) {
        window.location.href = '/kind-well/clients/views/auth/login.html';
        return false;
    }
    return true;
}

/**
 * Require admin role
 * Redirect to dashboard if not admin
 */
function requireAdmin() {
    if (!requireAuth()) return false;

    const user = getCurrentUser();
    if (user.role !== 'bidan') {
        alert('Access denied. Admin only.');
        window.location.href = '/kind-well/clients/views/dashboard/dashboard.html';
        return false;
    }
    return true;
}

/**
 * Get user info from API
 */
async function fetchCurrentUser() {
    try {
        const response = await api.get('/api/auth/me');
        if (response.success) {
            saveUser(response.data);
            return response.data;
        }
    } catch (error) {
        console.error('Failed to fetch user:', error);
        return null;
    }
}
