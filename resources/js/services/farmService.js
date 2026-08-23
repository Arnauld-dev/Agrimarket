import apiClient from './apiClient';

/**
 * Service CRUD Exploitations Agricoles - Producteur (AgriMarket Burundi)
 */
export const farmService = {
    /**
     * Récupère la liste des exploitations du producteur connecté avec pagination et recherche
     * @param {Object} params - { page, search }
     */
    getFarms: (params = {}) => apiClient.get('/producer/farms', { params }),

    /**
     * Récupère le détail d'une exploitation spécifique
     * @param {number|string} id
     */
    getFarm: (id) => apiClient.get(`/producer/farms/${id}`),

    /**
     * Ajoute une nouvelle exploitation
     * @param {Object} data - { name, area_hectares, province, commune, zone, colline, latitude, longitude }
     */
    createFarm: (data) => apiClient.post('/producer/farms', data),

    /**
     * Met à jour une exploitation existante
     * @param {number|string} id
     * @param {Object} data
     */
    updateFarm: (id, data) => apiClient.put(`/producer/farms/${id}`, data),

    /**
     * Supprime une exploitation
     * @param {number|string} id
     */
    deleteFarm: (id) => apiClient.delete(`/producer/farms/${id}`),
};

export default farmService;
