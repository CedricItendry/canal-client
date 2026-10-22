<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { listerBouquets } from '../../services/bouquetsApi'
import { parametresInscription, creerInscription } from '../../services/inscriptionsApi'
import { formaterMontant } from '../../utils/formats'
import FormulaireClient from '../../components/clients/FormulaireClient.vue'
import ChoixBouquet from '../../components/abonnements/ChoixBouquet.vue'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'
import { Plus, Clock } from 'lucide-vue-next'

const bouquets = ref([])
const prixEquipement = ref(0)

const client = ref({ nom: '', prenom: '', adresse: '', telephone: '' })
const codebq = ref('A')
const periodes = ref(1)
const equipements = ref({ carte: '', decodeur: '', kit: '', parabole: '' })
const montantRecu = ref(0)

const erreur = ref('')
const succes = ref('')

const montantAbonnement = computed(() => {
  const bouquet = bouquets.value.find((b) => b.codebq === codebq.value)
  return bouquet ? Number(bouquet.prix) * (periodes.value || 0) : 0
})
const total = computed(() => prixEquipement.value + montantAbonnement.value)

watch(total, (t) => {
  montantRecu.value = t
})

onMounted(async () => {
  try {
    bouquets.value = await listerBouquets()
    prixEquipement.value = (await parametresInscription()).prix_equipement
  } catch (e) {
    erreur.value = e.message
  }
})

function reinitialiser() {
  client.value = { nom: '', prenom: '', adresse: '', telephone: '' }
  equipements.value = { carte: '', decodeur: '', kit: '', parabole: '' }
  codebq.value = 'A'
  periodes.value = 1
}

async function enregistrer() {
  erreur.value = ''
  succes.value = ''
  try {
    const recu = await creerInscription({
      client: client.value,
      codebq: codebq.value,
      nombre_periodes: periodes.value,
      equipements: equipements.value,
      montant_recu: montantRecu.value,
    })
    succes.value = `Inscription enregistrée. Numéro client : ${recu.numclient}`
    reinitialiser()
  } catch (e) {
    erreur.value = e.message
  }
}
</script>

<template>
  <section>
    <nav class="sous-menu">
      <RouterLink to="/inscriptions/nouvelle"><Plus :size="16" /> Nouvelle inscription</RouterLink>
      <RouterLink to="/inscriptions/en-attente"><Clock :size="16" /> Installations en attente</RouterLink>    </nav>
    <h1>Nouvelle inscription</h1>
    <MessageAlerte :message="erreur" type="erreur" />
    <MessageAlerte :message="succes" type="succes" />

    <form class="formulaire" @submit.prevent="enregistrer">
      <FormulaireClient v-model="client" />

      <fieldset>
        <legend>Équipement</legend>
        <label>Carte (14 chiffres) <input v-model="equipements.carte" required /></label>
        <label>Décodeur <input v-model="equipements.decodeur" required /></label>
        <label>Kit <input v-model="equipements.kit" required /></label>
        <label>Parabole <input v-model="equipements.parabole" required /></label>
      </fieldset>

      <ChoixBouquet v-model:codebq="codebq" v-model:periodes="periodes" :bouquets="bouquets" />

      <fieldset>
        <legend>Paiement</legend>
        <p>Équipement complet : {{ formaterMontant(prixEquipement) }}</p>
        <p>Abonnement : {{ formaterMontant(montantAbonnement) }}</p>
        <p><strong>Montant dû : {{ formaterMontant(total) }}</strong></p>
        <label>Montant reçu <input v-model.number="montantRecu" type="number" required /></label>
      </fieldset>

      <button type="submit">Enregistrer l'inscription</button>
    </form>
  </section>
</template>