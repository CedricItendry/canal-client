<script setup>
import { Home, UserPlus, Users, Bell, Tv, Settings, FileText, Store } from 'lucide-vue-next'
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
    <RouterLink to="/abonnements/guichet">
      <Store :size="18" /> <!-- Importe Store depuis lucide -->
      <span>Réabonnements</span>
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
    <RouterLink to="/historique">
    <FileText :size="18" />
      <span>Historique</span>
    </RouterLink>
  </nav>
</template>