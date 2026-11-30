<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { reabonner } from '../../services/abonnementsApi'
import { listerBouquets } from '../../services/bouquetsApi'
import { formaterMontant } from '../../utils/formats'
import { useToastStore } from '../../stores/toast'
import { Save, Calendar, CreditCard } from 'lucide-vue-next'

const props = defineProps({ numclient: { type: Number, required: true } })
const emit = defineEmits(['enregistre'])
const toast = useToastStore()

const bouquets = ref([])
const codebq = ref('A')
const nombrePeriodes = ref(1)
const dateDebut = ref('')
const montantRecu = ref('')
const chargement = ref(false)

function getDateDemain() {
  const demain = new Date()
  demain.setDate(demain.getDate() + 1)
  return demain.toISOString().split('T')[0]
}

onMounted(async () => {
  try {
    bouquets.value = await listerBouquets()
    dateDebut.value = getDateDemain()
    montantRecu.value = montantAttendu.value
  } catch (e) {
    toast.erreur("Erreur lors du chargement des bouquets.")
  }
})

const bouquetSelectionne = computed(() => bouquets.value.find(b => b.codebq === codebq.value))
const montantAttendu = computed(() => !bouquetSelectionne.value ? 0 : bouquetSelectionne.value.prix * nombrePeriodes.value)

const dateFinCalculee = computed(() => {
  if (!dateDebut.value || !nombrePeriodes.value) return ''
  const date = new Date(dateDebut.value)
  date.setDate(date.getDate() + (nombrePeriodes.value * 30))
  return date.toISOString().split('T')[0]
})

watch([bouquetSelectionne, nombrePeriodes], () => {
  montantRecu.value = montantAttendu.value
})

async function enregistrer() {
  if (Number(montantRecu.value) !== montantAttendu.value) {
    toast.erreur(`Le montant reçu doit être exactement de ${formaterMontant(montantAttendu.value)}.`)
    return
  }

  chargement.value = true
  try {
    await reabonner({
      numclient: props.numclient,
      codebq: codebq.value,
      nombre_periodes: nombrePeriodes.value,
      montant_recu: Number(montantRecu.value),
      date_debut: dateDebut.value
    })
    
    toast.succes('Réabonnement enregistré avec succès !')
    emit('enregistre')
    
    nombrePeriodes.value = 1
    dateDebut.value = getDateDemain()
    montantRecu.value = montantAttendu.value
  } catch (e) {
    toast.erreur(e.message)
  } finally {
    chargement.value = false
  }
}
</script>

<template>
  <div class="carte-reabonnement">
    <form @submit.prevent="enregistrer" class="formulaire-reabonnement">
      <div class="grille-reabonnement">
        <label class="champ">
          Bouquet
          <select v-model="codebq">
            <option v-for="b in bouquets" :key="b.codebq" :value="b.codebq">{{ b.libelle }} - {{ formaterMontant(b.prix) }}</option>
          </select>
        </label>
        <label class="champ">
          Nombre de périodes (30j)
          <input v-model.number="nombrePeriodes" type="number" min="1" required />
        </label>
        <label class="champ">
          Date de début
          <div class="input-icone">
            <Calendar :size="18" class="icone" />
            <input v-model="dateDebut" type="date" required />
          </div>
        </label>
        <label class="champ">
          Date de fin (calculée)
          <div class="input-icone lecture-seule">
            <Calendar :size="18" class="icone" />
            <input :value="dateFinCalculee" type="date" disabled />
          </div>
        </label>
      </div>

      <div class="paiement-section">
        <p class="montant-du">Montant à payer : <strong>{{ formaterMontant(montantAttendu) }}</strong></p>
        <label class="champ-montant">
          Montant reçu (Ar)
          <div class="input-icone">
            <CreditCard :size="18" class="icone" />
            <input v-model="montantRecu" type="number" required />
          </div>
        </label>
        <button type="submit" :disabled="chargement" class="bouton-valider">
          <Save :size="18" />
          {{ chargement ? 'Enregistrement...' : 'Valider le réabonnement' }}
        </button>
      </div>
    </form>
  </div>
</template>

<style scoped>
.carte-reabonnement { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
.grille-reabonnement { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.5rem; }
.champ { display: flex; flex-direction: column; gap: 0.35rem; font-size: 0.9rem; font-weight: 600; color: var(--text-muted); }
.champ select, .champ input { padding: 0.6rem 0.75rem; border: 1px solid var(--border-color); background: var(--input-bg); color: var(--text-main); border-radius: 6px; font-size: 0.95rem; font-weight: normal; }
.input-icone { position: relative; display: flex; align-items: center; }
.input-icone .icone { position: absolute; left: 0.75rem; color: var(--text-muted); }
.input-icone input { width: 100%; padding-left: 2.5rem; }
.lecture-seule input { background: var(--border-color); color: var(--text-muted); cursor: not-allowed; }
.paiement-section { display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color); }
.montant-du { font-size: 1.1rem; margin: 0; color: var(--text-main); }
.champ-montant { display: flex; flex-direction: column; gap: 0.35rem; font-size: 0.9rem; font-weight: 600; color: var(--text-muted); flex: 1; max-width: 250px; }
.bouton-valider { background: #2563eb; padding: 0.7rem 1.5rem; }
@media (max-width: 600px) { .grille-reabonnement { grid-template-columns: 1fr; } .paiement-section { flex-direction: column; align-items: stretch; } .champ-montant { max-width: 100%; } }
</style>