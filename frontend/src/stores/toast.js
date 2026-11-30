import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useToastStore = defineStore('toast', () => {
  const toasts = ref([])
  let idCompteur = 0

  function ajouter(message, type = 'succes', duree = 3000) {
    const id = idCompteur++
    toasts.value.push({ id, message, type })
    
    setTimeout(() => {
      toasts.value = toasts.value.filter(t => t.id !== id)
    }, duree)
  }

  return {
    toasts,
    succes: (msg) => ajouter(msg, 'succes'),
    erreur: (msg) => ajouter(msg, 'erreur', 5000) // Les erreurs restent un peu plus longtemps
  }
})