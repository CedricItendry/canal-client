import { createRouter, createWebHistory } from 'vue-router'
import ConnexionView from '../views/auth/ConnexionView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/', redirect: '/connexion' },
    { path: '/connexion', name: 'connexion', component: ConnexionView },
  ],
})

export default router