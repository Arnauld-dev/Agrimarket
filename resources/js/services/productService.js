import apiClient from './apiClient';

/**
 * Service CRUD Produits - Producteur (AgriMarket Burundi)
 */
export const productService = {
    /**
     * Récupère la liste des produits du producteur connecté avec filtres et pagination
     * @param {Object} params - { search, page, status, category_id }
     */
    async getProducts(params = {}) {
        return apiClient.get('/api/producer/products', params);
    },

    /**
     * Récupère les détails d'un produit par son identifiant
     * @param {number|string} id
     */
    async getProduct(id) {
        return apiClient.get(`/api/producer/products/${id}`);
    },

    /**
     * Crée un nouveau produit pour le producteur connecté
     * @param {FormData|Object} data
     */
    async createProduct(data) {
        return apiClient.post('/api/producer/products', data);
    },

    /**
     * Met à jour un produit existant
     * @param {number|string} id
     * @param {FormData|Object} data
     */
    async updateProduct(id, data) {
        return apiClient.put(`/api/producer/products/${id}`, data);
    },

    /**
     * Supprime un produit
     * @param {number|string} id
     */
    async deleteProduct(id) {
        return apiClient.delete(`/api/producer/products/${id}`);
    },
};

export default productService;
