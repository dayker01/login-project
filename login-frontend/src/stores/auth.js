import { defineStore } from 'pinia'
import api from '../services/api'

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        token: localStorage.getItem('token') || null,
        loading: false,
        error: null
    }),

    getters: {
        isAuthenticated: (state) => !!state.token
    },

    actions: {
        async login(email, password) {
            this.loading = true
            this.error = null

            try {
                const response = await api.post('/api/login', {
                    email,
                    password
                })

                this.token = response.data.token
                localStorage.setItem('token', this.token)

                await this.fetchUser()
            } catch (e) {
                this.error = e.response?.data?.message || 'Login failed'
                throw e
            } finally {
                this.loading = false
            }
        },

        async register(data) {
            this.loading = true
            this.error = null

            try {
                await api.post('/api/register', data)
            } catch (e) {
                this.error = e.response?.data?.message || 'Register failed'
                throw e
            } finally {
                this.loading = false
            }
        },

        async fetchUser() {
            try {
                const response = await api.get('/api/me')
                this.user = response.data
            } catch (e) {
                this.logout()
            }
        },

        logout() {
            this.user = null
            this.token = null
            localStorage.removeItem('token')
        }
    }
})
