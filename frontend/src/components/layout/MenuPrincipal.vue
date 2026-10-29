<script setup>
import { House, UserPlus, Users, Bell, Tv } from 'lucide-vue-next'

const onglets = [
  { nom: 'Accueil', chemin: '/accueil', icone: House },
  { nom: 'Inscriptions', chemin: '/inscriptions', icone: UserPlus },
  { nom: 'Clients', chemin: '/clients', icone: Users },
  { nom: 'Signalements', chemin: '/signalements', icone: Bell },
  { nom: 'Bouquets', chemin: '/bouquets', icone: Tv },
]
</script>

<template>
  <nav class="menu">
    <RouterLink v-for="onglet in onglets" :key="onglet.chemin" :to="onglet.chemin">
      <component :is="onglet.icone" :size="26" />
      <span>{{ onglet.nom }}</span>
    </RouterLink>
    <RouterLink to="/parametres" class="lien-parametres">
      <Settings :size="20" />
    </RouterLink>
  </nav>
</template>