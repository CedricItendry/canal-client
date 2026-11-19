<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import MenuPrincipal from '../components/layout/MenuPrincipal.vue'
import { LogOut } from 'lucide-vue-next'
import logo from '../assets/canal-logo.png'

const auth = useAuthStore()
const router = useRouter()

async function seDeconnecter() {
  await auth.deconnecter()
  router.push('/connexion')
}
</script>

<template>
  <div>
    <header class="entete">
      <img class="logo" :src="logo" alt="Canal+" />
      <MenuPrincipal />
      
      <button
        class="bouton-icone"
        aria-label="Déconnexion"
        title="Déconnexion"
        @click="seDeconnecter"
      >
        <LogOut :size="18" />
        <span class="texte-bouton">Déconnexion</span>
      </button>
    </header>
    
    <main class="contenu">
      <!-- L'animation est intégrée ici grâce à <Transition> -->
      <RouterView v-slot="{ Component, route }">
        <Transition name="slide-up" mode="out-in">
          <component :is="Component" :key="route.path" />
        </Transition>
      </RouterView>
    </main>
  </div>
</template>

<style scoped>
/* =========================================
   ANIMATION DES PAGES (Défilement bas -> haut)
   ========================================= */
.slide-up-enter-active,
.slide-up-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}

/* État de départ (quand la page arrive) */
.slide-up-enter-from {
  opacity: 0;
  transform: translateY(20px); /* La page commence 20px plus bas */
}

/* État de fin (quand la page s'en va) */
.slide-up-leave-to {
  opacity: 0;
  transform: translateY(-20px); /* La page s'efface en montant légèrement */
}
</style>