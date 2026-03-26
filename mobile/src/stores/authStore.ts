import { create } from 'zustand';
import * as SecureStore from 'expo-secure-store';
import { User, UserRole } from '@/types';
import { authService } from '@/services/api';

interface AuthState {
  user: User | null;
  token: string | null;
  isAuthenticated: boolean;
  isLoading: boolean;
  error: string | null;
  
  login: (email: string, password: string) => Promise<void>;
  register: (data: {
    name: string;
    email: string;
    password: string;
    password_confirmation: string;
    role: UserRole;
    phone?: string;
    address?: string;
  }) => Promise<void>;
  logout: () => Promise<void>;
  checkAuth: () => Promise<void>;
  clearError: () => void;
}

export const useAuthStore = create<AuthState>()(
  (set, get) => ({
    user: null,
    token: null,
    isAuthenticated: false,
    isLoading: false,
    error: null,

    login: async (email: string, password: string) => {
      set({ isLoading: true, error: null });
      try {
        const response = await authService.login(email, password);
        const { user, token } = response.data.data;
        await SecureStore.setItemAsync('token', token);
        set({ user, token, isAuthenticated: true, isLoading: false });
      } catch (error: any) {
        const message = error.response?.data?.message || 'Login failed';
        set({ error: message, isLoading: false });
        throw new Error(message);
      }
    },

    register: async (data) => {
      set({ isLoading: true, error: null });
      try {
        const response = await authService.register(data);
        const { user, token } = response.data.data;
        await SecureStore.setItemAsync('token', token);
        set({ user, token, isAuthenticated: true, isLoading: false });
      } catch (error: any) {
        const message = error.response?.data?.message || 'Registration failed';
        set({ error: message, isLoading: false });
        throw new Error(message);
      }
    },

    logout: async () => {
      try {
        await authService.logout();
      } catch (error) {
        // Ignore logout errors
      } finally {
        await SecureStore.deleteItemAsync('token');
        set({ user: null, token: null, isAuthenticated: false });
      }
    },

    checkAuth: async () => {
      const token = await SecureStore.getItemAsync('token');
      if (!token) {
        set({ isAuthenticated: false, user: null });
        return;
      }

      set({ isLoading: true });
      try {
        const response = await authService.me();
        set({ user: response.data.data.user, isAuthenticated: true, isLoading: false });
      } catch (error) {
        await SecureStore.deleteItemAsync('token');
        set({ user: null, token: null, isAuthenticated: false, isLoading: false });
      }
    },

    clearError: () => set({ error: null }),
  })
);