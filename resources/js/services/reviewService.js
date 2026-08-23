import apiClient from './apiClient';

/**
 * Service CRUD Avis & Évaluations - (AgriMarket Burundi)
 */
export const reviewService = {
    /**
     * Récupère la liste des avis
     * @param {Object} params
     */
    getReviews: (params = {}) => apiClient.get('/reviews', { params }),

    /**
     * Crée un avis / notation
     * @param {Object} data
     */
    createReview: (data) => apiClient.post('/reviews', data),

    /**
     * Met à jour un avis
     * @param {number|string} id
     * @param {Object} data
     */
    updateReview: (id, data) => apiClient.put(`/reviews/${id}`, data),

    /**
     * Supprime un avis
     * @param {number|string} id
     */
    deleteReview: (id) => apiClient.delete(`/reviews/${id}`),
};

export default reviewService;
