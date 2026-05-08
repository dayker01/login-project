<template>
    <v-container class="fill-height" fluid>
        <v-row align="center" justify="center">
            <v-col cols="12" sm="8" md="4">
                <v-card>
                    <v-card-title class="text-h6">
                        Register
                    </v-card-title>

                    <v-card-text>
                        <v-form @submit.prevent="register">
                            <v-text-field label="Email" v-model="email" type="email" required />
                            <v-text-field label="Password" v-model="password" type="password" required />
                            <v-text-field label="Name" v-model="name" type="text" required />
                            <v-text-field label="Lastname" v-model="lastname" type="text" required />
                            <v-text-field label="Phone" v-model="phone" type="text" required />

                            <v-btn type="submit" color="primary" block :loading="loading">
                                Register
                            </v-btn>
                        </v-form>

                        <v-alert v-if="error" type="error" class="mt-3">
                            {{ error }}
                        </v-alert>

                        <v-alert v-if="success" type="success" class="mt-3">
                            {{ success }}
                        </v-alert>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>
    </v-container>
</template>

<!-- Composition API -->
<!-- <script setup>
import { ref } from 'vue'
import api from '../services/api'
import { useRouter } from 'vue-router'

const email = ref('')
const password = ref('')
const loading = ref(false)
const error = ref(null)
const success = ref(null)

const router = useRouter()

const register = async () => {
    error.value = null
    success.value = null
    loading.value = true

    try {
        await api.post('/api/register', {
            email: email.value,
            password: password.value
        })

        success.value = 'User created successfully'

        setTimeout(() => {
            router.push('/login')
        }, 1500)

    } catch (e) {
        error.value = e.response?.data?.message || 'Registration failed'
    } finally {
        loading.value = false
    }
}
</script> -->

<!-- Options API -->
<script>
import api from '../services/api'
import { useAuthStore } from '../stores/auth'

export default {
    name: 'RegisterView',

    data() {
        return {
            email: '',
            password: '',
            name: '',
            lastname: '',
            phone: '',
            loading: false,
            error: null,
            success: null
        }
    },

    methods: {
        async register() {
            this.error = null
            this.success = null
            this.loading = true

            // SIN PINIA
            // try {
            //     await api.post('/api/register', {
            //         email: this.email,
            //         password: this.password
            //     })

            //     this.success = 'User created successfully'

            //     setTimeout(() => {
            //         this.$router.push('/login')
            //     }, 1500)

            // } catch (e) {
            //     this.error =
            //         e.response?.data?.message || 'Registration failed'
            // } finally {
            //     this.loading = false
            // }

            // CON PINIA    
            try {
                const authStore = useAuthStore()
                await authStore.register({
                    email: this.email,
                    password: this.password,
                    name: this.name,
                    lastname: this.lastname,
                    phone: this.phone
                })
                this.success = 'User created successfully'
                setTimeout(() => {
                    this.$router.push('/login')
                }, 1500)
            } catch (e) {
                this.error = e.response?.data?.message || 'Registration failed'
            } finally {
                this.loading = false
            }
        }
    }
}
</script>
