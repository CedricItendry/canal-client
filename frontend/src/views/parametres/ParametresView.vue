<script setup>
import { ref, onMounted, computed } from 'vue'
import { lireParametres, modifierParametres } from '../../services/parametresApi'
import { changerMotDePasse } from '../../services/authApi'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'
import { useThemeStore } from '../../stores/theme'
import { Settings, Save, Moon, Sun, Lock, Eye, EyeOff } from 'lucide-vue-next'

const themeStore = useThemeStore()

// --- PRIX EQUIPEMENT ---
const prixEquipement = ref(0)
const erreur = ref('')
const succes = ref('')
const chargement = ref(true)
const enregistrement = ref(false)

// --- CHANGEMENT DE MOT DE PASSE ---
const ancienMdp = ref('')
const nouveauMdp = ref('')
const confirmationMdp = ref('')
const erreurMdp = ref('')
const succesMdp = ref('')
const chargementMdp = ref(false)

// --- VISIBILITÉ DES MOTS DE PASSE ---
const voirAncien = ref(false)
const voirNouveau = ref(false)
const voirConfirmation = ref(false)

// Validation du mot de passe
const erreursMdpCalculees = computed(() => {
  const e = {}
  if (nouveauMdp.value && nouveauMdp.value.length < 4) {
    e.nouveauMdp = 'Le mot de passe doit faire au moins 4 caractères.'
  }
  if (confirmationMdp.value && nouveauMdp.value !== confirmationMdp.value) {
    e.confirmationMdp = 'Les deux mots de passe ne correspondent pas.'
  }
  return e
})

onMounted(async () => {
  try {
    const data = await lireParametres()
    prixEquipement.value = data.prix_equipement
  } catch (e) {
    erreur.value = e.message
  } finally {
    chargement.value = false
  }
})

async function sauvegarder() {
  erreur.value = ''
  succes.value = ''
  enregistrement.value = true
  try {
    await modifierParametres({ prix_equipement: prixEquipement.value })
    succes.value = 'Paramètres enregistrés avec succès ! Les prochaines inscriptions utiliseront ce prix.'
  } catch (e) {
    erreur.value = e.message
  } finally {
    enregistrement.value = false
  }
}

async function validerMotDePasse() {
  erreurMdp.value = ''
  succesMdp.value = ''

  if (!ancienMdp.value || !nouveauMdp.value || !confirmationMdp.value) {
    erreurMdp.value = 'Veuillez remplir tous les champs.'
    return
  }
  if (Object.keys(erreursMdpCalculees.value).length > 0) {
    erreurMdp.value = 'Veuillez corriger les erreurs ci-dessous.'
    return
  }

  chargementMdp.value = true
  try {
    await changerMotDePasse({
      ancien_mdp: ancienMdp.value,
      nouveau_mdp: nouveauMdp.value
    })
    succesMdp.value = 'Mot de passe modifié avec succès !'
    ancienMdp.value = ''
    nouveauMdp.value = ''
    confirmationMdp.value = ''
    // On remasque les champs après validation
    voirAncien.value = false
    voirNouveau.value = false
    voirConfirmation.value = false
  } catch (e) {
    erreurMdp.value = e.message
  } finally {
    chargementMdp.value = false
  }
}
</script>

<template>
  <div class="page-parametres">
    <h1><Settings :size="24" style="vertical-align: middle; margin-right: 8px;" /> Paramètres de l'application</h1>
    
    <div v-if="chargement">Chargement...</div>
    
    <div v-else>
      <!-- CARTE 1 : PRIX DE L'ÉQUIPEMENT -->
      <div class="carte-parametre">
        <h3 class="carte-titre">Tarification des équipements</h3>
        <MessageAlerte v-if="erreur" type="erreur" :message="erreur" />
        <MessageAlerte v-if="succes" type="succes" :message="succes" />
        
        <div class="champ-groupe">
          <label>Prix de l'équipement complet (Ar)</label>
          <div class="input-avec-icone">
            <input v-model.number="prixEquipement" type="number" min="0" step="1000" />
          </div>
          <p class="aide">Ce prix s'ajoute au prix du bouquet choisi lors de l'inscription.</p>
        </div>

        <button @click="sauvegarder" :disabled="enregistrement" class="bouton-enregistrer">
          <Save :size="18" />
          {{ enregistrement ? 'Enregistrement...' : 'Enregistrer le prix' }}
        </button>
      </div>

      <!-- CARTE 2 : APPARENCE (MODE SOMBRE) -->
      <div class="carte-parametre" style="margin-top: 1.5rem;">
        <h3 class="carte-titre">Apparence de l'application</h3>
        <p style="margin-bottom: 1rem; color: var(--text-muted);">
          Choisissez le thème qui vous convient le mieux pour travailler.
        </p>
        
        <button @click="themeStore.basculerTheme" class="bouton-theme">
          <Moon v-if="!themeStore.estSombre" :size="18" />
          <Sun v-else :size="18" />
          {{ themeStore.estSombre ? 'Passer en mode clair' : 'Passer en mode sombre' }}
        </button>
      </div>

      <!-- CARTE 3 : CHANGER LE MOT DE PASSE -->
      <div class="carte-parametre" style="margin-top: 1.5rem; margin-bottom: 2rem;">
        <h3 class="carte-titre"><Lock :size="18" style="vertical-align: text-bottom; margin-right: 5px;" /> Sécurité</h3>
        <p style="margin-bottom: 1rem; color: var(--text-muted);">
          Modifiez le mot de passe de votre compte agent.
        </p>

        <MessageAlerte v-if="erreurMdp" type="erreur" :message="erreurMdp" />
        <MessageAlerte v-if="succesMdp" type="succes" :message="succesMdp" />

        <div class="formulaire-mdp">
          <!-- ANCIEN MOT DE PASSE -->
          <div class="champ-groupe">
            <label>Ancien mot de passe</label>
            <div class="input-mot-de-passe">
              <input 
                v-model="ancienMdp" 
                :type="voirAncien ? 'text' : 'password'" 
                placeholder="Entrez votre mot de passe actuel" 
              />
              <button type="button" class="oeil" @click="voirAncien = !voirAncien" title="Afficher/Masquer">
                <EyeOff v-if="voirAncien" :size="18" />
                <Eye v-else :size="18" />
              </button>
            </div>
          </div>

          <!-- NOUVEAU MOT DE PASSE -->
          <div class="champ-groupe">
            <label>Nouveau mot de passe</label>
            <div class="input-mot-de-passe" :class="{ 'champ-invalide-wrapper': erreursMdpCalculees.nouveauMdp }">
              <input 
                v-model="nouveauMdp" 
                :type="voirNouveau ? 'text' : 'password'" 
                placeholder="Au moins 4 caractères"
              />
              <button type="button" class="oeil" @click="voirNouveau = !voirNouveau" title="Afficher/Masquer">
                <EyeOff v-if="voirNouveau" :size="18" />
                <Eye v-else :size="18" />
              </button>
            </div>
            <span v-if="erreursMdpCalculees.nouveauMdp" class="message-erreur">{{ erreursMdpCalculees.nouveauMdp }}</span>
          </div>

          <!-- CONFIRMATION -->
          <div class="champ-groupe">
            <label>Confirmer le nouveau mot de passe</label>
            <div class="input-mot-de-passe" :class="{ 'champ-invalide-wrapper': erreursMdpCalculees.confirmationMdp }">
              <input 
                v-model="confirmationMdp" 
                :type="voirConfirmation ? 'text' : 'password'" 
                placeholder="Répétez le nouveau mot de passe"
              />
              <button type="button" class="oeil" @click="voirConfirmation = !voirConfirmation" title="Afficher/Masquer">
                <EyeOff v-if="voirConfirmation" :size="18" />
                <Eye v-else :size="18" />
              </button>
            </div>
            <span v-if="erreursMdpCalculees.confirmationMdp" class="message-erreur">{{ erreursMdpCalculees.confirmationMdp }}</span>
          </div>

          <button @click="validerMotDePasse" :disabled="chargementMdp" class="bouton-enregistrer" style="background: #2563eb; margin-top: 0.5rem;">
            <Lock :size="18" />
            {{ chargementMdp ? 'Modification...' : 'Changer le mot de passe' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.page-parametres {
  max-width: 48rem;
  margin: 0 auto;
}

.carte-parametre {
  background: var(--bg-card);
  color: var(--text-main);
  border: 1px solid var(--border-color);
  border-radius: 8px;
  padding: 1.5rem;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.carte-titre {
  margin-top: 0;
  margin-bottom: 1.5rem;
  color: var(--text-main);
  border-bottom: 2px solid var(--border-color);
  padding-bottom: 0.5rem;
  display: flex;
  align-items: center;
}

.champ-groupe {
  margin-bottom: 1.25rem;
}

.champ-groupe label {
  display: block;
  font-weight: 600;
  color: var(--text-main);
  margin-bottom: 0.5rem;
  font-size: 0.9rem;
}

/* On cible les inputs hors de .input-mot-de-passe pour le prix */
.champ-groupe > input {
  width: 100%;
  padding: 0.6rem;
  border: 1px solid var(--border-color);
  border-radius: 6px;
  font-size: 1rem;
  background: var(--input-bg);
  color: var(--text-main);
}

.champ-groupe > input:focus {
  outline: none;
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

/* --- DESIGN DU CHAMP MOT DE PASSE --- */
.formulaire-mdp {
  max-width: 400px;
}

.input-mot-de-passe {
  display: flex;
  align-items: center;
  width: 100%;
  border: 1px solid var(--border-color);
  border-radius: 6px;
  background: var(--input-bg);
  padding-right: 0.35rem;
}

.input-mot-de-passe:focus-within {
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

/* Si le champ a une erreur, c'est le conteneur complet qui devient rouge */
.champ-invalide-wrapper {
  border-color: #dc2626 !important;
  background: rgba(220, 38, 38, 0.05) !important;
}

.input-mot-de-passe input {
  flex: 1;
  min-width: 0;
  width: auto;
  border: none;
  outline: none;
  background: transparent;
  box-shadow: none;
  padding: 0.6rem 0.75rem;
  color: var(--text-main);
  font-size: 1rem;
}

.input-mot-de-passe input:focus {
  border: none;
  box-shadow: none;
}

.oeil {
  flex-shrink: 0;
  width: auto;
  margin-top: 0;
  padding: 0.3rem;
  border-radius: 4px;
  background: transparent;
  color: var(--text-muted);
  cursor: pointer;
  border: none;
}

.oeil:hover {
  background: var(--border-color);
  color: var(--text-main);
  transform: none;
}

/* Styles existants */
.aide {
  font-size: 0.85rem;
  color: var(--text-muted);
  margin-top: 0.5rem;
}

.bouton-enregistrer {
  background: #16a34a;
  width: 100%;
  padding: 0.8rem;
}
.bouton-enregistrer:hover {
  background: #15803d;
}

.bouton-theme {
  background: #4b5563;
  width: 100%;
  padding: 0.8rem;
}
.bouton-theme:hover {
  background: #374151;
}

/* Validation */
.message-erreur { color: #ef4444; font-size: 0.75rem; font-weight: 500; margin-top: 0.1rem; display: block; }
</style>