<script setup>
import { ref, onMounted } from 'vue'
import { listerBouquets, modifierBouquet } from '../../services/bouquetsApi'
import { formaterMontant } from '../../utils/formats'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'
import { Pencil, X, Save } from 'lucide-vue-next'

const bouquets = ref([])
const erreur = ref('')
const succes = ref('')
const chargement = ref(true)

// --- ÉTATS DE LA MODALE ---
const bouquetAModifier = ref(null)
const modifChaines = ref(0)
const modifPrix = ref(0)
const enregistrement = ref(false)

async function chargerBouquets() {
  chargement.value = true
  try {
    bouquets.value = await listerBouquets()
  } catch (e) {
    erreur.value = e.message
  } finally {
    chargement.value = false
  }
}

onMounted(() => {
  chargerBouquets()
})

function ouvrirModification(bouquet) {
  bouquetAModifier.value = bouquet
  modifChaines.value = bouquet.nb_chaines
  modifPrix.value = bouquet.prix
  erreur.value = ''
  succes.value = ''
}

async function validerModification() {
  if (enregistrement.value) return
  enregistrement.value = true
  try {
    await modifierBouquet({
      codebq: bouquetAModifier.value.codebq,
      nb_chaines: modifChaines.value,
      prix: modifPrix.value
    })
    succes.value = `Le bouquet ${bouquetAModifier.value.libelle} a été mis à jour.`
    bouquetAModifier.value = null
    await chargerBouquets()
  } catch (e) {
    erreur.value = e.message
  } finally {
    enregistrement.value = false
  }
}
</script>

<template>
  <div>
    <h1>Bouquets</h1>
    
    <MessageAlerte v-if="erreur" type="erreur" :message="erreur" />
    <MessageAlerte v-if="succes" type="succes" :message="succes" />

    <div v-if="chargement">Chargement des bouquets...</div>
    
    <table v-else class="tableau">
      <thead>
        <tr>
          <th>Code</th>
          <th>Bouquet</th>
          <th>Chaînes</th>
          <th>Prix (30j)</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="b in bouquets" :key="b.codebq">
          <td><strong>{{ b.codebq }}</strong></td>
          <td>{{ b.libelle }}</td>
          <td>{{ b.nb_chaines }}</td>
          <td>{{ formaterMontant(b.prix) }}</td>
          <td>
            <button class="bouton-action" @click="ouvrirModification(b)">
              <Pencil :size="16" /> Modifier
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- MODALE DE MODIFICATION -->
  <div v-if="bouquetAModifier" class="modale-fond">
    <div class="modale-contenu">
      <div class="modale-entete">
        <h3>Modifier le bouquet {{ bouquetAModifier.libelle }}</h3>
        <button class="bouton-fermer" @click="bouquetAModifier = null"><X :size="20" /></button>
      </div>

      <div class="modale-corps">
        <div class="champ-groupe">
          <label>Nombre de chaînes</label>
          <input v-model.number="modifChaines" type="number" min="0" required />
        </div>

        <div class="champ-groupe">
          <label>Prix pour 30 jours (Ar)</label>
          <input v-model.number="modifPrix" type="number" min="0" step="500" required />
        </div>

        <div class="modale-actions">
          <button class="bouton-annuler" @click="bouquetAModifier = null">Annuler</button>
          <button class="bouton-valider" @click="validerModification" :disabled="enregistrement">
            <Save :size="18" />
            {{ enregistrement ? 'Enregistrement...' : 'Enregistrer' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* Style du bouton d'action dans le tableau */
.bouton-action {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.3rem 0.6rem;
  background: #2563eb;
  color: #fff;
  border-radius: 6px;
  border: none;
  font-size: 0.8rem;
  cursor: pointer;
  transition: background 0.15s;
}
.bouton-action:hover {
  background: #1d4ed8;
  transform: none; /* Pour éviter que le bouton grossisse */
}

/* --- MODALE --- */
.modale-fond {
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 2000;
  padding: 1rem;
}

.modale-contenu {
  background: #fff;
  border-radius: 8px;
  width: 100%;
  max-width: 25rem;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
  overflow: hidden;
}

.modale-entete {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 1.5rem;
  background: #f3f4f6;
  border-bottom: 1px solid #e5e7eb;
}

.modale-entete h3 { margin: 0; font-size: 1.1rem; color: #111827; }
.bouton-fermer { background: transparent; color: #6b7280; padding: 0.2rem; cursor: pointer; border: none;}
.bouton-fermer:hover { background: #e5e7eb; color: #111827; transform: none;}

.modale-corps { padding: 1.5rem; }

.champ-groupe {
  margin-bottom: 1rem;
}
.champ-groupe label {
  display: block;
  font-size: 0.9rem;
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.3rem;
}
.champ-groupe input {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 1rem;
}
.champ-groupe input:focus {
  outline: none;
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.modale-actions {
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
  margin-top: 1.5rem;
}
.bouton-annuler { background: #9ca3af; padding: 0.5rem 1rem; border: none; color: white; border-radius: 6px; cursor: pointer;}
.bouton-annuler:hover { background: #6b7280; transform: none;}
.bouton-valider { background: #16a34a; padding: 0.5rem 1rem; border: none; color: white; border-radius: 6px; cursor: pointer; display: flex; gap: 0.5rem;}
.bouton-valider:hover { background: #15803d; transform: none;}
</style>