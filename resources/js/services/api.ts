import axios, { AxiosInstance, AxiosRequestConfig, AxiosResponse } from 'axios';

// Create axios instance with default config
const apiClient: AxiosInstance = axios.create({
    baseURL: '/',
    headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
    withCredentials: true,
});

// Request interceptor
apiClient.interceptors.request.use(
    (config) => {
        // Add CSRF token if available
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (token) {
            config.headers['X-CSRF-TOKEN'] = token;
        }
        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

// Response interceptor
apiClient.interceptors.response.use(
    (response: AxiosResponse) => {
        return response;
    },
    (error) => {
        // Handle common errors
        if (error.response?.status === 422) {
            // Validation errors - let the caller handle them
            return Promise.reject(error);
        }

        if (error.response?.status === 401) {
            // Unauthorized - redirect to login
            window.location.href = '/admin/login';
            return Promise.reject(error);
        }

        if (error.response?.status === 403) {
            // Forbidden
            return Promise.reject(error);
        }

        if (error.response?.status >= 500) {
            // Server error
            console.error('Server error:', error.response?.data);
            return Promise.reject(error);
        }

        return Promise.reject(error);
    }
);

// API Service class
class ApiService {
    /**
     * GET request
     */
    async get<T = any>(url: string, config?: AxiosRequestConfig): Promise<T> {
        const response = await apiClient.get<T>(url, config);
        return response.data;
    }

    /**
     * POST request
     */
    async post<T = any>(url: string, data?: any, config?: AxiosRequestConfig): Promise<T> {
        const response = await apiClient.post<T>(url, data, config);
        return response.data;
    }

    /**
     * PUT request
     */
    async put<T = any>(url: string, data?: any, config?: AxiosRequestConfig): Promise<T> {
        const response = await apiClient.put<T>(url, data, config);
        return response.data;
    }

    /**
     * PATCH request
     */
    async patch<T = any>(url: string, data?: any, config?: AxiosRequestConfig): Promise<T> {
        const response = await apiClient.patch<T>(url, data, config);
        return response.data;
    }

    /**
     * DELETE request
     */
    async delete<T = any>(url: string, config?: AxiosRequestConfig): Promise<T> {
        const response = await apiClient.delete<T>(url, config);
        return response.data;
    }

    /**
     * POST request with FormData (for file uploads)
     */
    async postFormData<T = any>(url: string, formData: FormData, config?: AxiosRequestConfig): Promise<T> {
        const response = await apiClient.post<T>(url, formData, {
            ...config,
            headers: {
                'Content-Type': 'multipart/form-data',
                ...config?.headers,
            },
        });
        return response.data;
    }

    /**
     * PUT request with FormData (for file uploads)
     */
    async putFormData<T = any>(url: string, formData: FormData, config?: AxiosRequestConfig): Promise<T> {
        const response = await apiClient.put<T>(url, formData, {
            ...config,
            headers: {
                'Content-Type': 'multipart/form-data',
                ...config?.headers,
            },
        });
        return response.data;
    }
}

// Export singleton instance
export const apiService = new ApiService();
export default apiService;

