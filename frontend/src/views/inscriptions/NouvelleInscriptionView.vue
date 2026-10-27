<script setup>
import { ref, computed, onMounted } from 'vue'
import { parametresInscription, creerInscription } from '../../services/inscriptionsApi'
import { listerBouquets } from '../../services/bouquetsApi'
import FormulaireClient from '../../components/clients/FormulaireClient.vue'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'
import { UserPlus, Save } from 'lucide-vue-next'

const client = ref({ nom: '', prenom: '', adresse: '', telephone: '' })
const equipements = ref({ carte: '', decodeur: '', kit: '', parabole: '' })
const codebq = ref('A')
const nombrePeriodes = ref(1)
const montantRecu = ref('')

const prixEquipement = ref(0)
const bouquets = ref([])
const erreur = ref('')
const succes = ref('')
const chargement = ref(false)
const formulaireClientRef = ref(null)

const bouquetSelectionne = computed(() =>
  bouquets.value.find(b => b.codebq === codebq.value)
)
const montantDu = computed(() => {
  if (!bouquetSelectionne.value) return prixEquipement.value
  return prixEquipement.value + bouquetSelectionne.value.prix * nombrePeriodes.value
})

onMounted(async () => {
  try {
    const p = await parametresInscription()
    prixEquipement.value = p.prix_equipement
    bouquets.value = await listerBouquets()
    montantRecu.value = montantDu.value
  } catch (e) {
    erreur.value = 'Chargement impossible : ' + e.message
  }
})

async function enregistrer() {
  erreur.value = ''
  succes.value = ''

  if (formulaireClientRef.value) {
    formulaireClientRef.value.marquerToutTouche()
    if (formulaireClientRef.value.aDesErreurs) {
      erreur.value = 'Veuillez corriger les erreurs dans les informations du client.'
      return
    }
  }

  if (Number(montantRecu.value) !== montantDu.value) {
    erreur.value = `Le montant reçu doit être exactement de ${montantDu.value} Ar.`
    return
  }

  chargement.value = true
  try {
    const r = await creerInscription({
      client: client.value,
      codebq: codebq.value,
      nombre_periodes: nombrePeriodes.value,
      montant_recu: Number(montantRecu.value),
      equipements: equipements.value
    })
    succes.value = 'Inscription réussie ! Numéro client : ' + r.numclient
    client.value = { nom: '', prenom: '', adresse: '', telephone: '' }
    equipements.value = { carte: '', decodeur: '', kit: '', parabole: '' }
    nombrePeriodes.value = 1
    montantRecu.value = montantDu.value
  } catch (e) {
    erreur.value = e.message
  } finally {
    chargement.value = false
  }
}
</script>

<template>
  <div>
<h1 style="text-align: center; margin-bottom: 1.5rem;">
  <UserPlus :size="24" style="vertical-align: middle; margin-right: 8px;" />
  Nouvelle inscription
</h1>

    <MessageAlerte v-if="erreur" type="erreur" :message="erreur" />
    <MessageAlerte v-if="succes" type="succes" :message="succes" />

    <form class="formulaire" @submit.prevent="enregistrer">
      <FormulaireClient ref="formulaireClientRef" v-model="client" />

      <fieldset>
        <legend>Équipements (4 numéros)</legend>
        <label>Numéro de carte (14 chiffres)
          <input v-model="equipements.carte" required maxlength="14" />
        </label>
        <label>Numéro décodeur
          <input v-model="equipements.decodeur" required />
        </label>
        <label>Numéro kit
          <input v-model="equipements.kit" required />
        </label>
        <label>Numéro parabole
          <input v-model="equipements.parabole" required />
        </label>
      </fieldset>

      <fieldset>
        <legend>Abonnement</legend>
        <label>Bouquet
          <select v-model="codebq">
            <option v-for="b in bouquets" :key="b.codebq" :value="b.codebq">
              {{ b.libelle }} — {{ b.prix }} Ar
            </option>
          </select>
        </label>
        <label>Nombre de périodes (30 jours)
          <input v-model.number="nombrePeriodes" type="number" min="1" required />
        </label>
      </fieldset>

      <fieldset>
        <legend>Paiement</legend>
        <p>Montant à payer : <strong>{{ montantDu }} Ar</strong></p>
        <label>Montant reçu (Ar)
          <input v-model="montantRecu" type="number" required />
        </label>
      </fieldset>

      <button type="submit" :disabled="chargement">
        <Save :size="18" />
        <span>{{ chargement ? 'Enregistrement…' : "Enregistrer l'inscription" }}</span>
      </button>
    </form>
  </div>
</template>