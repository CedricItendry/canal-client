<script setup>
import { computed, ref } from 'vue'

const props = defineProps({
  modelValue: { type: Object, required: true }
})
const emit = defineEmits(['update:modelValue'])

const client = computed({
  get: () => props.modelValue,
  set: (val) => emit('update:modelValue', val)
})

// Mémorise si l'utilisateur a déjà interagi avec le champ (pour ne pas
// afficher les erreurs dès l'ouverture de la page)
const touche = ref({ nom: false, prenom: false, telephone: false })

// Règles de validation
const erreurs = computed(() => {
  const e = {}

  // Nom et Prénom : pas de chiffres
  if (client.value.nom && /[0-9]/.test(client.value.nom)) {
    e.nom = 'Le nom ne doit pas contenir de chiffres.'
  }
  if (client.value.prenom && /[0-9]/.test(client.value.prenom)) {
    e.prenom = 'Le prénom ne doit pas contenir de chiffres.'
  }

  // Téléphone : pas de lettres, max 10 chiffres
  if (client.value.telephone) {
    if (/[a-zA-Z]/.test(client.value.telephone)) {
      e.telephone = 'Le téléphone ne doit pas contenir de lettres.'
    } else {
      const nbChiffres = client.value.telephone.replace(/\D/g, '').length
      if (nbChiffres > 10) {
        e.telephone = 'Le téléphone ne doit pas dépasser 10 chiffres.'
      } else if (nbChiffres > 0 && nbChiffres < 8) {
        e.telephone = 'Le téléphone doit contenir au moins 8 chiffres.'
      }
    }
  }

  return e
})

// Aides pour les classes CSS
const estInvalide = (champ) => touche.value[champ] && !!erreurs.value[champ]
const estValide = (champ) => touche.value[champ] && client.value[champ] && !erreurs.value[champ]

// Fonction exposée pour forcer l'affichage des erreurs au moment de soumettre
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
  <fieldset class="formulaire-client">
    <legend>Informations du client</legend>

    <!-- NOM -->
    <label>
      Nom
      <input
        v-model="client.nom"
        @blur="touche.nom = true"
        :class="{ 'champ-invalide': estInvalide('nom'), 'champ-valide': estValide('nom') }"
        required
      />
      <span v-if="estInvalide('nom')" class="message-erreur">{{ erreurs.nom }}</span>
    </label>

    <!-- PRENOM -->
    <label>
      Prénom
      <input
        v-model="client.prenom"
        @blur="touche.prenom = true"
        :class="{ 'champ-invalide': estInvalide('prenom'), 'champ-valide': estValide('prenom') }"
        required
      />
      <span v-if="estInvalide('prenom')" class="message-erreur">{{ erreurs.prenom }}</span>
    </label>

    <!-- ADRESSE (pas de règle particulière demandée) -->
    <label>
      Adresse
      <input v-model="client.adresse" required />
    </label>

    <!-- TELEPHONE -->
    <label>
      Téléphone
      <input
        v-model="client.telephone"
        @blur="touche.telephone = true"
        :class="{ 'champ-invalide': estInvalide('telephone'), 'champ-valide': estValide('telephone') }"
        required
      />
      <span v-if="estInvalide('telephone')" class="message-erreur">{{ erreurs.telephone }}</span>
    </label>
  </fieldset>
</template>