<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { listerBouquets } from '../../services/bouquetsApi'
import { transfererEquipement, rechercherClients, ficheClient } from '../../services/clientsApi'
import { formaterMontant } from '../../utils/formats'
import { formaterDate } from '../../utils/dates'
import FormulaireClient from '../../components/clients/FormulaireClient.vue'
import ChoixBouquet from '../../components/abonnements/ChoixBouquet.vue'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'
import { Search, CreditCard, Tv, Package, Satellite, ArrowRightLeft } from 'lucide-vue-next'

// --- ÉTATS ---
const bouquets = ref([])
const client = ref({ nom: '', prenom: '', adresse: '', telephone: '' })
const codebq = ref('A')
const periodes = ref(1)
const montantRecu = ref(0)

const erreur = ref('')
const succes = ref('')
const nouveauClient = ref(null)

// --- RECHERCHE DE L'ANCIEN CLIENT ---
const recherche = ref('')
const resultatsRecherche = ref([])
const clientRechercheSelectionne = ref(null) // L'ancien propriétaire
const equipementsTrouves = ref([])
const equipementsSelectionnes = ref([]) // Tableau des numéros cochés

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

// --- LOGIQUE DE RECHERCHE ---
async function chercherAncienClient() {
  if (!recherche.value) return
  erreur.value = ''
  try {
    resultatsRecherche.value = await rechercherClients(recherche.value)
  } catch (e) {
    erreur.value = e.message
  }
}

async function selectionnerAncienClient(numclient) {
  try {
    const fiche = await ficheClient(numclient)
    clientRechercheSelectionne.value = fiche.client
    equipementsTrouves.value = fiche.equipements
    equipementsSelectionnes.value = [] // On réinitialise les cases cochées
    resultatsRecherche.value = []
    recherche.value = ''
  } catch (e) {
    erreur.value = e.message
  }
}

// Gestion des cases à cocher
function basculerEquipement(numero) {
  if (equipementsSelectionnes.value.includes(numero)) {
    equipementsSelectionnes.value = equipementsSelectionnes.value.filter(n => n !== numero)
  } else {
    equipementsSelectionnes.value.push(numero)
  }
}

function reinitialiserTout() {
  clientRechercheSelectionne.value = null
  equipementsTrouves.value = []
  equipementsSelectionnes.value = []
  client.value = { nom: '', prenom: '', adresse: '', telephone: '' }
  codebq.value = 'A'
  periodes.value = 1
}

// --- ENREGISTREMENT DU TRANSFERT ---
async function enregistrer() {
  erreur.value = ''
  succes.value = ''
  nouveauClient.value = null
  
  if (!clientRechercheSelectionne.value) {
    erreur.value = 'Veuillez d\'abord sélectionner l\'ancien propriétaire.'
    return
  }
  if (equipementsSelectionnes.value.length === 0) {
    erreur.value = 'Veuillez cocher au moins un équipement à transférer.'
    return
  }

  try {
    const resultat = await transfererEquipement({
      numeros: equipementsSelectionnes.value,
      client: client.value,
      codebq: codebq.value,
      nombre_periodes: periodes.value,
      montant_recu: montantRecu.value,
    })
    
    nouveauClient.value = resultat.numclient
    succes.value = `Transfert enregistré. Nouveau client n° ${resultat.numclient}, abonnement du ${formaterDate(resultat.date_debut)} au ${formaterDate(resultat.date_fin)}.`
    
    reinitialiserTout()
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
      
      <!-- ÉTAPE 1 : RECHERCHE DE L'ANCIEN PROPRIÉTAIRE -->
      <div class="carte-client">
        <h3 class="carte-titre">1. Ancien propriétaire</h3>
        
        <div v-if="!clientRechercheSelectionne" class="recherche-container">
          <div class="recherche">
            <input 
              v-model="recherche" 
              type="text" 
              placeholder="Nom, prénom ou n° de carte de l'ancien client..." 
              @keyup.enter="chercherAncienClient"
            />
            <button type="button" @click="chercherAncienClient">
              <Search :size="18" /> Chercher
            </button>
          </div>

          <ul v-if="resultatsRecherche.length > 0" class="liste-resultats">
            <li v-for="c in resultatsRecherche" :key="c.numclient" @click="selectionnerAncienClient(c.numclient)">
              <strong>{{ c.nom }} {{ c.prenom }}</strong> (N° {{ c.numclient }})
            </li>
          </ul>
        </div>

        <!-- SI UN CLIENT EST SÉLECTIONNÉ -->
        <div v-else class="client-selectionne">
          <p>Ancien propriétaire sélectionné : <strong>{{ clientRechercheSelectionne.nom }} {{ clientRechercheSelectionne.prenom }}</strong></p>
          <button type="button" class="bouton-annuler" @click="reinitialiserTout">Changer d'ancien propriétaire</button>
        </div>
      </div>

      <!-- ÉTAPE 2 : SÉLECTION DES ÉQUIPEMENTS (Cases à cocher) -->
      <div v-if="clientRechercheSelectionne" class="carte-client">
        <h3 class="carte-titre">2. Équipements à céder</h3>
        <p class="aide">Cochez les équipements que l'ancien client cède au nouveau.</p>
        
        <div v-if="equipementsTrouves.length === 0" class="alerte alerte-erreur">
          Cet ancien client n'a aucun équipement enregistré à son nom.
        </div>

        <div v-else class="grille-cases">
          <div 
            v-for="eq in equipementsTrouves" 
            :key="eq.numero" 
            class="case-equipement"
            :class="{ 'case-active': equipementsSelectionnes.includes(eq.numero) }"
            @click="basculerEquipement(eq.numero)"
          >
            <input 
              type="checkbox" 
              :value="eq.numero" 
              :checked="equipementsSelectionnes.includes(eq.numero)"
              @click.stop="basculerEquipement(eq.numero)"
            />
            <div class="icone-type">
              <CreditCard v-if="eq.type_equipement === 'carte'" :size="20" />
              <Tv v-else-if="eq.type_equipement === 'decodeur'" :size="20" />
              <Package v-else-if="eq.type_equipement === 'kit'" :size="20" />
              <Satellite v-else :size="20" />
            </div>
            <div class="info-eq">
              <span class="type">{{ eq.type_equipement }}</span>
              <span class="numero">{{ eq.numero }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- ÉTAPE 3 : NOUVEAU CLIENT ET PAIEMENT -->
      <div v-if="clientRechercheSelectionne && equipementsSelectionnes.length > 0" class="nouvelle-etape">
        <FormulaireClient v-model="client" />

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

          <button type="submit" style="width: 100%; padding: 0.8rem; background: #16a34a;">
            <ArrowRightLeft :size="18" /> Valider le transfert
          </button>
        </div>
      </div>

    </form>
  </section>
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
  margin-bottom: 0.5rem;
  color: var(--text-main);
  font-size: 1.1rem;
}

.aide {
  font-size: 0.85rem;
  color: var(--text-muted);
  margin-bottom: 1rem;
}

/* Recherche */
.recherche-container { margin-top: 1rem; }
.liste-resultats {
  list-style: none; padding: 0; margin-top: 0.5rem;
  border: 1px solid var(--border-color); border-radius: 6px; overflow: hidden;
}
.liste-resultats li {
  padding: 0.75rem; cursor: pointer; border-bottom: 1px solid var(--border-color);
  background: var(--input-bg); color: var(--text-main);
}
.liste-resultats li:hover { background: var(--border-color); }

.client-selectionne {
  display: flex; justify-content: space-between; align-items: center;
  background: rgba(22, 163, 74, 0.1); padding: 1rem; border-radius: 6px;
  border: 1px solid #16a34a; color: var(--text-main);
}
.client-selectionne p { margin: 0; }
.bouton-annuler { background: #9ca3af; padding: 0.3rem 0.6rem; font-size: 0.8rem; border: none; color: white; border-radius: 4px; cursor: pointer;}

/* Grille des équipements (Cases à cocher) */
.grille-cases {
  display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;
}
.case-equipement {
  display: flex; align-items: center; gap: 0.75rem; padding: 1rem;
  border: 2px solid var(--border-color); border-radius: 8px;
  cursor: pointer; transition: all 0.2s; background: var(--input-bg);
}
.case-equipement:hover { border-color: #3b82f6; }
.case-active { border-color: #16a34a; background: rgba(22, 163, 74, 0.1); }

.case-equipement input[type="checkbox"] {
  width: 18px; height: 18px; cursor: pointer; accent-color: #16a34a;
}
.icone-type { color: var(--text-muted); }
.case-active .icone-type { color: #16a34a; }

.info-eq { display: flex; flex-direction: column; }
.info-eq .type { font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); font-weight: bold; }
.info-eq .numero { font-size: 0.95rem; font-family: monospace; font-weight: 600; color: var(--text-main); }

/* Animation d'apparition */
.nouvelle-etape { animation: fadeIn 0.4s ease; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

@media (max-width: 600px) {
  .grille-cases { grid-template-columns: 1fr; }
  .carte-client { padding: 1rem; }
}
</style>