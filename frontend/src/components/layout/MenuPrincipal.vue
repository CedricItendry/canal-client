<script setup>
import { Home, UserPlus, Users, Bell, Tv, Settings } from 'lucide-vue-next'
</script>

<template>
  <nav class="menu">
    <RouterLink to="/accueil">
      <Home :size="18" />
      <span>Accueil</span>
    </RouterLink>
    <RouterLink to="/inscriptions">
      <UserPlus :size="18" />
      <span>Inscriptions</span>
    </RouterLink>
    <RouterLink to="/clients">
      <Users :size="18" />
      <span>Clients</span>
    </RouterLink>
    <RouterLink to="/signalements">
      <Bell :size="18" />
      <span>Signalements</span>
    </RouterLink>
    <RouterLink to="/bouquets">
      <Tv :size="18" />
      <span>Bouquets</span>
    </RouterLink>
    <RouterLink to="/parametres">
      <Settings :size="18" />
      <span>Paramètres</span>
    </RouterLink>
  </nav>
</template>