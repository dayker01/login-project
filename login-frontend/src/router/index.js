import { createRouter, createWebHistory } from 'vue-router'
import LoginView from '../views/LoginView.vue'
import MeView from '../views/MeView.vue'
import RegisterView from '../views/RegisterView.vue'
import EditProfileView from '../views/EditProfileView.vue'
import VerifyEmailView from '../views/VerifyEmailView.vue'

const routes = [
  {
    path: '/login',
    name: 'login',
    component: LoginView,
  },
  { path: '/me', 
    name: 'me',
    component: MeView 
  },
  {
    path: '/register',
    name: 'register',
    component: RegisterView
  },
  {
    path: '/edit-profile',
    name: 'edit-profile',
    component: EditProfileView
  },
  {
    path: '/verify-email',
    name: 'verify-email',
    component: VerifyEmailView
  },
]

export default createRouter({
  history: createWebHistory(),
  routes,
})
