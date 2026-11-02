<script setup>
import { ref, onMounted } from 'vue'
import { lireParametres, modifierParametres } from '../../services/parametresApi'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'
import { useThemeStore } from '../../stores/theme'
// On fusionne tous les imports d'icônes sur une seule ligne
import { Settings, Save, Moon, Sun } from 'lucide-vue-next'

const themeStore = useThemeStore()

const prixEquipement = ref(0)
const erreur = ref('')
const succes = ref('')
const chargement = ref(true)
const enregistrement = ref(false)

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
</script>

<template>
  <div class="page-parametres">
    <h1><Settings :size="24" style="vertical-align: middle; margin-right: 8px;" /> Paramètres de l'application</h1>
    
    <MessageAlerte v-if="erreur" type="erreur" :message="erreur" />
    <MessageAlerte v-if="succes" type="succes" :message="succes" />

    <div v-if="chargement">Chargement...</div>
    
    <div v-else>
      <!-- CARTE 1 : PRIX DE L'ÉQUIPEMENT -->
      <div class="carte-parametre">
        <h3 class="carte-titre">Tarification des équipements</h3>
        
        <div class="champ-groupe">
          <label>Prix de l'équipement complet (Ar)</label>
          <div class="input-avec-icone">
            <input v-model.number="prixEquipement" type="number" min="0" step="1000" />
          </div>
          <p class="aide">Ce prix s'ajoute au prix du bouquet choisi lors de l'inscription.</p>
        </div>

        <button @click="sauvegarder" :disabled="enregistrement" class="bouton-enregistrer">
          <Save :size="18" />
          {{ enregistrement ? 'Enregistrement...' : 'Enregistrer les modifications' }}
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
    </div>
  </div>
</template>

<style scoped>
.page-parametres {
  max-width: 48rem;
  margin: 0 auto;
}

.carte-parametre {
  background: var(--bg-card); /* Utilisation de la variable CSS */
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
}

.champ-groupe {
  margin-bottom: 1.5rem;
}

.champ-groupe label {
  display: block;
  font-weight: 600;
  color: var(--text-main);
  margin-bottom: 0.5rem;
}

.champ-groupe input {
  width: 100%;
  max-width: 300px;
  padding: 0.6rem;
  border: 1px solid var(--border-color);
  border-radius: 6px;
  font-size: 1.1rem;
  background: var(--input-bg);
  color: var(--text-main);
}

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
</style>