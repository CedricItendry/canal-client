<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { ficheClient, modifierClient } from '../../services/clientsApi'
import { listerBouquets } from '../../services/bouquetsApi'
import { modifierAbonnement } from '../../services/abonnementsApi'
import { confirmerInstallation as apiConfirmerInstallation } from '../../services/inscriptionsApi'
import FormulaireClient from '../../components/clients/FormulaireClient.vue'
import ListeEquipements from '../../components/clients/ListeEquipements.vue'
import HistoriqueAbonnements from '../../components/clients/HistoriqueAbonnements.vue'
import FormulaireReabonnement from '../../components/abonnements/FormulaireReabonnement.vue'
import { formaterDate } from '../../utils/dates'
import { formaterMontant } from '../../utils/formats'
import { useToastStore } from '../../stores/toast'
import { Save, X } from 'lucide-vue-next'

const route = useRoute()
const numclient = Number(route.params.numclient)
const toast = useToastStore()

const client = ref(null)
const inscription = ref(null)
const equipements = ref([])
const abonnements = ref([])
const bouquets = ref([])
const chargement = ref(true)

// --- INSTALLATION ---
const modaleInstallation = ref(false)
const dateDebutInstallation = ref('')
const dateFinInstallation = ref('') // Remplacé par une ref modifiable
const chargementInstallation = ref(false)

// --- ABONNEMENT ---
const abonnementAModifier = ref(null)
const modifCodebq = ref('')
const modifPeriodes = ref(1)
const modifEnCours = ref(false)

const bouquetModifSelectionne = computed(() => bouquets.value.find(b => b.codebq === modifCodebq.value))
const montantModifCalcule = computed(() => !bouquetModifSelectionne.value ? 0 : bouquetModifSelectionne.value.prix * modifPeriodes.value)
const abonnementEnCours = computed(() => {
  if (!abonnements.value || abonnements.value.length === 0) return null
  const aujourdhui = new Date().toISOString().split('T')[0]
  
  // On cherche le dernier abonnement qui a une date de fin dans le futur
  const enCours = abonnements.value.filter(a => a.date_fin && a.date_fin >= aujourdhui)
  if (enCours.length === 0) return null
  
  // On prend le plus récent (le plus grand numab)
  return enCours.sort((a, b) => b.numab - a.numab)[0]
})
const abonnementEnAttente = computed(() => abonnements.value.find(a => !a.date_debut))

// --- CALCUL DE LA DATE DE FIN D'INSTALLATION ---
function calculerDateFinInstallation() {
  if (!dateDebutInstallation.value || !abonnementEnAttente.value) return
  const date = new Date(dateDebutInstallation.value)
  // On passe à 29 jours
  date.setDate(date.getDate() + (abonnementEnAttente.value.nombre_periodes * 29))
  dateFinInstallation.value = date.toISOString().split('T')[0]
}

// Si on change la date de début, on recalcule la date de fin
watch(dateDebutInstallation, () => {
  calculerDateFinInstallation()
})

// --- CHARGEMENT DES DONNEES ---
async function chargerFiche() {
  chargement.value = true
  try {
    const data = await ficheClient(numclient)
    client.value = data.client
    inscription.value = data.inscription
    equipements.value = data.equipements
    abonnements.value = data.abonnements
  } catch (e) {
    toast.erreur(e.message)
  } finally {
    chargement.value = false
  }
}

onMounted(async () => {
  chargerFiche()
  try { bouquets.value = await listerBouquets() } catch (e) { console.error(e) }
})

// --- SAUVEGARDE INFOS CLIENT ---
async function sauvegarderClient() {
  try {
    await modifierClient(client.value.numclient, {
      nom: client.value.nom, prenom: client.value.prenom,
      adresse: client.value.adresse, telephone: client.value.telephone
    })
    toast.succes('Informations mises à jour avec succès !')
  } catch (e) { toast.erreur(e.message) }
}

// --- LOGIQUE D'INSTALLATION ---
function ouvrirModaleInstallation() {
  dateDebutInstallation.value = new Date().toISOString().split('T')[0]
  calculerDateFinInstallation() // On calcule la date de fin dès l'ouverture
  modaleInstallation.value = true
}

async function validerInstallation() {
  if (!dateDebutInstallation.value || !dateFinInstallation.value) return
  chargementInstallation.value = true
  try {
    // On envoie la date de fin modifiée à l'API
    await apiConfirmerInstallation(numclient, dateDebutInstallation.value, dateFinInstallation.value)
    modaleInstallation.value = false
    await chargerFiche()
    toast.succes('Installation confirmée. L\'abonnement a démarré.')
  } catch (e) {
    toast.erreur(e.message)
  } finally {
    chargementInstallation.value = false
  }
}

// --- LOGIQUE DE MODIFICATION D'ABONNEMENT ---
function ouvrirModification(abonnement) {
  abonnementAModifier.value = abonnement
  modifCodebq.value = abonnement.codebq
  modifPeriodes.value = abonnement.nombre_periodes
}

async function validerModification() {
  if (modifEnCours.value) return
  modifEnCours.value = true
  try {
    await modifierAbonnement({
      numab: abonnementAModifier.value.numab, codebq: modifCodebq.value,
      nombre_periodes: modifPeriodes.value, montant_paye: montantModifCalcule.value
    })
    abonnementAModifier.value = null 
    await chargerFiche() 
    toast.succes('Abonnement corrigé avec succès !')
  } catch (e) {
    toast.erreur(e.message)
  } finally {
    modifEnCours.value = false
  }
}
</script>

<template>
  <div v-if="chargement">Chargement...</div>
  
  <div v-else-if="client" class="fiche-client">
    <h1>Fiche Client #{{ client.numclient }}</h1>
    <div class="grille-fiche">
      <div>
        <FormulaireClient v-model="client" />
        <button class="bouton-maj" @click="sauvegarderClient"><Save :size="16" /> Mettre à jour les infos</button>
        <div v-if="inscription" class="bloc-info">
          <h3>Installation</h3>
          <p>Date d'inscription : {{ formaterDate(inscription.date_inscription) }}</p>
          <div v-if="Number(inscription.installe) === 1" class="statut-installe">
            ✅ <strong>Installation confirmée</strong> (le {{ formaterDate(inscription.date_reception) }})
          </div>
          <div v-else class="statut-attente">
            <p>⏳ En attente d'installation.</p>
            <button class="bouton-valider" @click="ouvrirModaleInstallation">Confirmer l'installation</button>
          </div>
        </div>
      </div>
      <div><ListeEquipements :equipements="equipements" /></div>
    </div>

    <div style="margin-top: 2rem;">
      <h2>Historique des abonnements</h2>
      <HistoriqueAbonnements :abonnements="abonnements" @modifier="ouvrirModification" />
    </div>
    <div style="margin-top: 2rem;">
      <h2>Réabonner ce client</h2>
<FormulaireReabonnement 
  :numclient="numclient" 
  :dernier-abonnement="abonnementEnCours" 
  @enregistre="chargerFiche" 
/>    </div>
  </div>

  <!-- MODALE INSTALLATION -->
  <div v-if="modaleInstallation" class="modale-fond">
    <div class="modale-contenu">
      <div class="modale-entete">
        <h3>Confirmer l'installation</h3>
        <button class="bouton-fermer" @click="modaleInstallation = false"><X :size="20" /></button>
      </div>
      <div class="modale-corps">
        <fieldset>
          <legend>Démarrage de l'abonnement</legend>
          <label>Date de début <input v-model="dateDebutInstallation" type="date" required /></label>
          <!-- CHAMP MODIFIABLE ICI -->
          <label>Date de fin <input v-model="dateFinInstallation" type="date" required /></label>
        </fieldset>
        <div class="modale-actions">
          <button class="bouton-annuler" @click="modaleInstallation = false">Annuler</button>
          <button class="bouton-valider" @click="validerInstallation" :disabled="chargementInstallation">
            {{ chargementInstallation ? '...' : 'Démarrer' }}
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- MODALE MODIFICATION ABONNEMENT -->
  <div v-if="abonnementAModifier" class="modale-fond">
    <div class="modale-contenu">
      <div class="modale-entete">
        <h3>Corriger l'abonnement</h3>
        <button class="bouton-fermer" @click="abonnementAModifier = null"><X :size="20" /></button>
      </div>
      <div class="modale-corps">
        <fieldset>
          <legend>Nouveaux paramètres</legend>
          <label>Bouquet
            <select v-model="modifCodebq">
              <option v-for="b in bouquets" :key="b.codebq" :value="b.codebq">{{ b.libelle }} - {{ formaterMontant(b.prix) }}</option>
            </select>
          </label>
          <label>Nombre de périodes <input v-model.number="modifPeriodes" type="number" min="1" /></label>
          <p class="montant-recalc">Nouveau montant : <strong>{{ formaterMontant(montantModifCalcule) }}</strong></p>
        </fieldset>
        <div class="modale-actions">
          <button class="bouton-annuler" @click="abonnementAModifier = null">Annuler</button>
          <button class="bouton-valider" @click="validerModification" :disabled="modifEnCours">
            {{ modifEnCours ? '...' : 'Confirmer' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.fiche-client h1 { margin-bottom: 1.5rem; }
.grille-fiche { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
.bloc-info { background: var(--bg-card); color: var(--text-main); border: 1px solid var(--border-color); padding: 1rem; border-radius: 6px; margin-top: 1rem; }
.bloc-info h3 { margin-top: 0; margin-bottom: 0.5rem; color: var(--text-main); }
.bloc-info p { margin: 0.25rem 0; color: var(--text-muted); }
.bouton-maj { margin-top: 1rem; width: 100%; }
.statut-installe { background: rgba(34, 197, 94, 0.15); color: #4ade80; padding: 0.5rem; border-radius: 4px; border: 1px solid rgba(34, 197, 94, 0.3); margin-top: 0.5rem; }
.statut-attente { background: rgba(245, 158, 11, 0.15); color: #fbbf24; padding: 0.5rem; border-radius: 4px; border: 1px solid rgba(245, 158, 11, 0.3); margin-top: 0.5rem; }
.statut-attente p { margin: 0 0 0.5rem 0; }
.statut-attente button { margin-top: 0.25rem; background: #d97706; width: 100%; }
.statut-attente button:hover { background: #b45309; }
.modale-fond { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.6); display: flex; align-items: center; justify-content: center; z-index: 2000; padding: 1rem; }
.modale-contenu { background: var(--bg-card); color: var(--text-main); border-radius: 8px; width: 100%; max-width: 30rem; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5); overflow: hidden; border: 1px solid var(--border-color); }
.modale-entete { display: flex; justify-content: space-between; align-items: center; padding: 1rem 1.5rem; background: var(--bg-page); border-bottom: 1px solid var(--border-color); }
.modale-entete h3 { margin: 0; color: var(--text-main); }
.bouton-fermer { background: transparent; color: var(--text-muted); padding: 0.2rem; }
.bouton-fermer:hover { background: var(--border-color); color: var(--text-main); transform: none; }
.modale-corps { padding: 1.5rem; }
.modale-corps fieldset { margin-bottom: 1rem; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 4px; padding: 1rem; }
.modale-corps legend { color: var(--text-main); font-weight: bold; padding: 0 0.5rem; }
.modale-corps label { display: block; margin-bottom: 1rem; color: var(--text-muted); font-size: 0.9rem; font-weight: 600; }
.modale-corps input, .modale-corps select { width: 100%; padding: 0.5rem; margin-top: 0.25rem; background: var(--input-bg); color: var(--text-main); border: 1px solid var(--border-color); border-radius: 4px; }
.montant-recalc { font-size: 1.1rem; margin-top: 1rem; color: var(--text-main); }
.modale-actions { display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1.5rem; }
.bouton-annuler { background: #6b7280; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer;}
.bouton-annuler:hover { background: #4b5563; transform: none; }
.bouton-valider { background: #16a34a; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; display: flex; gap: 0.5rem;}
.bouton-valider:hover { background: #15803d; transform: none; }
@media (max-width: 768px) { .grille-fiche { grid-template-columns: 1fr; } }
</style>