<template>
    <!-- <v-alert v-if="error" type="error">
        {{ error }}
    </v-alert> -->
    <v-container class="fill-height d-flex align-center justify-center">
        <v-card width="400">
            <v-card-title>Welcome!</v-card-title>

            <v-card-text>
                <v-form ref="form" v-model="valid" @submit.prevent="login">
                    <v-text-field v-model="email" label="Email" :rules="emailRules" />
                    <v-text-field v-model="password" label="Password" type="password" :rules="passwordRules" />
                </v-form>
            </v-card-text>

            <v-card-actions>
                <v-btn color="primary" block @click="login" :loading="authStore.loading"
                    :disabled="authStore.loading || !valid">
                    Login
                </v-btn>
            </v-card-actions>
            <v-card-actions>
                <v-btn variant="text" class="mt-2" @click="$router.push('/register')">
                    Register
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-container>
</template>

<script setup>
import { ref } from 'vue'
// import api from '../services/api'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useToast } from 'vue-toastification'

const toast = useToast()
const authStore = useAuthStore()
const router = useRouter()
const email = ref('')
const password = ref('')
const error = ref(null)
const valid = ref(false)

const emailRules = [
    v => !!v || 'Email is required',
    v => /.+@.+\..+/.test(v) || 'Email must be valid'
]

const passwordRules = [
    v => !!v || 'Password is required',
    v => v.length >= 6 || 'Minimum 6 characters'
]

const login = async () => {
    // SIN PINIA
    // try {
    //     const response = await api.post('/api/login', {
    //         email: email.value,
    //         password: password.value,
    //     })

    //     localStorage.setItem('token', response.data.token)
    //     router.push('/me')
    // } catch (e) {
    //     error.value = 'Login incorrecto'
    // }

    // CON PINIA
    try {
        await authStore.login(email.value, password.value)
        router.push('/me')
        toast.success('Login successful')
    } catch (e) {
        toast.error(authStore.error)
    }
}
</script>
