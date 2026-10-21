<script setup>
import FormulaireReabonnement from '../../components/abonnements/FormulaireReabonnement.vue'
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { ficheClient, modifierClient } from '../../services/clientsApi'
import { formaterDate } from '../../utils/dates'
import FormulaireClient from '../../components/clients/FormulaireClient.vue'
import ListeEquipements from '../../components/clients/ListeEquipements.vue'
import HistoriqueAbonnements from '../../components/clients/HistoriqueAbonnements.vue'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'

const route = useRoute()
const numclient = Number(route.params.numclient)

const fiche = ref(null)
const client = ref({ nom: '', prenom: '', adresse: '', telephone: '' })
const erreur = ref('')
const succes = ref('')

async function charger() {
  try {
    fiche.value = await ficheClient(numclient)
    client.value = { ...fiche.value.client }
  } catch (e) {
    erreur.value = e.message
  }
}

async function enregistrer() {
  erreur.value = ''
  succes.value = ''
  try {
    await modifierClient({ numclient, ...client.value })
    succes.value = 'Informations du client modifiées.'
    await charger()
  } catch (e) {
    erreur.value = e.message
  }
}

onMounted(charger)
</script>

<template>
  <section>
    <RouterLink to="/clients">Retour à la liste</RouterLink>
    <h1>Fiche client n° {{ numclient }}</h1>
    <MessageAlerte :message="erreur" type="erreur" />
    <MessageAlerte :message="succes" type="succes" />

    <template v-if="fiche">
      <form class="formulaire" @submit.prevent="enregistrer">
        <FormulaireClient v-model="client" />
        <button type="submit">Modifier les informations</button>
      </form>

      <h2>Installation</h2>
      <p v-if="!fiche.inscription">Aucune inscription (équipement reçu par transfert).</p>
      <p v-else-if="fiche.inscription.installe">
        Installée, équipements reçus le {{ formaterDate(fiche.inscription.date_reception) }}.
      </p>
      <p v-else>Installation en attente.</p>

      <h2>Équipements</h2>
      <ListeEquipements :equipements="fiche.equipements" />

      <h2>Abonnements</h2>
      <HistoriqueAbonnements :abonnements="fiche.abonnements" />
      <h2>Réabonner</h2>
      <FormulaireReabonnement :numclient="numclient" @enregistre="charger" />
    </template>
  </section>
</template>