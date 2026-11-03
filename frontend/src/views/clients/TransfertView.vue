<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { listerBouquets } from '../../services/bouquetsApi'
import { transfererEquipement } from '../../services/clientsApi'
import { formaterMontant } from '../../utils/formats'
import { formaterDate } from '../../utils/dates'
import FormulaireClient from '../../components/clients/FormulaireClient.vue'
import ChoixBouquet from '../../components/abonnements/ChoixBouquet.vue'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'
import { CreditCard, Tv, Package, Satellite } from 'lucide-vue-next'

// --- ÉTATS ---
const bouquets = ref([])
const equipements = ref({ carte: '', decodeur: '', kit: '', parabole: '' })
const client = ref({ nom: '', prenom: '', adresse: '', telephone: '' })
const codebq = ref('A')
const periodes = ref(1)
const montantRecu = ref(0)

const erreur = ref('')
const succes = ref('')
const nouveauClient = ref(null)

// --- VALIDATION DES ÉQUIPEMENTS ---
const toucheEquip = ref({ carte: false, decodeur: false, kit: false, parabole: false })

const erreursEquip = computed(() => {
  const e = {}
  const { carte, decodeur, kit, parabole } = equipements.value

  // On ne valide que si le champ est rempli (car un transfert peut être partiel)
  if (carte && carte.length !== 14) e.carte = 'La carte doit comporter exactement 14 chiffres.'
  if (decodeur && decodeur.length !== 14) e.decodeur = 'Le décodeur doit comporter exactement 14 chiffres.'
  if (kit && kit.length !== 7) e.kit = 'Le kit doit comporter exactement 7 chiffres.'
  if (parabole && (parabole.length < 7 || parabole.length > 8)) e.parabole = 'La parabole doit comporter 7 ou 8 chiffres.'

  return e
})

const estInvalideEquip = (champ) => toucheEquip.value[champ] && !!erreursEquip.value[champ]
const estValideEquip = (champ) => toucheEquip.value[champ] && equipements.value[champ] && !erreursEquip.value[champ]

// Empêche la saisie de lettres et coupe si c'est trop long
function filtrerChiffres(champ, event, maxLength) {
  let valeur = event.target.value.replace(/\D/g, '')
  if (valeur.length > maxLength) valeur = valeur.slice(0, maxLength)
  equipements.value[champ] = valeur
}

// --- CALCULS ---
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
  toucheEquip.value = { carte: false, decodeur: false, kit: false, parabole: false }
}

async function enregistrer() {
  erreur.value = ''
  succes.value = ''
  nouveauClient.value = null
  
  // 1. Vérification des équipements (on force l'affichage des erreurs)
  toucheEquip.value = { carte: true, decodeur: true, kit: true, parabole: true }
  if (Object.keys(erreursEquip.value).length > 0) {
    erreur.value = 'Veuillez vérifier le nombre de chiffres des équipements.'
    return
  }

  // 2. Vérification qu'au moins un équipement est saisi
  const aUnEquipement = Object.values(equipements.value).some(val => val !== '')
  if (!aUnEquipement) {
    erreur.value = 'Veuillez saisir au moins un numéro d\'équipement à transférer.'
    return
  }

  // 3. Envoi au serveur
  try {
    const resultat = await transfererEquipement({
      // On filtre pour n'envoyer que les équipements qui ont été saisis
      numeros: Object.values(equipements.value).filter(val => val !== ''),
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
    
    <MessageAlerte v-if="erreur" :message="erreur" type="erreur" />
    <MessageAlerte v-if="succes" type="succes" :message="succes" />
    
    <div v-if="nouveauClient" style="text-align: center; margin-bottom: 1rem;">
      <RouterLink :to="`/clients/${nouveauClient}`" class="bouton-action" style="padding: 0.5rem 1rem;">
        Voir la fiche du nouveau client
      </RouterLink>
    </div>

    <form @submit.prevent="enregistrer">
      
      <!-- ÉQUIPEMENTS AVEC LE NOUVEAU DESIGN -->
      <div class="carte-client">
        <h3 class="carte-titre">Équipements cédés</h3>
        <p class="aide">Laissez vide ce qui n'est pas cédé.</p>
        
        <div class="grille-champs">
          <!-- CARTE -->
          <div class="champ-groupe">
            <label>Numéro de carte (14 chiffres)</label>
            <div class="input-avec-icone">
              <CreditCard class="icone" :size="18" />
              <input 
                :value="equipements.carte" 
                @input="filtrerChiffres('carte', $event, 14)"
                @blur="toucheEquip.carte = true"
                :class="{ 'champ-invalide': estInvalideEquip('carte'), 'champ-valide': estValideEquip('carte') }"
                inputmode="numeric" 
                placeholder="Ex: 27959897237487" 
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
                :value="equipements.decodeur" 
                @input="filtrerChiffres('decodeur', $event, 14)"
                @blur="toucheEquip.decodeur = true"
                :class="{ 'champ-invalide': estInvalideEquip('decodeur'), 'champ-valide': estValideEquip('decodeur') }"
                inputmode="numeric" 
                placeholder="Ex: 24510294850715" 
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
                :value="equipements.kit" 
                @input="filtrerChiffres('kit', $event, 7)"
                @blur="toucheEquip.kit = true"
                :class="{ 'champ-invalide': estInvalideEquip('kit'), 'champ-valide': estValideEquip('kit') }"
                inputmode="numeric" 
                placeholder="Ex: 0001405" 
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
                :value="equipements.parabole" 
                @input="filtrerChiffres('parabole', $event, 8)"
                @blur="toucheEquip.parabole = true"
                :class="{ 'champ-invalide': estInvalideEquip('parabole'), 'champ-valide': estValideEquip('parabole') }"
                inputmode="numeric" 
                placeholder="Ex: 00101259" 
              />
            </div>
            <span v-if="estInvalideEquip('parabole')" class="message-erreur">{{ erreursEquip.parabole }}</span>
          </div>
        </div>
      </div>

      <!-- NOUVEAU CLIENT -->
      <FormulaireClient v-model="client" />

      <!-- ABONNEMENT & PAIEMENT -->
      <div class="formulaire">
        <ChoixBouquet v-model:codebq="codebq" v-model:periodes="periodes" :bouquets="bouquets" />

        <fieldset>
          <legend>Paiement</legend>
          <p style="font-size: 1.1rem; margin-bottom: 1rem; color: var(--text-main);">
            Montant dû : <strong>{{ formaterMontant(montantDu) }}</strong>
          </p>
          <label>Montant reçu
            <input v-model.number="montantRecu" type="number" required />
          </label>
        </fieldset>

        <button type="submit" style="width: 100%; padding: 0.8rem;">
          Enregistrer le transfert
        </button>
      </div>
    </form>
  </section>
</template>

<style scoped>
/* Design des cartes (identique à l'inscription) */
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
  margin-bottom: 0.25rem;
  color: var(--text-main);
  font-size: 1.1rem;
}

.aide {
  font-size: 0.85rem;
  color: var(--text-muted);
  margin-bottom: 1.5rem;
  border-bottom: 2px solid var(--border-color);
  padding-bottom: 0.5rem;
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

/* Validation */
.champ-invalide { border-color: #dc2626 !important; background: rgba(220, 38, 38, 0.05) !important; }
.champ-valide { border-color: #16a34a !important; background: rgba(22, 163, 74, 0.05) !important; }
.message-erreur { color: #ef4444; font-size: 0.75rem; font-weight: 500; margin-top: 0.1rem; }

@media (max-width: 600px) {
  .grille-champs { grid-template-columns: 1fr; }
  .carte-client { padding: 1rem; margin-bottom: 1rem; }
}
</style>