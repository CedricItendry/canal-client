<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { reabonner } from '../../services/abonnementsApi'
import { listerBouquets } from '../../services/bouquetsApi'
import { formaterMontant } from '../../utils/formats'
import { formaterDate } from '../../utils/dates'
import { Save, Calendar, CreditCard } from 'lucide-vue-next'

const props = defineProps({
  numclient: { type: Number, required: true }
})
const emit = defineEmits(['enregistre'])

// --- ÉTATS ---
const bouquets = ref([])
const codebq = ref('A')
const nombrePeriodes = ref(1)
const dateDebut = ref('')
const montantRecu = ref('')
const erreur = ref('')
const succes = ref('')
const chargement = ref(false)

// --- INITIALISATION (Date de demain par défaut) ---
function getDateDemain() {
  const demain = new Date()
  demain.setDate(demain.getDate() + 1)
  return demain.toISOString().split('T')[0] // Format YYYY-MM-DD
}

onMounted(async () => {
  try {
    bouquets.value = await listerBouquets()
    dateDebut.value = getDateDemain() // On pré-remplit avec J+1
    montantRecu.value = montantAttendu.value
  } catch (e) {
    erreur.value = "Erreur lors du chargement des bouquets."
  }
})

// --- CALCULS DYNAMIQUES ---
const bouquetSelectionne = computed(() => 
  bouquets.value.find(b => b.codebq === codebq.value)
)

const montantAttendu = computed(() => {
  if (!bouquetSelectionne.value) return 0
  return bouquetSelectionne.value.prix * nombrePeriodes.value
})

// Calcule la date de fin : Date de début + (périodes * 30 jours)
const dateFinCalculee = computed(() => {
  if (!dateDebut.value || !nombrePeriodes.value) return ''
  
  const date = new Date(dateDebut.value)
  // On ajoute les jours (30 * nb périodes)
  date.setDate(date.getDate() + (nombrePeriodes.value * 30))
  
  // On formate en YYYY-MM-DD pour l'affichage
  return date.toISOString().split('T')[0]
})

// Quand on change de bouquet ou de période, on met à jour le montant reçu par défaut
watch([bouquetSelectionne, nombrePeriodes], () => {
  montantRecu.value = montantAttendu.value
})

// --- SOUMISSION ---
async function enregistrer() {
  erreur.value = ''
  succes.value = ''
  
  if (Number(montantRecu.value) !== montantAttendu.value) {
    erreur.value = `Le montant reçu doit être exactement de ${formaterMontant(montantAttendu.value)}.`
    return
  }

  chargement.value = true
  try {
    await reabonner({
      numclient: props.numclient,
      codebq: codebq.value,
      nombre_periodes: nombrePeriodes.value,
      montant_recu: Number(montantRecu.value),
      date_debut: dateDebut.value // On envoie la date choisie
    })
    
    succes.value = 'Réabonnement enregistré avec succès !'
    emit('enregistre') // Demande au parent de recharger la fiche
    
    // Reset
    nombrePeriodes.value = 1
    dateDebut.value = getDateDemain()
    montantRecu.value = montantAttendu.value
    
  } catch (e) {
    erreur.value = e.message
  } finally {
    chargement.value = false
  }
}
</script>

<template>
  <div class="carte-reabonnement">
    <p v-if="erreur" class="alerte alerte-erreur">{{ erreur }}</p>
    <p v-if="succes" class="alerte alerte-succes">{{ succes }}</p>

    <form @submit.prevent="enregistrer" class="formulaire-reabonnement">
      <div class="grille-reabonnement">
        
        <!-- BOUQUET -->
        <label class="champ">
          Bouquet
          <select v-model="codebq">
            <option v-for="b in bouquets" :key="b.codebq" :value="b.codebq">
              {{ b.libelle }} - {{ formaterMontant(b.prix) }}
            </option>
          </select>
        </label>

        <!-- PERIODES -->
        <label class="champ">
          Nombre de périodes (30j)
          <input v-model.number="nombrePeriodes" type="number" min="1" required />
        </label>

        <!-- DATE DEBUT -->
        <label class="champ">
          Date de début
          <div class="input-icone">
            <Calendar :size="18" class="icone" />
            <input v-model="dateDebut" type="date" required />
          </div>
        </label>

        <!-- DATE FIN (Lecture seule) -->
        <label class="champ">
          Date de fin (calculée)
          <div class="input-icone lecture-seule">
            <Calendar :size="18" class="icone" />
            <input :value="dateFinCalculee" type="date" disabled />
          </div>
        </label>
      </div>

      <div class="paiement-section">
        <p class="montant-du">
          Montant à payer : <strong>{{ formaterMontant(montantAttendu) }}</strong>
        </p>
        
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
.carte-reabonnement {
  background: var(--bg-card);
  border: 1px solid var(--border-color);
  border-radius: 8px;
  padding: 1.5rem;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.grille-reabonnement {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.25rem;
  margin-bottom: 1.5rem;
}

.champ {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--text-muted);
}

.champ select,
.champ input {
  padding: 0.6rem 0.75rem;
  border: 1px solid var(--border-color);
  background: var(--input-bg);
  color: var(--text-main);
  border-radius: 6px;
  font-size: 0.95rem;
  font-weight: normal;
}

.input-icone { position: relative; display: flex; align-items: center; }
.input-icone .icone { position: absolute; left: 0.75rem; color: var(--text-muted); }
.input-icone input { width: 100%; padding-left: 2.5rem; }

.lecture-seule input {
  background: var(--border-color);
  color: var(--text-muted);
  cursor: not-allowed;
}

.paiement-section {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 1rem;
  padding-top: 1.5rem;
  border-top: 1px solid var(--border-color);
}

.montant-du { font-size: 1.1rem; margin: 0; color: var(--text-main); }

.champ-montant {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--text-muted);
  flex: 1;
  max-width: 250px;
}

.bouton-valider { background: #2563eb; padding: 0.7rem 1.5rem; }

@media (max-width: 600px) {
  .grille-reabonnement { grid-template-columns: 1fr; }
  .paiement-section { flex-direction: column; align-items: stretch; }
  .champ-montant { max-width: 100%; }
}
</style>