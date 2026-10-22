<script setup>
import { ref } from 'vue'
import { Search } from 'lucide-vue-next'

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
    <button type="submit">
      <Search :size="16" />
      Rechercher
    </button>
  </form>
</template>