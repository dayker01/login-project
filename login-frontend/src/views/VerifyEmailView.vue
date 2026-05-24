<template>
    <v-container class="fill-height" fluid>
        <v-row justify="center" align="center">
            <v-col cols="12" sm="8" md="4">

                <v-card>
                    <v-card-title>
                        Email Verification
                    </v-card-title>

                    <v-card-text>

                        <div v-if="loading">
                            Verifying account...
                        </div>

                        <v-alert v-if="success" type="success">
                            {{ success }}
                        </v-alert>

                        <v-alert v-if="error" type="error">
                            {{ error }}
                        </v-alert>

                        <v-btn v-if="success" color="primary" class="mt-3" block @click="$router.push('/login')">
                            Go to Login
                        </v-btn>

                    </v-card-text>
                </v-card>

            </v-col>
        </v-row>
    </v-container>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '../services/api'

const route = useRoute()

const loading = ref(true)
const success = ref(null)
const error = ref(null)

onMounted(async () => {

    const code = route.query.code

    if (!code) {

        error.value = 'Verification code not found'
        loading.value = false

        return
    }

    try {

        const response = await api.post('/api/verify-email', {
            code
        })

        success.value = response.data.message

    } catch (e) {

        error.value =
            e.response?.data?.message || 'Verification failed'

    } finally {

        loading.value = false
    }
})
</script>