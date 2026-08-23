import apiClient from './apiClient';

/**
 * Service CRUD Véhicules - Transporteur (AgriMarket Burundi)
 */
export const vehicleService = {
    /**
     * Récupère la liste des véhicules du transporteur connecté avec filtres et pagination
     * @param {Object} params - { search, page }
     */
    async getVehicles(params = {}) {
        return apiClient.get('/api/transporter/vehicles', params);
    },

    /**
     * Récupère les détails d'un véhicule par son identifiant
     * @param {number|string} id
     */
    async getVehicle(id) {
        return apiClient.get(`/api/transporter/vehicles/${id}`);
    },

    /**
     * Enregistre un nouveau véhicule
     * @param {Object} data - { vehicle_type, registration_number, capacity, capacity_unit, brand, model, year, status }
     */
    async createVehicle(data) {
        return apiClient.post('/api/transporter/vehicles', data);
    },

    /**
     * Met à jour un véhicule existant
     * @param {number|string} id
     * @param {Object} data
     */
    async updateVehicle(id, data) {
        return apiClient.put(`/api/transporter/vehicles/${id}`, data);
    },

    /**
     * Supprime un véhicule
     * @param {number|string} id
     */
    async deleteVehicle(id) {
        return apiClient.delete(`/api/transporter/vehicles/${id}`);
    },
};

export default vehicleService;
