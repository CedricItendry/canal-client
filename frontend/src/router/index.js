import { createRouter, createWebHistory } from 'vue-router'
import ConnexionView from '../views/auth/ConnexionView.vue'
import BouquetsView from '../views/bouquets/BouquetsView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/', redirect: '/connexion' },
    { path: '/connexion', name: 'connexion', component: ConnexionView },
    { path: '/bouquets', name: 'bouquets', component: BouquetsView },
  ],
})

export default router