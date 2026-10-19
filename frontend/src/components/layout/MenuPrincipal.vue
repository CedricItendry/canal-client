<script setup>
const onglets = [
  { nom: 'Accueil', chemin: '/accueil' },
  { nom: 'Inscriptions', chemin: '/inscriptions' },
  { nom: 'Clients', chemin: '/clients' },
  { nom: 'Signalements', chemin: '/signalements' },
  { nom: 'Bouquets', chemin: '/bouquets' },
]
</script>

<template>
  <nav class="menu">
    <RouterLink v-for="onglet in onglets" :key="onglet.chemin" :to="onglet.chemin">
      {{ onglet.nom }}
    </RouterLink>
  </nav>
</template>