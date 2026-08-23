/**
 * AgriMarket Burundi - API Client Service
 */

const getCsrfToken = () => {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
};

export const apiClient = {
    async request(url, options = {}) {
        const headers = {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'X-Requested-With': 'XMLHttpRequest',
            ...(options.headers || {}),
        };

        if (!(options.body instanceof FormData)) {
            headers['Content-Type'] = 'application/json';
        }

        const config = {
            ...options,
            headers,
        };

        const response = await fetch(url, config);
        const data = await response.json().catch(() => null);

        if (!response.ok) {
            const error = new Error(data?.message || `HTTP Error ${response.status}`);
            error.status = response.status;
            error.errors = data?.errors || {};
            error.data = data;
            throw error;
        }

        return data;
    },

    get(url, params = {}) {
        const query = new URLSearchParams(params).toString();
        const fullUrl = query ? `${url}?${query}` : url;
        return this.request(fullUrl, { method: 'GET' });
    },

    post(url, body) {
        const isForm = body instanceof FormData;
        return this.request(url, {
            method: 'POST',
            body: isForm ? body : JSON.stringify(body),
        });
    },

    put(url, body) {
        const isForm = body instanceof FormData;
        if (isForm) {
            body.append('_method', 'PUT');
            return this.request(url, { method: 'POST', body });
        }
        return this.request(url, {
            method: 'PUT',
            body: JSON.stringify(body),
        });
    },

    patch(url, body) {
        const isForm = body instanceof FormData;
        if (isForm) {
            body.append('_method', 'PATCH');
            return this.request(url, { method: 'POST', body });
        }
        return this.request(url, {
            method: 'PATCH',
            body: JSON.stringify(body),
        });
    },

    delete(url) {
        return this.request(url, { method: 'DELETE' });
    },
};

export default apiClient;
