import axios from 'axios';
const BASE_URL = 'http://localhost:8000/api';

export const rhManagerService = {
  // Get all users
  getAllUsers: async () => {
    try {
      const response = await axios.get(`${BASE_URL}/users/users`); // Updated endpoint
      return Array.isArray(response.data) ? response.data : [];
    } catch (error) {
      console.error('Error fetching users:', error);
      return [];
    }
  },

  // Get all RH managers
  getAllRHManagers: async () => {
    try {
      const response = await axios.get(`${BASE_URL}/admin/rh-managers`);
      return Array.isArray(response.data) ? response.data : [];
    } catch (error) {
      console.error('Error fetching RH managers:', error);
      return [];
    }
  },

  // Create new RH manager
  createRHManager: async (formData) => {
    try {
      const response = await axios.post(`${BASE_URL}/admin/create-rh-manager`, formData);
      return response.data;
    } catch (error) {
      console.error('Error creating RH manager:', error);
      throw error;
    }
  },

  // Grant RH role
  grantRHRole: async (userId) => {
    try {
      const response = await axios.put(`${BASE_URL}/admin/grant-rh-role/${userId}`);
      return response.data;
    } catch (error) {
      console.error('Error granting RH role:', error);
      throw error;
    }
  },

  // Revoke RH role
  revokeRHRole: async (userId) => {
    try {
      const response = await axios.put(`${BASE_URL}/admin/revoke-rh-role/${userId}`);
      return response.data;
    } catch (error) {
      console.error('Error revoking RH role:', error);
      throw error;
    }
  }
};