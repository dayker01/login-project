<template>
    <v-container class="fill-height" fluid>
        <v-row align="center" justify="center">
            <v-col cols="12" sm="8" md="4">
                <v-card>
                    <v-card-title class="d-flex align-center">

                        <v-btn icon="mdi-arrow-left" variant="text" @click="$router.back()" />

                        <span class="ml-2">
                            Register
                        </span>

                    </v-card-title>

                    <v-card-text>
                        <v-form ref="form" v-model="valid" @submit.prevent="register">
                            <v-text-field label="Email" v-model="email" type="email" required :rules="emailRules" />
                            <v-text-field label="Password" v-model="password" type="password" required
                                :rules="passwordRules" />
                            <v-text-field label="Name" v-model="name" type="text" :rules="nameRules" />
                            <v-text-field label="Last name" v-model="lastname" type="text" :rules="lastnameRules" />
                            <v-text-field label="Phone number" v-model="phone" type="text" :rules="phoneRules" />

                            <v-btn type="submit" color="primary" block :loading="loading" :disabled="loading || !valid">
                                Register
                            </v-btn>
                        </v-form>

                        <!-- <v-alert v-if="error" type="error" class="mt-3">
                            {{ error }}
                        </v-alert>

                        <v-alert v-if="success" type="success" class="mt-3">
                            {{ success }}
                        </v-alert> -->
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
import { useToast } from 'vue-toastification'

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
            success: null,
            valid: false,
            toast: null,

            emailRules: [
                v => !!v || 'Email is required',
                v => /.+@.+\..+/.test(v) || 'Email must be valid'
            ],

            passwordRules: [
                v => !!v || 'Password is required',
                v => v.length >= 6 || 'Minimum 6 characters'
            ],

            nameRules: [
                v => !!v || 'Name is required'
            ],

            lastnameRules: [
                v => !!v || 'Lastname is required'
            ],

            phoneRules: [
                v => !!v || 'Phone is required',
                v => /^(\+54)?[0-9]{10,13}$/.test(v) || 'Invalid Argentine phone number'
            ]
        }
    },

    methods: {
        async register() {
            this.error = null
            this.success = null
            this.loading = true
            this.toast = useToast()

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
                this.toast.success('User created successfully')
                setTimeout(() => {
                    this.$router.push('/login')
                }, 1500)
            } catch (e) {
                this.toast.error(
                    e.response?.data?.message || 'Registration failed'
                )
            } finally {
                this.loading = false
            }
        }
    }
}
</script>
