/**
 * API Client Utility
 * Handle all API requests with automatic token management
 */
class APIClient {
    constructor(baseURL = 'http://localhost/kind-well/server') {
        this.baseURL = baseURL;
    }

    /**
     * Get auth token from localStorage
     */
    getToken() {
        return localStorage.getItem('auth_token');
    }

    /**
     * Set auth token to localStorage
     */
    setToken(token) {
        localStorage.setItem('auth_token', token);
    }

    /**
     * Remove auth token from localStorage
     */
    removeToken() {
        localStorage.removeItem('auth_token');
        localStorage.removeItem('refresh_token');
        localStorage.removeItem('user');
    }

    /**
     * Make HTTP request
     */
    async request(endpoint, options = {}) {
        const url = `${this.baseURL}${endpoint}`;
        
        const headers = {
            'Content-Type': 'application/json',
            ...options.headers
        };

        // Add authorization header if token exists
        const token = this.getToken();
        if (token) {
            headers['Authorization'] = `Bearer ${token}`;
        }

        const config = {
            ...options,
            headers
        };

        try {
            const response = await fetch(url, config);
            const data = await response.json();

            // Handle unauthorized (token expired)
            if (response.status === 401) {
                this.removeToken();
                window.location.href = '/kind-well/clients/views/auth/login.html';
                throw new Error('Session expired. Please login again.');
            }

            if (!data.success) {
                throw new Error(data.message || 'Request failed');
            }

            return data;
        } catch (error) {
            console.error('API Request Error:', error);
            throw error;
        }
    }

    /**
     * GET request
     */
    async get(endpoint, params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const url = queryString ? `${endpoint}?${queryString}` : endpoint;
        
        return this.request(url, {
            method: 'GET'
        });
    }

    /**
     * POST request
     */
    async post(endpoint, data = {}) {
        return this.request(endpoint, {
            method: 'POST',
            body: JSON.stringify(data)
        });
    }

    /**
     * PUT request
     */
    async put(endpoint, data = {}) {
        return this.request(endpoint, {
            method: 'PUT',
            body: JSON.stringify(data)
        });
    }

    /**
     * DELETE request
     */
    async delete(endpoint) {
        return this.request(endpoint, {
            method: 'DELETE'
        });
    }
}

// Create global API client instance
const api = new APIClient();
