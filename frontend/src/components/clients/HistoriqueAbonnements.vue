<script setup>
import { computed } from 'vue'
import { formaterMontant } from '../../utils/formats'
import { formaterDate, joursRestants } from '../../utils/dates'
import TableauDonnees from '../commun/TableauDonnees.vue'
import { Pencil } from 'lucide-vue-next'

const props = defineProps({
  abonnements: { type: Array, required: true },
})
const emit = defineEmits(['modifier'])

const colonnes = [
  { cle: 'libelle', titre: 'Bouquet' },
  { cle: 'nombre_periodes', titre: 'Périodes' },
  { cle: 'montant_paye', titre: 'Montant payé' },
  { cle: 'date_debut', titre: 'Début' },
  { cle: 'date_fin', titre: 'Fin' },
  { cle: 'etat', titre: 'État / Statut' },
  { cle: 'actions', titre: 'Action' }
]

// 1. On trie les abonnements par date de début (du plus ancien au plus récent)
const abonnementsTries = computed(() => {
  return [...props.abonnements].sort((a, b) => {
    if (!a.date_debut) return 1
    if (!b.date_debut) return -1
    return new Date(a.date_debut) - new Date(b.date_debut)
  })
})

// 2. On identifie l'abonnement le plus récent (le plus grand numab)
const dernierNumab = computed(() => {
  if (props.abonnements.length === 0) return null
  return Math.max(...props.abonnements.map(a => a.numab))
})

// 3. Logique d'affichage des badges
function getEtatBadge(ligne) {
  const estLeDernier = ligne.numab === dernierNumab.value
  
  // Pas de dates = En attente d'installation
  if (!ligne.date_fin) {
    return { texte: 'En attente', classe: 'badge-attente' }
  }
  
  const aujourdhui = new Date()
  aujourdhui.setHours(0,0,0,0)
  const fin = new Date(ligne.date_fin)
  
  // Si c'est un ancien abonnement (peu importe sa date)
  if (!estLeDernier) {
    if (fin < aujourdhui) return { texte: 'Expiré', classe: 'badge-expire' }
    return { texte: 'Clôturé (remplacé)', classe: 'badge-remplace' }
  }
  
  // Si c'est le dernier abonnement (le vrai actuel)
  if (fin < aujourdhui) {
    return { texte: 'Expiré', classe: 'badge-expire' }
  }
  
  const jours = joursRestants(ligne.date_fin)
  if (jours === 0) return { texte: 'Dernier jour', classe: 'badge-bientot' }
  return { texte: `Actif (${jours} j)`, classe: 'badge-en-cours' }
}
</script>

<template>
  <TableauDonnees :colonnes="colonnes" :lignes="abonnementsTries" cle-ligne="numab">
    <template #cellule-montant_paye="{ ligne }">{{ formaterMontant(ligne.montant_paye) }}</template>
    
    <template #cellule-date_debut="{ ligne }">
      {{ ligne.date_debut ? formaterDate(ligne.date_debut) : '-' }}
    </template>
    
    <template #cellule-date_fin="{ ligne }">
      {{ ligne.date_fin ? formaterDate(ligne.date_fin) : '-' }}
    </template>
    
    <template #cellule-etat="{ ligne }">
      <span class="badge" :class="getEtatBadge(ligne).classe">
        {{ getEtatBadge(ligne).texte }}
      </span>
    </template>

    <!-- On utilise le numab pour savoir si c'est le dernier -->
    <template #cellule-actions="{ ligne }">
      <button 
        v-if="ligne.numab === dernierNumab" 
        class="bouton-icone bouton-petit" 
        @click="emit('modifier', ligne)"
        title="Corriger cet abonnement"
      >
        <Pencil :size="14" /> Modifier
      </button>
      <span v-else class="texte-gris">Archivé</span>
    </template>
  </TableauDonnees>
</template>

<style scoped>
.badge {
  padding: 0.35rem 0.6rem;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: bold;
  white-space: nowrap;
  display: inline-block;
}

.badge-attente { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
.badge-en-cours { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
.badge-bientot { background: #ffedd5; color: #9a3412; border: 1px solid #fdba74; }
.badge-expire { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
.badge-remplace { background: #e5e7eb; color: #4b5563; border: 1px solid #d1d5db; }

.texte-gris { color: #9ca3af; font-size: 0.8rem; font-style: italic; }
.bouton-petit { padding: 0.25rem 0.6rem; font-size: 0.8rem; }
</style>