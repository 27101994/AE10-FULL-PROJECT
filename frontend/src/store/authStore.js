import { create } from 'zustand';
import { persist, createJSONStorage } from 'zustand/middleware';
import api from '../api/axios';

export const useAuthStore = create(
    persist(
        (set, get) => ({
            user: null,
            isAuthenticated: false,
            isLoading: false,
            error: null,
            isGuest: false,

            // Login with Email/Password
            login: async (userData) => { // Adapted to accept object {email, password} or just handle args
                const { email, password } = userData;
                set({ isLoading: true, error: null });
                try {
                    const response = await api.post('/login', { email, password });
                    console.log('Login response', response.data);
                    const { user, access_token } = response.data;

                    localStorage.setItem('auth_token', access_token);
                    set({
                        user,
                        isAuthenticated: true,
                        isLoading: false,
                        isGuest: false
                    });
                    return true;
                } catch (error) {
                    set({
                        isLoading: false,
                        error: error.response?.data?.message || 'Login failed'
                    });
                    return false;
                }
            },

            // Register
            register: async (name, email, password) => {
                set({ isLoading: true, error: null });
                try {
                    const response = await api.post('/register', { name, email, password });
                    const { user, access_token } = response.data;

                    localStorage.setItem('auth_token', access_token);
                    set({
                        user,
                        isAuthenticated: true,
                        isLoading: false,
                        isGuest: false
                    });
                    return true;
                } catch (error) {
                    set({
                        isLoading: false,
                        error: error.response?.data?.message || 'Registration failed'
                    });
                    return false;
                }
            },

            // Login as Guest
            loginAsGuest: () => {
                set({
                    user: { name: 'Guest Shooter', email: 'guest@example.com', role: 'guest' },
                    isAuthenticated: true,
                    isGuest: true
                });
            },

            // Logout
            logout: async () => {
                try {
                    await api.post('/logout');
                } catch (e) {
                    // Ignore logout errors
                }
                localStorage.removeItem('auth_token');
                set({ user: null, isAuthenticated: false, isGuest: false });
            },

            // Check Auth (Me) - Initialize app
            checkAuth: async () => {
                const token = localStorage.getItem('auth_token');
                if (!token) return;

                try {
                    const response = await api.get('/me');
                    set({ user: response.data, isAuthenticated: true, isGuest: false });
                } catch (error) {
                    localStorage.removeItem('auth_token');
                    set({ user: null, isAuthenticated: false });
                }
            },
        }),
        {
            name: 'auth-storage',
            storage: createJSONStorage(() => localStorage),
            partialize: (state) => ({ user: state.user, isAuthenticated: state.isAuthenticated, isGuest: state.isGuest }),
        }
    )
);