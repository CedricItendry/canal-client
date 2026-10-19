<script setup>
import { ref } from 'vue'

defineProps({
  placeholder: { type: String, default: 'Rechercher...' },
})

const emit = defineEmits(['rechercher'])

const texte = ref('')

function lancer() {
  emit('rechercher', texte.value.trim())
}
</script>

<template>
  <form class="recherche" @submit.prevent="lancer">
    <input v-model="texte" type="search" :placeholder="placeholder" />
    <button type="submit">Rechercher</button>
  </form>
</template>