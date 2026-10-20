<script setup>
import { formaterMontant } from '../../utils/formats'
import { formaterDate, etatAbonnement } from '../../utils/dates'
import TableauDonnees from '../commun/TableauDonnees.vue'

defineProps({
  abonnements: { type: Array, required: true },
})

const colonnes = [
  { cle: 'libelle', titre: 'Bouquet' },
  { cle: 'nombre_periodes', titre: 'Périodes' },
  { cle: 'montant_paye', titre: 'Montant payé' },
  { cle: 'date_debut', titre: 'Début' },
  { cle: 'date_fin', titre: 'Fin' },
  { cle: 'etat', titre: 'État' },
]
</script>

<template>
  <TableauDonnees :colonnes="colonnes" :lignes="abonnements" cle-ligne="numab">
    <template #cellule-montant_paye="{ ligne }">{{ formaterMontant(ligne.montant_paye) }}</template>
    <template #cellule-date_debut="{ ligne }">{{ formaterDate(ligne.date_debut) }}</template>
    <template #cellule-date_fin="{ ligne }">{{ formaterDate(ligne.date_fin) }}</template>
    <template #cellule-etat="{ ligne }">{{ etatAbonnement(ligne.date_fin) }}</template>
  </TableauDonnees>
</template>