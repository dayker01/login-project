<template>
    <v-container>
        <v-card>
            <v-card-title>Mi perfil</v-card-title>

            <v-card-text v-if="user">
                <p><strong>ID:</strong> {{ user.id }}</p>
                <p><strong>Email:</strong> {{ user.email }}</p>
            </v-card-text>
        </v-card>
        <v-btn color="error" @click="doLogout">
            Logout
        </v-btn>
    </v-container>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import api from '../services/api'
import { logout } from '../services/auth'
import { useRouter } from 'vue-router'

const router = useRouter()
const user = ref(null)

onMounted(async () => {
    const response = await api.get('/api/me')
    user.value = response.data
})

const doLogout = () => {
    logout()
    router.push('/login')
}
</script>
