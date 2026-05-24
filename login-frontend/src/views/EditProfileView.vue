<template>
    <v-container class="fill-height" fluid>
        <v-row justify="center" align="center">
            <v-col cols="12" sm="8" md="4">

                <v-card>
                    <v-card-title class="d-flex align-center">

                        <v-btn icon="mdi-arrow-left" variant="text" @click="$router.back()" />

                        <span class="ml-2">
                            Edit Profile
                        </span>

                    </v-card-title>

                    <v-card-text>
                        <v-form @submit.prevent="updateProfile">

                            <v-text-field v-model="password" label="New Password" type="password" />

                            <v-text-field v-model="name" label="Name" />

                            <v-text-field v-model="lastname" label="Lastname" />

                            <v-text-field v-model="phone" label="Phone" />

                            <v-btn type="submit" color="primary" block :loading="loading">
                                Save Changes
                            </v-btn>

                        </v-form>

                        <v-alert v-if="success" type="success" class="mt-3">
                            {{ success }}
                        </v-alert>

                        <v-alert v-if="error" type="error" class="mt-3">
                            {{ error }}
                        </v-alert>

                    </v-card-text>
                </v-card>

            </v-col>
        </v-row>
    </v-container>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import api from '../services/api'

const router = useRouter()
const authStore = useAuthStore()

const name = ref('')
const password = ref('')
const lastname = ref('')
const phone = ref('')

const loading = ref(false)
const error = ref(null)
const success = ref(null)

onMounted(async () => {

    // Si no tenemos user en pinia, pedirlo al backend
    if (!authStore.user) {
        await authStore.fetchUser()
    }

    // Cargar datos en el form
    name.value = authStore.user.name
    lastname.value = authStore.user.lastname
    phone.value = authStore.user.phone
})

const updateProfile = async () => {

    loading.value = true
    error.value = null
    success.value = null

    try {

        await api.put('/api/me', {
            password: password.value,
            name: name.value,
            lastname: lastname.value,
            phone: phone.value
        })

        // Actualizar usuario en pinia
        await authStore.fetchUser()

        success.value = 'Profile updated successfully'

        setTimeout(() => {
            router.push('/me')
        }, 1500)

    } catch (e) {

        error.value =
            e.response?.data?.message || 'Update failed'

    } finally {

        loading.value = false
    }
}
</script>