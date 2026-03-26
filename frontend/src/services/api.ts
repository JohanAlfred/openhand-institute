import axios, { AxiosError, InternalAxiosRequestConfig } from 'axios';

const API_BASE_URL = import.meta.env.VITE_API_URL || '/api';

export const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
  },
});

api.interceptors.request.use(
  (config: InternalAxiosRequestConfig) => {
    const token = localStorage.getItem('token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => Promise.reject(error)
);

api.interceptors.response.use(
  (response) => response,
  (error: AxiosError) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('token');
      localStorage.removeItem('user');
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);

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

  changePassword: (currentPassword: string, newPassword: string) =>
    api.post('/auth/change-password', {
      current_password: currentPassword,
      new_password: newPassword,
      new_password_confirmation: newPassword,
    }),
};

// Subject API
export const subjectService = {
  getAll: (params?: { level?: string; active?: boolean }) =>
    api.get('/subjects', { params }),
  getById: (id: number) => api.get(`/subjects/${id}`),
  create: (data: any) => api.post('/subjects', data),
  update: (id: number, data: any) => api.put(`/subjects/${id}`, data),
  delete: (id: number) => api.delete(`/subjects/${id}`),
};

// Batch API
export const batchService = {
  getAll: (params?: any) => api.get('/batches', { params }),
  getById: (id: number) => api.get(`/batches/${id}`),
  create: (data: any) => api.post('/batches', data),
  update: (id: number, data: any) => api.put(`/batches/${id}`, data),
  delete: (id: number) => api.delete(`/batches/${id}`),
  getStudents: (id: number) => api.get(`/batches/${id}/students`),
  addStudent: (id: number, data: any) => api.post(`/batches/${id}/students`, data),
  removeStudent: (batchId: number, studentId: number) =>
    api.delete(`/batches/${batchId}/students/${studentId}`),
};

// Schedule API
export const scheduleService = {
  getAll: (params?: any) => api.get('/schedules', { params }),
  getById: (id: number) => api.get(`/schedules/${id}`),
  create: (data: any) => api.post('/schedules', data),
  update: (id: number, data: any) => api.put(`/schedules/${id}`, data),
  delete: (id: number) => api.delete(`/schedules/${id}`),
  getCalendar: (month: number, year: number, batchId?: number) =>
    api.get('/schedules/calendar', { params: { month, year, batch_id: batchId } }),
  getToday: () => api.get('/schedules/today'),
};

export default api;