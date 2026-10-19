import { defineStore } from 'pinia'
import { ref } from 'vue'
import * as authApi from '../services/authApi'

export const useAuthStore = defineStore('auth', () => {
  const utilisateur = ref(null)
  const sessionVerifiee = ref(false)

  async function verifierSession() {
    try {
      utilisateur.value = await authApi.session()
    } catch {
      utilisateur.value = null
    }
    sessionVerifiee.value = true
  }

  async function connecter(login, motDePasse) {
    utilisateur.value = await authApi.connexion(login, motDePasse)
    sessionVerifiee.value = true
  }

  async function deconnecter() {
    await authApi.deconnexion()
    utilisateur.value = null
  }

  return { utilisateur, sessionVerifiee, verifierSession, connecter, deconnecter }
})