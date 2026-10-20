<script setup>
import { ref, onMounted } from 'vue'
import { installationsEnAttente, confirmerInstallation } from '../../services/inscriptionsApi'
import { formaterDate } from '../../utils/dates'
import TableauDonnees from '../../components/commun/TableauDonnees.vue'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'

const colonnes = [
  { cle: 'numclient', titre: 'N° client' },
  { cle: 'nom', titre: 'Nom' },
  { cle: 'prenom', titre: 'Prénom' },
  { cle: 'telephone', titre: 'Téléphone' },
  { cle: 'date_inscription', titre: 'Inscrit le' },
  { cle: 'action', titre: '' },
]

const inscriptions = ref([])
const erreur = ref('')
const succes = ref('')

async function charger() {
  try {
    inscriptions.value = await installationsEnAttente()
  } catch (e) {
    erreur.value = e.message
  }
}

async function confirmer(numclient) {
  if (!window.confirm(`Confirmer l'installation du client ${numclient} ?`)) return

  erreur.value = ''
  succes.value = ''
  try {
    const resultat = await confirmerInstallation(numclient)
    succes.value = `Installation confirmée pour le client ${numclient} (réception le ${formaterDate(resultat.date_reception)}).`
    await charger()
  } catch (e) {
    erreur.value = e.message
  }
}

onMounted(charger)
</script>

<template>
  <section>
    <nav class="sous-menu">
      <RouterLink to="/inscriptions/nouvelle">Nouvelle inscription</RouterLink>
      <RouterLink to="/inscriptions/en-attente">Installations en attente</RouterLink>
    </nav>

    <h1>Installations en attente</h1>
    <MessageAlerte :message="erreur" type="erreur" />
    <MessageAlerte :message="succes" type="succes" />

    <TableauDonnees :colonnes="colonnes" :lignes="inscriptions" cle-ligne="numclient">
      <template #cellule-date_inscription="{ ligne }">
        {{ formaterDate(ligne.date_inscription) }}
      </template>
      <template #cellule-action="{ ligne }">
        <button @click="confirmer(ligne.numclient)">Confirmer</button>
      </template>
    </TableauDonnees>
  </section>
</template>