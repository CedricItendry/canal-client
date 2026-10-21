<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { listerBouquets } from '../../services/bouquetsApi'
import { transfererEquipement } from '../../services/clientsApi'
import { formaterMontant } from '../../utils/formats'
import { formaterDate } from '../../utils/dates'
import FormulaireClient from '../../components/clients/FormulaireClient.vue'
import ChoixBouquet from '../../components/abonnements/ChoixBouquet.vue'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'

const bouquets = ref([])
const equipements = ref({ carte: '', decodeur: '', kit: '', parabole: '' })
const client = ref({ nom: '', prenom: '', adresse: '', telephone: '' })
const codebq = ref('A')
const periodes = ref(1)
const montantRecu = ref(0)

const erreur = ref('')
const succes = ref('')
const nouveauClient = ref(null)

const montantDu = computed(() => {
  const bouquet = bouquets.value.find((b) => b.codebq === codebq.value)
  return bouquet ? Number(bouquet.prix) * (periodes.value || 0) : 0
})

watch(montantDu, (m) => {
  montantRecu.value = m
})

onMounted(async () => {
  try {
    bouquets.value = await listerBouquets()
  } catch (e) {
    erreur.value = e.message
  }
})

function reinitialiser() {
  equipements.value = { carte: '', decodeur: '', kit: '', parabole: '' }
  client.value = { nom: '', prenom: '', adresse: '', telephone: '' }
  codebq.value = 'A'
  periodes.value = 1
}

async function enregistrer() {
  erreur.value = ''
  succes.value = ''
  nouveauClient.value = null
  try {
    const resultat = await transfererEquipement({
      numeros: Object.values(equipements.value),
      client: client.value,
      codebq: codebq.value,
      nombre_periodes: periodes.value,
      montant_recu: montantRecu.value,
    })
    nouveauClient.value = resultat.numclient
    succes.value =
      `Transfert enregistré. Nouveau client n° ${resultat.numclient}, ` +
      `abonnement du ${formaterDate(resultat.date_debut)} au ${formaterDate(resultat.date_fin)}.`
    reinitialiser()
  } catch (e) {
    erreur.value = e.message
  }
}
</script>

<template>
  <section>
    <nav class="sous-menu">
      <RouterLink to="/clients">Liste des clients</RouterLink>
      <RouterLink to="/clients/transfert">Transfert d'équipement</RouterLink>
    </nav>

    <h1>Transfert d'équipement</h1>
    <MessageAlerte :message="erreur" type="erreur" />
    <MessageAlerte :message="succes" type="succes" />
    <RouterLink v-if="nouveauClient" :to="`/clients/${nouveauClient}`">
      Voir la fiche du nouveau client
    </RouterLink>

    <form class="formulaire" @submit.prevent="enregistrer">
      <fieldset>
        <legend>Équipements cédés (laisser vide ce qui n'est pas cédé)</legend>
        <label>Carte <input v-model="equipements.carte" /></label>
        <label>Décodeur <input v-model="equipements.decodeur" /></label>
        <label>Kit <input v-model="equipements.kit" /></label>
        <label>Parabole <input v-model="equipements.parabole" /></label>
      </fieldset>

      <FormulaireClient v-model="client" />

      <ChoixBouquet v-model:codebq="codebq" v-model:periodes="periodes" :bouquets="bouquets" />

      <fieldset>
        <legend>Paiement</legend>
        <p><strong>Montant dû : {{ formaterMontant(montantDu) }}</strong></p>
        <label>Montant reçu <input v-model.number="montantRecu" type="number" required /></label>
      </fieldset>

      <button type="submit">Enregistrer le transfert</button>
    </form>
  </section>
</template>