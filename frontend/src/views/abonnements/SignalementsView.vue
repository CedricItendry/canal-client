<script setup>
import { ref, onMounted } from 'vue'
import { signalements } from '../../services/abonnementsApi'
import { formaterDate } from '../../utils/dates'
import TableauDonnees from '../../components/commun/TableauDonnees.vue'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'

const colonnesAPrevenir = [
  { cle: 'numclient', titre: 'N° client' },
  { cle: 'nom', titre: 'Nom' },
  { cle: 'prenom', titre: 'Prénom' },
  { cle: 'telephone', titre: 'Téléphone' },
  { cle: 'date_fin', titre: 'Fin' },
  { cle: 'jours_restants', titre: 'Jours restants' },
  { cle: 'action', titre: '' },
]

const colonnesARappeler = [
  { cle: 'numclient', titre: 'N° client' },
  { cle: 'nom', titre: 'Nom' },
  { cle: 'prenom', titre: 'Prénom' },
  { cle: 'telephone', titre: 'Téléphone' },
  { cle: 'date_fin', titre: 'Expiré le' },
  { cle: 'action', titre: '' },
]

const listes = ref({ a_prevenir: [], a_rappeler: [] })
const erreur = ref('')

onMounted(async () => {
  try {
    listes.value = await signalements()
  } catch (e) {
    erreur.value = e.message
  }
})
</script>

<template>
  <section>
    <h1>Signalements</h1>
    <MessageAlerte :message="erreur" type="erreur" />

    <h2>À prévenir (il reste 1 ou 2 jours)</h2>
    <TableauDonnees :colonnes="colonnesAPrevenir" :lignes="listes.a_prevenir" cle-ligne="numclient">
      <template #cellule-date_fin="{ ligne }">{{ formaterDate(ligne.date_fin) }}</template>
      <template #cellule-action="{ ligne }">
        <RouterLink :to="`/clients/${ligne.numclient}`">Voir la fiche</RouterLink>
      </template>
    </TableauDonnees>

    <h2>À rappeler (abonnement expiré hier)</h2>
    <TableauDonnees :colonnes="colonnesARappeler" :lignes="listes.a_rappeler" cle-ligne="numclient">
      <template #cellule-date_fin="{ ligne }">{{ formaterDate(ligne.date_fin) }}</template>
      <template #cellule-action="{ ligne }">
        <RouterLink :to="`/clients/${ligne.numclient}`">Voir la fiche</RouterLink>
      </template>
    </TableauDonnees>
  </section>
</template>