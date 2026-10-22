<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import MenuPrincipal from '../components/layout/MenuPrincipal.vue'
import { LogOut } from 'lucide-vue-next'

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
      <strong>Canal+ Clients</strong>
      <MenuPrincipal />
      <span>{{ auth.utilisateur?.nom }}</span>
      <button class="bouton-icone" @click="seDeconnecter">
        <LogOut :size="18" />
        Déconnexion
      </button>
    </header>
    <main class="contenu">
      <RouterView />
    </main>
  </div>
</template>
