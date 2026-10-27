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
      <span class="nom-agent">{{ auth.utilisateur?.nom }}</span>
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
      <RouterView />
    </main>
  </div>
</template>
