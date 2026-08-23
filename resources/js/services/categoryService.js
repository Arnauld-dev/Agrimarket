import apiClient from './apiClient';

/**
 * Service CRUD Catégories - Admin (AgriMarket Burundi)
 */
export const categoryService = {
    /**
     * Récupère la liste des catégories avec filtres et pagination
     * @param {Object} params - { search, page }
     */
    async getCategories(params = {}) {
        return apiClient.get('/api/admin/categories', params);
    },

    /**
     * Récupère les détails d'une catégorie par son identifiant
     * @param {number|string} id
     */
    async getCategory(id) {
        return apiClient.get(`/api/admin/categories/${id}`);
    },

    /**
     * Crée une nouvelle catégorie
     * @param {Object} data - { name, description, status }
     */
    async createCategory(data) {
        return apiClient.post('/api/admin/categories', data);
    },

    /**
     * Met à jour une catégorie existante
     * @param {number|string} id
     * @param {Object} data - { name, description, status }
     */
    async updateCategory(id, data) {
        return apiClient.put(`/api/admin/categories/${id}`, data);
    },

    /**
     * Supprime une catégorie (si elle ne contient aucun produit)
     * @param {number|string} id
     */
    async deleteCategory(id) {
        return apiClient.delete(`/api/admin/categories/${id}`);
    },
};

export default categoryService;
