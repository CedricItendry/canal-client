import { defineStore } from 'pinia'
import { ref, watch } from 'vue'

export const useThemeStore = defineStore('theme', () => {
  // On regarde si l'utilisateur avait déjà choisi le mode sombre avant
  const estSombre = ref(localStorage.getItem('theme-sombre') === 'true')

  // À chaque fois que ça change, on met à jour la balise <html> et le localStorage
  watch(estSombre, (valeur) => {
    if (valeur) {
      document.documentElement.classList.add('dark-mode')
      localStorage.setItem('theme-sombre', 'true')
    } else {
      document.documentElement.classList.remove('dark-mode')
      localStorage.setItem('theme-sombre', 'false')
    }
  }, { immediate: true }) // immediate: true applique le thème dès le chargement

  function basculerTheme() {
    estSombre.value = !estSombre.value
  }

  return { estSombre, basculerTheme }
})