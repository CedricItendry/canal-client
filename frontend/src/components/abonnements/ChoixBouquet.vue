<script setup>
import { formaterMontant } from '../../utils/formats'

defineProps({
  bouquets: { type: Array, required: true },
})

const codebq = defineModel('codebq', { type: String })
const periodes = defineModel('periodes', { type: Number })
</script>

<template>
  <fieldset>
    <legend>Abonnement</legend>
    <label>
      Bouquet
      <select v-model="codebq">
        <option v-for="b in bouquets" :key="b.codebq" :value="b.codebq">
          {{ b.libelle }} ({{ formaterMontant(b.prix) }})
        </option>
      </select>
    </label>
    <label>
      Nombre de périodes (30 jours chacune)
      <input v-model.number="periodes" type="number" min="1" required />
    </label>
  </fieldset>
</template>