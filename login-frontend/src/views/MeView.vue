<template>
    <v-container>
        <v-card>
            <v-card-title>Mi perfil</v-card-title>

            <v-card-text v-if="authStore.user">
                <p><strong>ID:</strong> {{ authStore.user.id }}</p>
                <p><strong>Email:</strong> {{ authStore.user.email }}</p>
                <p><strong>Name:</strong> {{ authStore.user.name }}</p>
                <p><strong>Last Name:</strong> {{ authStore.user.lastname }}</p>
                <p><strong>Phone number:</strong> {{ authStore.user.phone }}</p>
            </v-card-text>
        </v-card>

        <v-btn color="error" @click="doLogout">
            Logout
        </v-btn>

        <v-btn color="primary" class="mr-2" @click="$router.push('/edit-profile')">
            Edit Profile
        </v-btn>

    </v-container>
</template>

<script setup>
import { onMounted, ref } from 'vue'
//import api from '../services/api'
//import { logout } from '../services/auth'
import { useRouter } from 'vue-router'

import { useAuthStore } from '../stores/auth'

const authStore = useAuthStore()

const router = useRouter()
const user = ref(null)

// SIN PINIA
// onMounted(async () => {
//     const response = await api.get('/api/me')
//     user.value = response.data
// })

// const doLogout = () => {
//     logout()
//     router.push('/login')
// }

// CON PINIA
onMounted(() => {
    if (!authStore.user) {
        authStore.fetchUser()
    }
})

const doLogout = () => {
    authStore.logout()
    router.push('/login')
}
</script>
