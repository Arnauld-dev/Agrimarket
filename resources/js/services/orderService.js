import apiClient from './apiClient';

/**
 * Service CRUD Commandes - (AgriMarket Burundi)
 */
export const orderService = {
    /**
     * Récupère la liste des commandes avec pagination
     * @param {Object} params
     */
    getOrders: (params = {}) => apiClient.get('/orders', { params }),

    /**
     * Récupère une commande par son ID
     * @param {number|string} id
     */
    getOrder: (id) => apiClient.get(`/orders/${id}`),

    /**
     * Crée une nouvelle commande
     * @param {Object} data
     */
    createOrder: (data) => apiClient.post('/orders', data),

    /**
     * Met à jour le statut ou les notes d'une commande
     * @param {number|string} id
     * @param {Object} data
     */
    updateOrder: (id, data) => apiClient.put(`/orders/${id}`, data),

    /**
     * Annule une commande (si en attente)
     * @param {number|string} id
     */
    cancelOrder: (id) => apiClient.delete(`/orders/${id}`),
};

export default orderService;
