<script setup>
const client = defineModel({ type: Object, required: true })
</script>

<template>
  <fieldset>
    <legend>Client</legend>
    <label>Nom <input v-model="client.nom" required /></label>
    <label>Prénom <input v-model="client.prenom" required /></label>
    <label>Adresse <input v-model="client.adresse" required /></label>
    <label>Téléphone <input v-model="client.telephone" required /></label>
  </fieldset>
</template>