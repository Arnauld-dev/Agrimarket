import apiClient from './apiClient';

/**
 * Service Demandes de Transport et Livraisons - (AgriMarket Burundi)
 */
export const transportService = {
    /**
     * Récupère la liste des demandes de transport
     * @param {Object} params
     */
    getTransportRequests: (params = {}) => apiClient.get('/transport-requests', { params }),

    /**
     * Récupère une demande de transport
     * @param {number|string} id
     */
    getTransportRequest: (id) => apiClient.get(`/transport-requests/${id}`),

    /**
     * Crée une demande de transport
     * @param {Object} data
     */
    createTransportRequest: (data) => apiClient.post('/transport-requests', data),

    /**
     * Met à jour une demande de transport (ex: assignation transporteur, coût final, statut)
     * @param {number|string} id
     * @param {Object} data
     */
    updateTransportRequest: (id, data) => apiClient.put(`/transport-requests/${id}`, data),

    /**
     * Récupère les livraisons
     * @param {Object} params
     */
    getDeliveries: (params = {}) => apiClient.get('/deliveries', { params }),

    /**
     * Met à jour le statut d'une livraison
     * @param {number|string} id
     * @param {Object} data
     */
    updateDelivery: (id, data) => apiClient.put(`/deliveries/${id}`, data),
};

export default transportService;
