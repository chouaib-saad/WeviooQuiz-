import api from './api';
import axios from 'axios';

/**
 * Service for handling both quiz and programming problem history
 * Focused on backend data retrieval only
 */

/**
 * Get quiz history for a user from the backend
 * @param {number} userId - The user ID
 * @returns {Promise} - Promise with history data
 */
export const getUserQuizHistory = async (userId) => {
  try {
    console.log("Fetching quiz history for user:", userId);
    
    // Use backend endpoint
    const response = await axios.post(
      'http://localhost:8000/actions/get_all_historique_user',
      { 
        role: 'ROLE_USER',
        userId: userId 
      }
    );
    
    console.log("Backend quiz history fetched successfully:", response.data);
    return response;
  } catch (error) {
    console.error('Error fetching quiz history from backend:', error);
    // Return empty array if backend fails
    return { data: [] };
  }
};

/**
 * Get programming problem history for a user from the backend
 * @param {number} userId - The user ID
 * @returns {Promise} - Promise with history data
 */
export const getUserProgProblemHistory = async (userId) => {
  try {
    console.log("Fetching programming problem history for user:", userId);
    
    // Try main backend endpoint
    try {
      const response = await api.post('/prog-actions/get-user-problem-history', { userId });
      console.log("Backend programming history fetched successfully");
      
      // Log the full response data for debugging
      console.log("Full programming history data:", {
        responseStructure: Object.keys(response.data || {}),
        responseData: response.data,
        historyArray: Array.isArray(response.data) ? response.data : 
                    (response.data.history && Array.isArray(response.data.history)) ? 
                    response.data.history : [],
        itemCount: Array.isArray(response.data) ? response.data.length : 
                  (response.data.history && Array.isArray(response.data.history)) ? 
                  response.data.history.length : 0
      });
      
      return response;
    } catch (error) {
      // If main endpoint fails with 404, try alternative endpoint
      if (error.response?.status === 404) {
        console.log('Primary history endpoint not found, trying alternative endpoint');
        
        const altResponse = await api.get(`/api/submissions/user/${userId}/prog-problems`);
        console.log("Alternative backend endpoint fetched successfully");
        
        // Log the alternative response data
        console.log("Alternative endpoint programming history data:", {
          responseStructure: Object.keys(altResponse.data || {}),
          responseData: altResponse.data,
          historyArray: Array.isArray(altResponse.data) ? altResponse.data : 
                      (altResponse.data.history && Array.isArray(altResponse.data.history)) ? 
                      altResponse.data.history : [],
          itemCount: Array.isArray(altResponse.data) ? altResponse.data.length : 
                    (altResponse.data.history && Array.isArray(altResponse.data.history)) ? 
                    altResponse.data.history.length : 0
        });
        
        return altResponse;
      }
      throw error;
    }
  } catch (error) {
    console.error('Error fetching programming history from backend:', error);
    // Return empty array if all backend endpoints fail
    return { data: [] };
  }
};

/**
 * Save a programming problem submission to the backend
 * @param {Object} data - The submission data to record
 * @returns {Promise} - Promise with submission result
 */
export const saveProgrammingSubmission = async (data) => {
  try {
    console.log("Recording programming submission to backend");
    
    // The actual submission is handled by the progProblemApi.js file
    // This function is now just a placeholder since we're not using localStorage
    
    // In a real implementation, we could add additional logic here if needed
    return data.id || Date.now();
  } catch (error) {
    console.error('Error recording programming submission:', error);
    return null;
  }
};

/**
 * Save a quiz submission to the backend
 * @param {Object} data - The quiz submission data to record
 * @returns {Promise} - Promise with submission result
 */
export const saveQuizSubmission = async (data) => {
  try {
    console.log("Recording quiz submission to backend");
    
    // The actual submission is handled elsewhere when the quiz is submitted
    // This function is now just a placeholder since we're not using localStorage
    
    return data.id || Date.now();
  } catch (error) {
    console.error('Error recording quiz submission:', error);
    return null;
  }
};

export default {
  getUserQuizHistory,
  getUserProgProblemHistory,
  saveQuizSubmission,
  saveProgrammingSubmission
}; 