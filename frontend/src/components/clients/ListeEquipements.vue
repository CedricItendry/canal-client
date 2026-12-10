<script setup>
import { ref, computed } from 'vue'
import { ajouterEquipement } from '../../services/clientsApi'
import { useToastStore } from '../../stores/toast'
import { CreditCard, Tv, Package, Satellite, CheckCircle } from 'lucide-vue-next'

const props = defineProps({
  equipements: { type: Array, required: true },
  numclient: { type: Number, required: true }
})
const emit = defineEmits(['ajoute'])
const toast = useToastStore()

const chargement = ref(false)
const nouveauxNumeros = ref({ carte: '', decodeur: '', kit: '', parabole: '' })

const types = [
  { id: 'carte', label: 'Carte', icone: CreditCard, max: 14, placeholder: '14 chiffres' },
  { id: 'decodeur', label: 'Décodeur', icone: Tv, max: 20, placeholder: 'N° décodeur' },
  { id: 'kit', label: 'Kit', icone: Package, max: 20, placeholder: 'N° kit' },
  { id: 'parabole', label: 'Parabole', icone: Satellite, max: 20, placeholder: 'N° parabole' }
]

// Fonction pour trouver l'équipement existant selon son type
function getEquipement(type) {
  return props.equipements.find(e => e.type_equipement === type)
}

async function enregistrer(type) {
  const numero = nouveauxNumeros.value[type]
  if (!numero) return

  chargement.value = true
  try {
    await ajouterEquipement({
      numclient: props.numclient,
      type_equipement: type,
      numero: numero
    })
    toast.succes(`Équipement ${type} ajouté !`)
    nouveauxNumeros.value[type] = ''
    emit('ajoute') // Demande au parent de recharger les données
  } catch (e) {
    toast.erreur(e.message)
  } finally {
    chargement.value = false
  }
}
</script>

<template>
  <div class="carte-client">
    <h3 class="carte-titre">Équipements du client</h3>
    
    <ul class="liste-equipements">
      <li v-for="t in types" :key="t.id">
        <div class="info-type">
          <component :is="t.icone" :size="18" />
          <strong>{{ t.label }}</strong>
        </div>

        <!-- SI L'EQUIPEMENT EXISTE : LECTURE SEULE -->
        <div v-if="getEquipement(t.id)" class="equipement-existant">
          <span class="numero">{{ getEquipement(t.id).numero }}</span>
          <CheckCircle :size="16" class="icone-ok" />
        </div>

        <!-- SI L'EQUIPEMENT N'EXISTE PAS : CHAMP MODIFIABLE -->
        <div v-else class="equipement-manquant">
          <input 
            v-model="nouveauxNumeros[t.id]" 
            :placeholder="t.placeholder" 
            :maxlength="t.max"
            @keyup.enter="enregistrer(t.id)"
          />
          <button 
            @click="enregistrer(t.id)" 
            :disabled="chargement || !nouveauxNumeros[t.id]"
            class="bouton-ajout"
          >
            Ajouter
          </button>
        </div>
      </li>
    </ul>
  </div>
</template>

<style scoped>
.carte-client {
  background: var(--bg-card);
  border: 1px solid var(--border-color);
  border-radius: 8px;
  padding: 1.5rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}
.carte-titre {
  margin-top: 0; margin-bottom: 1.5rem; color: var(--text-main);
  font-size: 1.1rem; border-bottom: 2px solid var(--border-color);
  padding-bottom: 0.5rem;
}
.liste-equipements { list-style: none; padding: 0; margin: 0; }
.liste-equipements li {
  display: flex; flex-direction: column; gap: 0.5rem;
  padding: 1rem 0; border-bottom: 1px solid var(--border-color);
}
.liste-equipements li:last-child { border-bottom: none; padding-bottom: 0; }
.info-type { display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); font-size: 0.95rem; }

/* Mode lecture seule */
.equipement-existant {
  display: flex; justify-content: space-between; align-items: center;
  background: var(--bg-page); padding: 0.6rem 0.75rem;
  border-radius: 6px; border: 1px solid var(--border-color);
}
.numero { font-family: monospace; font-size: 1rem; color: var(--text-main); font-weight: bold; }
.icone-ok { color: #16a34a; }

/* Mode éditable */
.equipement-manquant { display: flex; gap: 0.5rem; }
.equipement-manquant input {
  flex: 1; padding: 0.5rem; border: 1px solid var(--border-color);
  border-radius: 6px; background: var(--input-bg); color: var(--text-main);
}
.bouton-ajout {
  padding: 0.5rem 1rem; background: #2563eb; font-size: 0.85rem;
}
.bouton-ajout:disabled { background: #9ca3af; cursor: not-allowed; }
</style>