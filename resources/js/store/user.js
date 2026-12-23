import { defineStore } from 'pinia';
import axios from 'axios'

export const useUserStore = defineStore('user', {
    state: () => ({
        user: null,
        token: null,
        isAuthenticated: false
    }),
    actions: {
        async login({ email, password }) {
            const response = await axios.post('/api/login', { email, password })

            this.user = response.data.user
            this.token = response.data.token
            this.isAuthenticated = true
            
            localStorage.setItem('token', response.data.token)
        },

       async logout() {
            await axios.post('/api/logout')

            this.user = null
            this.token = null
            this.isAuthenticated = false
            localStorage.removeItem('token')
        },
        
        async fetchUserProfile() {

            const token = localStorage.getItem('token')
            
            if(token){
                const response = await axios.get('/api/profile', {
                    headers: { 
                        Authorization: `Bearer ${localStorage.getItem('token')}`,
                        Accept: 'application/json',
                    }
                })
                
                this.isAuthenticated = true
                this.user = response.data;

                return response.data;
            }
        },

        async updateProfile(data) {
            const response = await axios.post('/api/profile', data, {
                headers: { 
                    'Content-Type': 'multipart/form-data',
                    Authorization: `Bearer ${localStorage.getItem('token')}`,
                    Accept: 'application/json',
                }
            })

            this.user = response.data
            return response.data;
        }
    }
})