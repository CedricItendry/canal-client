<script setup>
import { ref, onMounted } from 'vue'
import { listerBouquets } from '../../services/bouquetsApi'
import { formaterMontant } from '../../utils/formats'

const bouquets = ref([])
const erreur = ref('')

onMounted(async () => {
  try {
    bouquets.value = await listerBouquets()
  } catch (e) {
    erreur.value = e.message
  }
})
</script>

<template>
  <main>
    <h1>Bouquets</h1>
    <p v-if="erreur">{{ erreur }}</p>
    <table v-else>
      <thead>
        <tr>
          <th>Code</th>
          <th>Bouquet</th>
          <th>Chaînes</th>
          <th>Prix</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="b in bouquets" :key="b.codebq">
          <td>{{ b.codebq }}</td>
          <td>{{ b.libelle }}</td>
          <td>{{ b.nb_chaines }}</td>
          <td>{{ formaterMontant(b.prix) }}</td>
        </tr>
      </tbody>
    </table>
  </main>
</template>