import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import ConnexionView from '../views/auth/ConnexionView.vue'
import BouquetsView from '../views/bouquets/BouquetsView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/', redirect: '/bouquets' },
    { path: '/connexion', name: 'connexion', component: ConnexionView, meta: { public: true } },
    { path: '/bouquets', name: 'bouquets', component: BouquetsView },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()

  if (!auth.sessionVerifiee) {
    await auth.verifierSession()
  }

  if (!to.meta.public && !auth.utilisateur) {
    return '/connexion'
  }

  if (to.name === 'connexion' && auth.utilisateur) {
    return '/bouquets'
  }
})

export default router