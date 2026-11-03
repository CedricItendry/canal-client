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

// --- VALIDATION DES ÉQUIPEMENTS ---
const toucheEquip = ref({ carte: false, decodeur: false, kit: false, parabole: false })

const erreursEquip = computed(() => {
  const e = {}
  const { carte, decodeur, kit, parabole } = equipements.value

  // CARTE
  if (carte) {
    if (/[^0-9]/.test(carte)) e.carte = 'Ne doit contenir que des chiffres.'
    else if (carte.length !== 14) e.carte = 'Doit comporter exactement 14 chiffres.'
  }

  // DÉCODEUR
  if (decodeur) {
    if (/[^0-9]/.test(decodeur)) e.decodeur = 'Ne doit contenir que des chiffres.'
    else if (decodeur.length !== 14) e.decodeur = 'Doit comporter exactement 14 chiffres.'
  }

  // KIT
  if (kit) {
    if (/[^0-9]/.test(kit)) e.kit = 'Ne doit contenir que des chiffres.'
    else if (kit.length !== 7) e.kit = 'Doit comporter exactement 7 chiffres.'
  }

  // PARABOLE
  if (parabole) {
    if (/[^0-9]/.test(parabole)) e.parabole = 'Ne doit contenir que des chiffres.'
    else if (parabole.length < 7 || parabole.length > 8) e.parabole = 'Doit comporter 7 ou 8 chiffres.'
  }

  return e
})

const estInvalideEquip = (champ) => toucheEquip.value[champ] && !!erreursEquip.value[champ]
const estValideEquip = (champ) => toucheEquip.value[champ] && equipements.value[champ] && !erreursEquip.value[champ]

// --- LOGIQUE MÉTIER ---
const bouquetSelectionne = computed(() => bouquets.value.find(b => b.codebq === codebq.value))
const montantDu = computed(() => {
  if (!bouquetSelectionne.value) return prixEquipement.value
  return prixEquipement.value + bouquetSelectionne.value.prix * nombrePeriodes.value
})

watch(montantDu, (nouveauMontant) => { montantRecu.value = nouveauMontant })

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

  // On force l'affichage des erreurs d'équipements au clic sur Enregistrer
  toucheEquip.value = { carte: true, decodeur: true, kit: true, parabole: true }
  
  const { carte, decodeur, kit, parabole } = equipements.value
  if (!carte || !decodeur || !kit || !parabole) {
    erreur.value = 'Tous les numéros d\'équipement sont obligatoires.'
    return
  }
  
  if (Object.keys(erreursEquip.value).length > 0) {
    erreur.value = 'Veuillez vérifier les numéros d\'équipement (chiffres et longueur).'
    return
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
    toucheEquip.value = { carte: false, decodeur: false, kit: false, parabole: false }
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
      <FormulaireClient ref="formulaireClientRef" v-model="client" />

      <div class="carte-client">
        <h3 class="carte-titre">Équipements (4 numéros)</h3>
        
        <div class="grille-champs">
          <!-- CARTE -->
          <div class="champ-groupe">
            <label>Numéro de carte (14 chiffres)</label>
            <div class="input-avec-icone">
              <CreditCard class="icone" :size="18" />
              <input 
                v-model="equipements.carte" 
                @blur="toucheEquip.carte = true"
                :class="{ 'champ-invalide': estInvalideEquip('carte'), 'champ-valide': estValideEquip('carte') }"
                inputmode="numeric" 
                placeholder="Ex: 27959897237487" 
                required 
              />
            </div>
            <span v-if="estInvalideEquip('carte')" class="message-erreur">{{ erreursEquip.carte }}</span>
          </div>

          <!-- DECODEUR -->
          <div class="champ-groupe">
            <label>Numéro décodeur (14 chiffres)</label>
            <div class="input-avec-icone">
              <Tv class="icone" :size="18" />
              <input 
                v-model="equipements.decodeur" 
                @blur="toucheEquip.decodeur = true"
                :class="{ 'champ-invalide': estInvalideEquip('decodeur'), 'champ-valide': estValideEquip('decodeur') }"
                inputmode="numeric" 
                placeholder="Ex: 24510294850715" 
                required 
              />
            </div>
            <span v-if="estInvalideEquip('decodeur')" class="message-erreur">{{ erreursEquip.decodeur }}</span>
          </div>

          <!-- KIT -->
          <div class="champ-groupe">
            <label>Numéro kit (7 chiffres)</label>
            <div class="input-avec-icone">
              <Package class="icone" :size="18" />
              <input 
                v-model="equipements.kit" 
                @blur="toucheEquip.kit = true"
                :class="{ 'champ-invalide': estInvalideEquip('kit'), 'champ-valide': estValideEquip('kit') }"
                inputmode="numeric" 
                placeholder="Ex: 0001405" 
                required 
              />
            </div>
            <span v-if="estInvalideEquip('kit')" class="message-erreur">{{ erreursEquip.kit }}</span>
          </div>

          <!-- PARABOLE -->
          <div class="champ-groupe">
            <label>Numéro parabole (7/8 chiffres)</label>
            <div class="input-avec-icone">
              <Satellite class="icone" :size="18" />
              <input 
                v-model="equipements.parabole" 
                @blur="toucheEquip.parabole = true"
                :class="{ 'champ-invalide': estInvalideEquip('parabole'), 'champ-valide': estValideEquip('parabole') }"
                inputmode="numeric" 
                placeholder="Ex: 00101259" 
                required 
              />
            </div>
            <span v-if="estInvalideEquip('parabole')" class="message-erreur">{{ erreursEquip.parabole }}</span>
          </div>
        </div>
      </div>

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
          <p style="font-size: 1.1rem; margin-bottom: 1rem; color: var(--text-main);">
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
.carte-client {
  max-width: 48rem;
  margin: 0 auto 1.5rem auto;
  background: var(--bg-card);
  border: 1px solid var(--border-color);
  border-radius: 8px;
  padding: 1.5rem 2rem;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.carte-titre {
  margin-top: 0;
  margin-bottom: 1.5rem;
  color: var(--text-main);
  font-size: 1.1rem;
  border-bottom: 2px solid var(--border-color);
  padding-bottom: 0.5rem;
  text-align: left;
}

.grille-champs {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.25rem;
}

.champ-groupe { display: flex; flex-direction: column; gap: 0.35rem; }

.champ-groupe label {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--text-muted);
  text-align: left;
}

.input-avec-icone { position: relative; display: flex; align-items: center; }

.input-avec-icone .icone {
  position: absolute;
  left: 0.75rem;
  color: var(--text-muted);
  pointer-events: none;
}

.input-avec-icone input {
  width: 100%;
  padding: 0.6rem 0.75rem 0.6rem 2.5rem;
  border: 1px solid var(--border-color);
  background: var(--input-bg);
  color: var(--text-main);
  border-radius: 6px;
  font-size: 0.95rem;
  transition: all 0.2s;
}

.input-avec-icone input:focus {
  outline: none;
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.champ-invalide { border-color: #dc2626 !important; background: rgba(220, 38, 38, 0.05) !important; }
.champ-valide { border-color: #16a34a !important; background: rgba(22, 163, 74, 0.05) !important; }
.message-erreur { color: #ef4444; font-size: 0.75rem; font-weight: 500; margin-top: 0.1rem; }

@media (max-width: 600px) {
  .grille-champs { grid-template-columns: 1fr; }
  .carte-client { padding: 1rem; margin-bottom: 1rem; }
}
</style>