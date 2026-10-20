<script setup>
import { formaterNumeroCarte } from '../../utils/formats'

defineProps({
  equipements: { type: Array, required: true },
})

const libelles = { carte: 'Carte', decodeur: 'Décodeur', kit: 'Kit', parabole: 'Parabole' }

function numero(e) {
  return e.type_equipement === 'carte' ? formaterNumeroCarte(e.numero) : e.numero
}
</script>

<template>
  <ul>
    <li v-for="e in equipements" :key="e.numero">
      <strong>{{ libelles[e.type_equipement] }}</strong> : {{ numero(e) }}
    </li>
  </ul>
</template>