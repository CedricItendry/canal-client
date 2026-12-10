<script setup>
import { computed, ref } from 'vue'
import { User, UserCheck, MapPin, Phone, Hash } from 'lucide-vue-next'

const props = defineProps({
  modelValue: { type: Object, required: true }
})
const emit = defineEmits(['update:modelValue'])

function updateChamp(champ, valeur) {
  emit('update:modelValue', { ...props.modelValue, [champ]: valeur })
}

function formaterTelephone(event) {
  let chiffres = event.target.value.replace(/\D/g, '')
  if (chiffres.length > 10) chiffres = chiffres.slice(0, 10)
  let formate = chiffres
  if (chiffres.length > 6) {
    formate = `${chiffres.slice(0, 3)} ${chiffres.slice(3, 5)} ${chiffres.slice(5, 8)} ${chiffres.slice(8, 10)}`
  } else if (chiffres.length > 2) {
    formate = `${chiffres.slice(0, 3)} ${chiffres.slice(3)}`
  }
  event.target.value = formate
  updateChamp('telephone', formate)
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

      <!-- ADRESSE -->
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
            @input="formaterTelephone" 
            @blur="touche.telephone = true"
            :class="{ 'champ-invalide': estInvalide('telephone'), 'champ-valide': estValide('telephone') }"
            inputmode="numeric"
            placeholder="Ex: 034 12 345 67"
            required
          />
        </div>
        <span v-if="estInvalide('telephone')" class="message-erreur">{{ erreurs.telephone }}</span>
      </div>

      <!-- NOUVEAU CHAMP : NUMERO ABONNE (Optionnel) -->
      <div class="champ-groupe">
        <label>N° Abonné (Optionnel)</label>
        <div class="input-avec-icone">
          <Hash class="icone" :size="18" />
          <input
            :value="modelValue.numero_abonne"
            @input="updateChamp('numero_abonne', $event.target.value)"
            placeholder="Ex: 12345678"
          />
        </div>
      </div>
      
    </div>
  </div>
</template>

<style scoped>
.carte-client {
  background: var(--bg-card);
  border: 1px solid var(--border-color);
  border-radius: 8px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.carte-titre {
  margin-top: 0;
  margin-bottom: 1.5rem;
  color: var(--text-main);
  font-size: 1.1rem;
  border-bottom: 2px solid var(--border-color);
  padding-bottom: 0.5rem;
}

.grille-champs {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.25rem;
}

.champ-groupe { display: flex; flex-direction: column; gap: 0.35rem; }
.pleine-largeur { grid-column: span 2; }

.champ-groupe label { font-size: 0.85rem; font-weight: 600; color: var(--text-muted); }

.input-avec-icone { position: relative; display: flex; align-items: center; }

.input-avec-icone .icone { position: absolute; left: 0.75rem; color: var(--text-muted); pointer-events: none; }

.input-avec-icone input {
  width: 100%; padding: 0.6rem 0.75rem 0.6rem 2.5rem;
  border: 1px solid var(--border-color); background: var(--input-bg);
  color: var(--text-main); border-radius: 6px; font-size: 0.95rem; transition: all 0.2s;
}

.input-avec-icone input:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }

.champ-invalide { border-color: #dc2626 !important; background: rgba(220, 38, 38, 0.05) !important; }
.champ-valide { border-color: #16a34a !important; background: rgba(22, 163, 74, 0.05) !important; }
.message-erreur { color: #ef4444; font-size: 0.75rem; font-weight: 500; margin-top: 0.1rem; }

@media (max-width: 600px) {
  .grille-champs { grid-template-columns: 1fr; }
  .pleine-largeur { grid-column: span 1; }
}
</style>