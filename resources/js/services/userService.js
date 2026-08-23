import apiClient from './apiClient';

/**
 * Service CRUD Utilisateurs - Admin (AgriMarket Burundi)
 */
export const userService = {
    /**
     * Récupère la liste des utilisateurs avec filtres (rôle, statut, recherche) et pagination
     * @param {Object} params - { search, role, status, page }
     */
    async getUsers(params = {}) {
        return apiClient.get('/api/admin/users', params);
    },

    /**
     * Récupère les détails d'un utilisateur par son identifiant
     * @param {number|string} id
     */
    async getUser(id) {
        return apiClient.get(`/api/admin/users/${id}`);
    },

    /**
     * Crée un nouvel utilisateur
     * @param {Object} data - { name, email, phone, password, role, status, province, commune, colline }
     */
    async createUser(data) {
        return apiClient.post('/api/admin/users', data);
    },

    /**
     * Met à jour un utilisateur existant
     * @param {number|string} id
     * @param {Object} data
     */
    async updateUser(id, data) {
        return apiClient.put(`/api/admin/users/${id}`, data);
    },

    /**
     * Supprime un utilisateur
     * @param {number|string} id
     */
    async deleteUser(id) {
        return apiClient.delete(`/api/admin/users/${id}`);
    },
};

export default userService;
