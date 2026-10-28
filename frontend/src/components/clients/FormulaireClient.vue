<script setup>
import { computed, ref } from 'vue'
import { User, UserCheck, MapPin, Phone } from 'lucide-vue-next'

const props = defineProps({
  modelValue: { type: Object, required: true }
})
const emit = defineEmits(['update:modelValue'])

function updateChamp(champ, valeur) {
  emit('update:modelValue', { ...props.modelValue, [champ]: valeur })
}

const touche = ref({ nom: false, prenom: false, telephone: false })

const erreurs = computed(() => {
  const e = {}
  const nom = props.modelValue.nom || ''
  const prenom = props.modelValue.prenom || ''
  const telephone = props.modelValue.telephone || ''

  if (nom && /[0-9]/.test(nom)) e.nom = 'Le nom ne doit pas contenir de chiffres.'
  if (prenom && /[0-9]/.test(prenom)) e.prenom = 'Le prénom ne doit pas contenir de chiffres.'

  if (telephone) {
    if (/[a-zA-Z]/.test(telephone)) {
      e.telephone = 'Le téléphone ne doit pas contenir de lettres.'
    } else {
      const nbChiffres = telephone.replace(/\D/g, '').length
      if (nbChiffres > 10) {
        e.telephone = 'Le téléphone ne doit pas dépasser 10 chiffres.'
      } else if (nbChiffres > 0 && nbChiffres < 8) {
        e.telephone = 'Le téléphone doit contenir au moins 8 chiffres.'
      }
    }
  }
  return e
})

const estInvalide = (champ) => touche.value[champ] && !!erreurs.value[champ]
const estValide = (champ) => touche.value[champ] && props.modelValue[champ] && !erreurs.value[champ]

defineExpose({
  marquerToutTouche: () => {
    touche.value.nom = true
    touche.value.prenom = true
    touche.value.telephone = true
  },
  aDesErreurs: computed(() => Object.keys(erreurs.value).length > 0)
})
</script>

<template>
  <div class="carte-client">
    <h3 class="carte-titre">Informations personnelles</h3>
    
    <div class="grille-champs">
      <!-- NOM -->
      <div class="champ-groupe">
        <label>Nom</label>
        <div class="input-avec-icone">
          <User class="icone" :size="18" />
          <input
            :value="modelValue.nom"
            @input="updateChamp('nom', $event.target.value)"
            @blur="touche.nom = true"
            :class="{ 'champ-invalide': estInvalide('nom'), 'champ-valide': estValide('nom') }"
            placeholder="Ex: Rakoto"
            required
          />
        </div>
        <span v-if="estInvalide('nom')" class="message-erreur">{{ erreurs.nom }}</span>
      </div>

      <!-- PRENOM -->
      <div class="champ-groupe">
        <label>Prénom</label>
        <div class="input-avec-icone">
          <UserCheck class="icone" :size="18" />
          <input
            :value="modelValue.prenom"
            @input="updateChamp('prenom', $event.target.value)"
            @blur="touche.prenom = true"
            :class="{ 'champ-invalide': estInvalide('prenom'), 'champ-valide': estValide('prenom') }"
            placeholder="Ex: Rivo"
            required
          />
        </div>
        <span v-if="estInvalide('prenom')" class="message-erreur">{{ erreurs.prenom }}</span>
      </div>

      <!-- ADRESSE (prend toute la largeur) -->
      <div class="champ-groupe pleine-largeur">
        <label>Adresse complète</label>
        <div class="input-avec-icone">
          <MapPin class="icone" :size="18" />
          <input
            :value="modelValue.adresse"
            @input="updateChamp('adresse', $event.target.value)"
            placeholder="Ex: Lot 12 Fianarantsoa"
            required
          />
        </div>
      </div>

      <!-- TELEPHONE -->
      <div class="champ-groupe">
        <label>Téléphone</label>
        <div class="input-avec-icone">
          <Phone class="icone" :size="18" />
          <input
            :value="modelValue.telephone"
            @input="updateChamp('telephone', $event.target.value)"
            @blur="touche.telephone = true"
            :class="{ 'champ-invalide': estInvalide('telephone'), 'champ-valide': estValide('telephone') }"
            placeholder="Ex: 034 12 345 67"
            required
          />
        </div>
        <span v-if="estInvalide('telephone')" class="message-erreur">{{ erreurs.telephone }}</span>
      </div>
    </div>
  </div>
</template>

<style scoped>
.carte-client {
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.carte-titre {
  margin-top: 0;
  margin-bottom: 1.5rem;
  color: #1f2937;
  font-size: 1.1rem;
  border-bottom: 2px solid #f3f4f6;
  padding-bottom: 0.5rem;
}

.grille-champs {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.25rem;
}

.champ-groupe {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
}

.pleine-largeur {
  grid-column: span 2;
}

.champ-groupe label {
  font-size: 0.85rem;
  font-weight: 600;
  color: #4b5563;
}

/* Le conteneur de l'input avec l'icône */
.input-avec-icone {
  position: relative;
  display: flex;
  align-items: center;
}

.input-avec-icone .icone {
  position: absolute;
  left: 0.75rem;
  color: #9ca3af;
  pointer-events: none; /* L'icône ne gêne pas le clic */
}

.input-avec-icone input {
  width: 100%;
  padding: 0.6rem 0.75rem 0.6rem 2.5rem; /* Padding à gauche pour l'icône */
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 0.95rem;
  transition: all 0.2s;
}

.input-avec-icone input:focus {
  outline: none;
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

/* Reprise des classes globales de validation */
.champ-invalide {
  border-color: #dc2626 !important;
  background: #fef2f2;
}
.champ-invalide:focus {
  box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1) !important;
}

.champ-valide {
  border-color: #16a34a !important;
  background: #f0fdf4;
}
.champ-valide:focus {
  box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1) !important;
}

.message-erreur {
  color: #dc2626;
  font-size: 0.75rem;
  font-weight: 500;
  margin-top: 0.1rem;
}

/* Sur mobile, on repasse sur une seule colonne */
@media (max-width: 600px) {
  .grille-champs {
    grid-template-columns: 1fr;
  }
  .pleine-largeur {
    grid-column: span 1;
  }
}
</style>