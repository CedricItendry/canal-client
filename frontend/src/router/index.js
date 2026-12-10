import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import MainLayout from '../layouts/MainLayout.vue'
import ConnexionView from '../views/auth/ConnexionView.vue'
import BouquetsView from '../views/bouquets/BouquetsView.vue'
import NouvelleInscriptionView from '../views/inscriptions/NouvelleInscriptionView.vue'
import InstallationsEnAttenteView from '../views/inscriptions/InstallationsEnAttenteView.vue'
import ClientsView from '../views/clients/ClientsView.vue'
import FicheClientView from '../views/clients/FicheClientView.vue'
import TransfertView from '../views/clients/TransfertView.vue'
import SignalementsView from '../views/abonnements/SignalementsView.vue'
import AccueilView from '../views/accueil/AccueilView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/connexion', name: 'connexion', component: ConnexionView, meta: { public: true } },
    {
      path: '/',
      component: MainLayout,
      children: [
                { path: '', redirect: '/accueil' },
        { path: 'accueil', name: 'accueil', component: AccueilView },
        { path: 'bouquets', name: 'bouquets', component: BouquetsView },
        { path: 'inscriptions', redirect: '/inscriptions/nouvelle' },
        {
          path: 'inscriptions/nouvelle',
          name: 'inscription-nouvelle',
          component: NouvelleInscriptionView,
        },
        {
          path: 'inscriptions/en-attente',
          name: 'installations-en-attente',
          component: InstallationsEnAttenteView,
        },
        {
          path: '/parametres',
          name: 'parametres',
          component: () => import('../views/parametres/ParametresView.vue')
        },
        { path: 'clients', name: 'clients', component: ClientsView },
        { path: 'clients/:numclient(\\d+)', name: 'fiche-client', component: FicheClientView },
        { path: 'clients/transfert', name: 'transfert', component: TransfertView },
        { path: 'signalements', name: 'signalements', component: SignalementsView },
        {
         path: '/historique',
         name: 'historique',
         component: () => import('../views/historique/HistoriqueView.vue')
        },
        {
         path: '/abonnements/guichet',
         name: 'guichet',
         component: () => import('../views/abonnements/GuichetView.vue')
        }
      ],
    },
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
      return '/accueil'
  }
})

export default router