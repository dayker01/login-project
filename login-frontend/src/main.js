/**
 * main.js
 *
 * Bootstraps Vuetify and other plugins then mounts the App`
 */

// Plugins
import { registerPlugins } from '@/plugins'

// Components
import App from './App.vue'

// Composables
import { createApp } from 'vue'

// Styles
import 'unfonts.css'

import { createPinia } from 'pinia'
import router from './router'

import Toast from "vue-toastification";

// Import the styles for toastification
import "vue-toastification/dist/index.css";

const app = createApp(App)

registerPlugins(app)

app.use(createPinia())

app.use(router)

app.use(Toast)

app.mount('#app')
