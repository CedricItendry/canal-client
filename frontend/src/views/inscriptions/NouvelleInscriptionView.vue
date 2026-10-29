<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { parametresInscription, creerInscription } from '../../services/inscriptionsApi'
import { listerBouquets } from '../../services/bouquetsApi'
import FormulaireClient from '../../components/clients/FormulaireClient.vue'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'
import { UserPlus, Save, CreditCard, Tv, Package, Satellite } from 'lucide-vue-next'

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

watch(montantDu, (nouveauMontant) => {
  montantRecu.value = nouveauMontant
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

    <form @submit.prevent="enregistrer">
      
      <!-- INFOS CLIENT -->
      <FormulaireClient ref="formulaireClientRef" v-model="client" />

      <!-- NOUVEAU DESIGN : CARTE ÉQUIPEMENTS -->
      <div class="carte-client">
        <h3 class="carte-titre">Équipements (4 numéros)</h3>
        
        <div class="grille-champs">
          <!-- CARTE -->
          <div class="champ-groupe">
            <label>Numéro de carte (14 chiffres)</label>
            <div class="input-avec-icone">
              <CreditCard class="icone" :size="18" />
              <input v-model="equipements.carte" required maxlength="14" placeholder="Ex: 12345678901234" />
            </div>
          </div>

          <!-- DECODEUR -->
          <div class="champ-groupe">
            <label>Numéro décodeur</label>
            <div class="input-avec-icone">
              <Tv class="icone" :size="18" />
              <input v-model="equipements.decodeur" required placeholder="Ex: D-001" />
            </div>
          </div>

          <!-- KIT -->
          <div class="champ-groupe">
            <label>Numéro kit</label>
            <div class="input-avec-icone">
              <Package class="icone" :size="18" />
              <input v-model="equipements.kit" required placeholder="Ex: K-001" />
            </div>
          </div>

          <!-- PARABOLE -->
          <div class="champ-groupe">
            <label>Numéro parabole</label>
            <div class="input-avec-icone">
              <Satellite class="icone" :size="18" />
              <input v-model="equipements.parabole" required placeholder="Ex: P-001" />
            </div>
          </div>
        </div>
      </div>

      <!-- ABONNEMENT ET PAIEMENT (On garde ton design actuel centré) -->
      <div class="formulaire">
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
          <p style="font-size: 1.1rem; margin-bottom: 1rem; color: #1f2937;">
            Montant à payer : <strong>{{ montantDu }} Ar</strong>
          </p>
          <label>Montant reçu (Ar)
            <input v-model="montantRecu" type="number" required />
          </label>
        </fieldset>

        <button type="submit" :disabled="chargement" style="width: 100%; padding: 0.8rem;">
          <Save :size="18" />
          <span>{{ chargement ? 'Enregistrement…' : "Enregistrer l'inscription" }}</span>
        </button>
      </div>
    </form>
  </div>
</template>

<style scoped>
/* ============================================================
   DESIGN DE LA CARTE ÉQUIPEMENTS (Identique au Client)
   ============================================================ */
.carte-client {
  max-width: 48rem;
  margin: 0 auto 1.5rem auto;
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 1.5rem 2rem;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.carte-titre {
  margin-top: 0;
  margin-bottom: 1.5rem;
  color: #1f2937;
  font-size: 1.1rem;
  border-bottom: 2px solid #f3f4f6;
  padding-bottom: 0.5rem;
  text-align: left; /* Aligné à gauche comme le titre du client */
}

.grille-champs {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.25rem;
}

.champ-groupe {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
}

.champ-groupe label {
  font-size: 0.85rem;
  font-weight: 600;
  color: #4b5563;
  text-align: left; /* Aligné à gauche */
}

.input-avec-icone {
  position: relative;
  display: flex;
  align-items: center;
}

.input-avec-icone .icone {
  position: absolute;
  left: 0.75rem;
  color: #9ca3af;
  pointer-events: none;
}

.input-avec-icone input {
  width: 100%;
  padding: 0.6rem 0.75rem 0.6rem 2.5rem; /* Espace pour l'icône */
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 0.95rem;
  transition: all 0.2s;
}

.input-avec-icone input:focus {
  outline: none;
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

/* Responsive */
@media (max-width: 600px) {
  .grille-champs {
    grid-template-columns: 1fr;
  }
  .carte-client {
    padding: 1rem;
    margin-bottom: 1rem;
  }
}
</style>