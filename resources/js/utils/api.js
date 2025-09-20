import axios from 'axios';
import router from '../router';
// Laravel backend URL
const API_BASE_URL = '/api'; // လိုအပ်ရင် .env file ထဲသို့ ရွှေ့လို့ရအောင်

// Axios instance
const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Accept': 'application/json',
    // Authorization: `Bearer ${token}`,
  },
});

//Auth token ထည့်ဖို့
api.interceptors.request.use(config => {
  const userStr = localStorage.getItem('user');
  if (userStr) {
    const user = JSON.parse(userStr);
    if (user.token) {
      config.headers.Authorization = `Bearer ${user.token}`;
    } 
  }
  return config;
});


//401 ဖြစ်ရင် login page ကို ပို့
// api.interceptors.response.use(
//   response => response,
//   error => {
//     if (error.response && error.response.status === 401) {
//       localStorage.removeItem('user');
//       router.push('/login');
//     }
    

//     return Promise.reject(error);
//   }
// );

export const post = async (endpoint, data = {}) => {
  const response = await api.post(endpoint, data, {
    headers: {
      'Content-Type': 'application/json',
    },
  });

  return response.data;
};


//  Read (GET)
export const get = async (endpoint, params = {}) => {
  const response = await api.get(endpoint, { params });
  return response.data;
};
export default api;