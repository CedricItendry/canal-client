<script setup>
import { ref, onMounted } from 'vue'
import { listerBouquets } from '../../services/bouquetsApi'
import { formaterMontant } from '../../utils/formats'
import TableauDonnees from '../../components/commun/TableauDonnees.vue'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'

const colonnes = [
  { cle: 'codebq', titre: 'Code' },
  { cle: 'libelle', titre: 'Bouquet' },
  { cle: 'nb_chaines', titre: 'Chaînes' },
  { cle: 'prix', titre: 'Prix' },
]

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
  <section>
    <h1>Bouquets</h1>
    <MessageAlerte :message="erreur" type="erreur" />
    <TableauDonnees v-if="!erreur" :colonnes="colonnes" :lignes="bouquets" cle-ligne="codebq">
      <template #cellule-prix="{ ligne }">{{ formaterMontant(ligne.prix) }}</template>
    </TableauDonnees>
  </section>
</template>