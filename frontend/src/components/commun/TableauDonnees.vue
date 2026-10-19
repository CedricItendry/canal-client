<script setup>
defineProps({
  colonnes: { type: Array, required: true },
  lignes: { type: Array, required: true },
  cleLigne: { type: String, required: true },
})
</script>

<template>
  <table class="tableau">
    <thead>
      <tr>
        <th v-for="c in colonnes" :key="c.cle">{{ c.titre }}</th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="ligne in lignes" :key="ligne[cleLigne]">
        <td v-for="c in colonnes" :key="c.cle">
          <slot :name="'cellule-' + c.cle" :ligne="ligne">{{ ligne[c.cle] }}</slot>
        </td>
      </tr>
      <tr v-if="lignes.length === 0">
        <td :colspan="colonnes.length" class="vide">Aucune donnée.</td>
      </tr>
    </tbody>
  </table>
</template>