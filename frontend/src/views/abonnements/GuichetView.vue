<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { rechercherClients, ficheClient } from '../../services/clientsApi' // <-- Import unique ici
import { listerBouquets } from '../../services/bouquetsApi'
import { reabonnementGuichet } from '../../services/abonnementsApi'
import { useToastStore } from '../../stores/toast'
import { formaterMontant } from '../../utils/formats'
import { Search, UserPlus, CreditCard, Calendar, User, Phone, Hash } from 'lucide-vue-next'

const toast = useToastStore()
const bouquets = ref([])
const recherche = ref('')
const resultats = ref([])
const clientSelectionne = ref(null)
const modeExterne = ref(false)
const abonnementEnCours = ref(null) // <-- Pour stocker l'abonnement du client existant

// --- NOUVEAU CLIENT EXTERNE ---
const nouveauClient = ref({ nomComplet: '', telephone: '', numero_abonne: '' })
const numeroCarte = ref('')
const toucheExterne = ref({ nomComplet: false, telephone: false, numero_abonne: false, carte: false })

// --- VALIDATION CLIENT EXTERNE ---
const erreursExterne = computed(() => {
  const e = {}
  
  if (!nouveauClient.value.nomComplet) {
    e.nomComplet = 'Ce champ est obligatoire.'
  } else if (/[0-9]/.test(nouveauClient.value.nomComplet)) {
    e.nomComplet = 'Ne doit pas contenir de chiffres.'
  }

  if (!nouveauClient.value.telephone) {
    e.telephone = 'Ce champ est obligatoire.'
  } else if (/[a-zA-Z]/.test(nouveauClient.value.telephone)) {
    e.telephone = 'Ne doit pas contenir de lettres.'
  } else {
    const chiffres = nouveauClient.value.telephone.replace(/\D/g, '')
    if (chiffres.length !== 10) e.telephone = 'Doit comporter exactement 10 chiffres.'
  }

  if (nouveauClient.value.numero_abonne) {
    if (/[a-zA-Z]/.test(nouveauClient.value.numero_abonne)) {
      e.numero_abonne = 'Ne doit pas contenir de lettres.'
    } else {
      const chiffres = nouveauClient.value.numero_abonne.replace(/\D/g, '')
      if (chiffres.length < 4) e.numero_abonne = 'Doit comporter au moins 4 chiffres.'
    }
  }

  if (numeroCarte.value) {
    if (/\D/.test(numeroCarte.value)) {
      e.carte = 'Ne doit contenir que des chiffres.'
    } else if (numeroCarte.value.length !== 14) {
      e.carte = 'Doit comporter exactement 14 chiffres.'
    }
  }

  return e
})

const estInvalideExterne = (champ) => toucheExterne.value[champ] && !!erreursExterne.value[champ]
const estValideExterne = (champ) => toucheExterne.value[champ] && nouveauClient.value[champ] && !erreursExterne.value[champ]

// --- FORMATAGE TELEPHONE ---
function formaterTelephone(event) {
  let chiffres = event.target.value.replace(/\D/g, '')
  if (chiffres.length > 10) chiffres = chiffres.slice(0, 10)
  let formate = chiffres
  if (chiffres.length > 6) formate = `${chiffres.slice(0, 3)} ${chiffres.slice(3, 5)} ${chiffres.slice(5, 8)} ${chiffres.slice(8, 10)}`
  else if (chiffres.length > 2) formate = `${chiffres.slice(0, 3)} ${chiffres.slice(3)}`
  event.target.value = formate
  nouveauClient.value.telephone = formate
}

// --- VARIABLES ABONNEMENT ---
const codebq = ref('A')
const periodes = ref(1)
const dateDebut = ref(new Date().toISOString().split('T')[0])
const dateFin = ref('')
const montantRecu = ref(0)

onMounted(async () => {
  bouquets.value = await listerBouquets()
  calculerFin()
  montantRecu.value = montantDu.value
})

const bouquetSelectionne = computed(() => bouquets.value.find(b => b.codebq === codebq.value))
const montantDu = computed(() => bouquetSelectionne.value ? bouquetSelectionne.value.prix * periodes.value : 0)

// --- CALCUL INTELLIGENT DE LA DATE DE FIN ---
function calculerFin() {
  if (!dateDebut.value) return
  
  let dateBase = new Date(dateDebut.value)
  
  // SI le client a un abonnement en cours, la date de fin part de l'ancienne date de fin
  if (abonnementEnCours.value && abonnementEnCours.value.date_fin) {
    dateBase = new Date(abonnementEnCours.value.date_fin)
  }
  
  dateBase.setDate(dateBase.getDate() + (periodes.value * 29))
  dateFin.value = dateBase.toISOString().split('T')[0]
}

watch([dateDebut, periodes, codebq], () => { // <-- Ajoute codebq ici
  calculerFin()
  montantRecu.value = montantDu.value
})

async function chercher() {
  if (!recherche.value) return
  resultats.value = await rechercherClients(recherche.value)
}

// --- SELECTION CLIENT (Avec recherche de cumul) ---
async function selectionner(c) {
  clientSelectionne.value = c
  modeExterne.value = false
  resultats.value = []
  
  try {
    const data = await ficheClient(c.numclient)
    const aujourdhui = new Date().toISOString().split('T')[0]
    
    if (data.abonnements && data.abonnements.length > 0) {
      const enCours = data.abonnements
        .filter(a => a.date_fin && a.date_fin >= aujourdhui)
        .sort((a, b) => b.numab - a.numab)
      
      abonnementEnCours.value = enCours.length > 0 ? enCours[0] : null
    } else {
      abonnementEnCours.value = null
    }
    calculerFin() // On recalcule la date de fin
  } catch (e) {
    console.error("Erreur lors de la récupération des abonnements", e)
  }
}

function passerEnModeExterne() {
  modeExterne.value = true
  clientSelectionne.value = null
  abonnementEnCours.value = null
  calculerFin()
}

async function enregistrer() {
  if (modeExterne.value) {
    toucheExterne.value = { nomComplet: true, telephone: true, numero_abonne: true, carte: true }
    if (Object.keys(erreursExterne.value).length > 0) {
      toast.erreur('Veuillez corriger les erreurs dans les informations du client.')
      return
    }
  }

  const clientData = modeExterne.value ? { ...nouveauClient.value } : clientSelectionne.value
  
  if (!clientData) {
    toast.erreur('Veuillez sélectionner un client ou en créer un nouveau.')
    return
  }

  if (modeExterne.value) {
    const parties = clientData.nomComplet.trim().split(' ')
    clientData.nom = parties[0]
    clientData.prenom = parties.slice(1).join(' ') || parties[0]
    delete clientData.nomComplet
  }

  try {
    await reabonnementGuichet({
      client: clientData,
      numero_carte: modeExterne.value ? numeroCarte.value : null,
      codebq: codebq.value,
      nombre_periodes: periodes.value,
      date_debut: dateDebut.value,
      date_fin: dateFin.value,
      montant_recu: Number(montantRecu.value)
    })
    toast.succes('Réabonnement enregistré avec succès !')
    
    // Reset
    clientSelectionne.value = null
    modeExterne.value = false
    abonnementEnCours.value = null // <-- On réinitialise le cumul
    recherche.value = ''
    nouveauClient.value = { nomComplet: '', telephone: '', numero_abonne: '' }
    numeroCarte.value = ''
    toucheExterne.value = { nomComplet: false, telephone: false, numero_abonne: false, carte: false }
    periodes.value = 1
    calculerFin()
  } catch (e) {
    toast.erreur(e.message)
  }
}
</script>

<template>
  <div class="page-guichet">
    <h1>Réabonnement</h1>

    <!-- ÉTAPE 1 : IDENTIFICATION DU CLIENT -->
    <div class="carte-client" v-if="!clientSelectionne && !modeExterne">
      <h3 class="carte-titre">Le client est-il dans la base ?</h3>
      <div class="recherche">
        <input v-model="recherche" placeholder="Nom, téléphone, n° abonné ou carte..." @keyup.enter="chercher" />
        <button @click="chercher"><Search :size="18" /> Chercher</button>
      </div>
      
      <ul v-if="resultats.length > 0" class="liste-resultats">
        <li v-for="c in resultats" :key="c.numclient" @click="selectionner(c)">
          <strong>{{ c.nom }} {{ c.prenom }}</strong> - N° Abonné: {{ c.numero_abonne || 'Non renseigné' }}
        </li>
      </ul>

      <div class="separateur">OU</div>
      
      <button class="bouton-externe" @click="passerEnModeExterne">
        <UserPlus :size="18" /> Le client n'est pas dans la base
      </button>
    </div>

    <!-- ÉTAPE 2 : NOUVEAU CLIENT EXTERNE -->
    <div class="carte-client" v-if="modeExterne">
      <h3 class="carte-titre">Nouveau Client (Externe)</h3>
      
      <div class="grille">
        <div class="champ-groupe pleine-largeur">
          <label><User :size="16" /> Nom et Prénom</label>
          <input 
            v-model="nouveauClient.nomComplet" 
            @blur="toucheExterne.nomComplet = true"
            :class="{ 'champ-invalide': estInvalideExterne('nomComplet'), 'champ-valide': estValideExterne('nomComplet') }"
            placeholder="Ex: Rakoto Rivo" 
          />
          <span v-if="estInvalideExterne('nomComplet')" class="message-erreur">{{ erreursExterne.nomComplet }}</span>
        </div>

        <div class="champ-groupe">
          <label><Phone :size="16" /> Téléphone</label>
          <input 
            :value="nouveauClient.telephone"
            @input="formaterTelephone"
            @blur="toucheExterne.telephone = true"
            :class="{ 'champ-invalide': estInvalideExterne('telephone'), 'champ-valide': estValideExterne('telephone') }"
            placeholder="Ex: 034 12 345 67" 
          />
          <span v-if="estInvalideExterne('telephone')" class="message-erreur">{{ erreursExterne.telephone }}</span>
        </div>

        <div class="champ-groupe">
          <label><Hash :size="16" /> N° Abonné (Optionnel)</label>
          <input 
            v-model="nouveauClient.numero_abonne" 
            @blur="toucheExterne.numero_abonne = true"
            :class="{ 'champ-invalide': estInvalideExterne('numero_abonne'), 'champ-valide': estValideExterne('numero_abonne') }"
            placeholder="Au moins 4 chiffres" 
          />
          <span v-if="estInvalideExterne('numero_abonne')" class="message-erreur">{{ erreursExterne.numero_abonne }}</span>
        </div>

        <div class="champ-groupe pleine-largeur">
          <label><CreditCard :size="16" /> N° Carte (Optionnel)</label>
          <input 
            v-model="numeroCarte" 
            @blur="toucheExterne.carte = true"
            :class="{ 'champ-invalide': estInvalideExterne('carte'), 'champ-valide': estValideExterne('carte') }"
            placeholder="14 chiffres si renseigné" 
            maxlength="14"
          />
          <span v-if="estInvalideExterne('carte')" class="message-erreur">{{ erreursExterne.carte }}</span>
        </div>
      </div>
    </div>

    <!-- ÉTAPE 3 : FORMULAIRE ABONNEMENT -->
    <div class="carte-client" v-if="clientSelectionne || modeExterne">
      <h3 class="carte-titre"> Détails de l'abonnement</h3>
      <p v-if="clientSelectionne">
        Client : <strong>{{ clientSelectionne.nom }} {{ clientSelectionne.prenom }}</strong>
        <span v-if="abonnementEnCours" style="color: #f59e0b; display: block; margin-top: 0.5rem; font-size: 0.85rem;">
          Abonnement en cours jusqu'au {{ new Date(abonnementEnCours.date_fin).toLocaleDateString('fr-FR') }}. Les jours restants seront cumulés.
        </span>
      </p>
      
      <div class="grille">
        <label>Bouquet
          <select v-model="codebq">
            <option v-for="b in bouquets" :key="b.codebq" :value="b.codebq">{{ b.libelle }} ({{ formaterMontant(b.prix) }})</option>
          </select>
        </label>
        <label>Périodes <input v-model.number="periodes" type="number" min="1" /></label>
        <label>Date de début <input v-model="dateDebut" type="date" /></label>
        <label>Date de fin <input v-model="dateFin" type="date" /></label>
      </div>

      <div class="paiement">
        <p>Montant dû : <strong>{{ formaterMontant(montantDu) }}</strong></p>
        <label>Montant reçu <input v-model="montantRecu" type="number" /></label>
      </div>

      <div class="actions">
        <button class="bouton-annuler" @click="clientSelectionne = null; modeExterne = false; abonnementEnCours = null">Annuler</button>
        <button class="bouton-valider" @click="enregistrer">Valider le réabonnement</button>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* Garde exactement tes styles existants */
.page-guichet { max-width: 48rem; margin: 0 auto; }
.carte-client { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
.carte-titre { margin-top: 0; margin-bottom: 1.5rem; color: var(--text-main); border-bottom: 2px solid var(--border-color); padding-bottom: 0.5rem; }
.recherche { display: flex; gap: 0.5rem; }
.recherche input { flex: 1; padding: 0.6rem; border: 1px solid var(--border-color); border-radius: 6px; background: var(--input-bg); color: var(--text-main); }
.liste-resultats { list-style: none; padding: 0; margin-top: 1rem; border: 1px solid var(--border-color); border-radius: 6px; }
.liste-resultats li { padding: 0.75rem; cursor: pointer; border-bottom: 1px solid var(--border-color); color: var(--text-main); }
.liste-resultats li:hover { background: var(--border-color); }
.separateur { text-align: center; margin: 1.5rem 0; font-weight: bold; color: var(--text-muted); }
.bouton-externe { width: 100%; background: #6366f1; display: flex; justify-content: center; gap: 0.5rem; }
.grille { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem; }
.champ-groupe { display: flex; flex-direction: column; gap: 0.35rem; }
.champ-groupe label { display: flex; align-items: center; gap: 0.4rem; font-weight: 600; color: var(--text-muted); font-size: 0.9rem; }
.champ-groupe input, .champ-groupe select { padding: 0.6rem; border: 1px solid var(--border-color); border-radius: 6px; background: var(--input-bg); color: var(--text-main); font-size: 0.95rem; font-weight: normal; }
.pleine-largeur { grid-column: span 2; }
.champ-invalide { border-color: #dc2626 !important; background: rgba(220, 38, 38, 0.05) !important; }
.champ-valide { border-color: #16a34a !important; background: rgba(22, 163, 74, 0.05) !important; }
.message-erreur { color: #ef4444; font-size: 0.75rem; font-weight: 500; margin-top: 0.1rem; }
.paiement { display: flex; justify-content: space-between; align-items: center; background: var(--bg-page); padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem; }
.actions { display: flex; justify-content: flex-end; gap: 1rem; }
.bouton-annuler { background: #9ca3af; }
.bouton-valider { background: #16a34a; }
@media (max-width: 600px) { .grille { grid-template-columns: 1fr; } .pleine-largeur { grid-column: span 1; } .paiement { flex-direction: column; align-items: stretch; gap: 1rem; } }
</style>