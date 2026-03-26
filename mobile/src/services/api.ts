import axios from 'axios';

const API_BASE_URL = 'http://10.0.2.2:8000/api'; // Android emulator localhost

export const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
  },
});

export const authService = {
  login: (email: string, password: string) =>
    api.post('/auth/login', { email, password }),

  register: (data: {
    name: string;
    email: string;
    password: string;
    password_confirmation: string;
    role: string;
    phone?: string;
    address?: string;
  }) => api.post('/auth/register', data),

  logout: () => api.post('/auth/logout'),

  me: () => api.get('/auth/me'),

  refresh: () => api.post('/auth/refresh'),
};

export default api;