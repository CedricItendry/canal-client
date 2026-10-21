<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { listerBouquets } from '../../services/bouquetsApi'
import { reabonner } from '../../services/abonnementsApi'
import { formaterMontant } from '../../utils/formats'
import { formaterDate } from '../../utils/dates'
import ChoixBouquet from './ChoixBouquet.vue'
import MessageAlerte from '../commun/MessageAlerte.vue'

const props = defineProps({
  numclient: { type: Number, required: true },
})
const emit = defineEmits(['enregistre'])

const bouquets = ref([])
const codebq = ref('A')
const periodes = ref(1)
const montantRecu = ref(0)
const erreur = ref('')
const succes = ref('')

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

async function enregistrer() {
  erreur.value = ''
  succes.value = ''
  try {
    const resultat = await reabonner({
      numclient: props.numclient,
      codebq: codebq.value,
      nombre_periodes: periodes.value,
      montant_recu: montantRecu.value,
    })
    succes.value = resultat.date_debut
      ? `Réabonnement enregistré : du ${formaterDate(resultat.date_debut)} au ${formaterDate(resultat.date_fin)}.`
      : "Réabonnement enregistré : les dates seront fixées à la confirmation de l'installation."
    emit('enregistre')
  } catch (e) {
    erreur.value = e.message
  }
}
</script>

<template>
  <form class="formulaire" @submit.prevent="enregistrer">
    <MessageAlerte :message="erreur" type="erreur" />
    <MessageAlerte :message="succes" type="succes" />

    <ChoixBouquet v-model:codebq="codebq" v-model:periodes="periodes" :bouquets="bouquets" />

    <fieldset>
      <legend>Paiement</legend>
      <p><strong>Montant dû : {{ formaterMontant(montantDu) }}</strong></p>
      <label>Montant reçu <input v-model.number="montantRecu" type="number" required /></label>
    </fieldset>

    <button type="submit">Enregistrer le réabonnement</button>
  </form>
</template>