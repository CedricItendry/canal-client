<script setup>
import { ref, onMounted } from 'vue'
import { lireParametres, modifierParametres } from '../../services/parametresApi'
import { formaterMontant } from '../../utils/formats'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'
import { Settings, Save } from 'lucide-vue-next'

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
    
    <div v-else class="carte-parametre">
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
  </div>
</template>

<style scoped>
.page-parametres {
  max-width: 48rem;
  margin: 0 auto;
}

.carte-parametre {
  background: #fff;
  border-radius: 8px;
  padding: 1.5rem;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
  margin-top: 1.5rem;
}

.carte-titre {
  margin-top: 0;
  margin-bottom: 1.5rem;
  color: #1f2937;
  border-bottom: 2px solid #f3f4f6;
  padding-bottom: 0.5rem;
}

.champ-groupe {
  margin-bottom: 1.5rem;
}

.champ-groupe label {
  display: block;
  font-weight: 600;
  color: #4b5563;
  margin-bottom: 0.5rem;
}

.champ-groupe input {
  width: 100%;
  max-width: 300px;
  padding: 0.6rem;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 1.1rem;
}

.aide {
  font-size: 0.85rem;
  color: #6b7280;
  margin-top: 0.5rem;
}

.bouton-enregistrer {
  background: #16a34a;
  width: 100%;
}
.bouton-enregistrer:hover {
  background: #15803d;
}
</style>