<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'

const auth = useAuthStore()
const router = useRouter()

const login = ref('')
const motDePasse = ref('')
const erreur = ref('')

async function seConnecter() {
  erreur.value = ''
  try {
    await auth.connecter(login.value, motDePasse.value)
      router.push('/accueil')
  } catch (e) {
    erreur.value = e.message
  }
}
</script>

<template>
  <main>
    <h1>Connexion</h1>
    <form @submit.prevent="seConnecter">
      <label>Login <input v-model="login" required /></label>
      <label>Mot de passe <input v-model="motDePasse" type="password" required /></label>
      <button type="submit">Se connecter</button>
    </form>
    <p v-if="erreur">{{ erreur }}</p>
  </main>
</template>