<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import { LogIn, Eye, EyeOff } from 'lucide-vue-next'
import logo from '../../assets/Canal-logo.png'

const auth = useAuthStore()
const router = useRouter()

const login = ref('')
const motDePasse = ref('')
const erreur = ref('')
const chargement = ref(false)
const motDePasseVisible = ref(false)

async function seConnecter() {
  erreur.value = ''
  chargement.value = true
  try {
    await auth.connecter(login.value, motDePasse.value)
    router.push('/accueil')
  } catch (e) {
    erreur.value = e.message
  } finally {
    chargement.value = false
  }
}
</script>

<template>
  <div class="page-connexion">
    <div class="carte-connexion">
      <img class="logo-connexion" :src="logo" alt="Canal+" />
      <h1>Connexion</h1>
      <p class="sous-titre">Pour accéder à votre espace de gestion</p>

      <form class="formulaire-connexion" @submit.prevent="seConnecter">
        <label>
          Login
          <input
            v-model="login"
            type="text"
            autocomplete="username"
            required
          />
        </label>

        <label>
          Mot de passe
          <div class="champ-mot-de-passe">
            <input
              v-model="motDePasse"
              :type="motDePasseVisible ? 'text' : 'password'"
              autocomplete="current-password"
              required
            />
            <button
              type="button"
              class="oeil"
              :aria-label="motDePasseVisible ? 'Cacher le mot de passe' : 'Voir le mot de passe'"
              :title="motDePasseVisible ? 'Cacher' : 'Voir'"
              @click="motDePasseVisible = !motDePasseVisible"
            >
              <EyeOff v-if="motDePasseVisible" :size="18" />
              <Eye v-else :size="18" />
            </button>
          </div>
        </label>

        <div v-if="erreur" class="alerte alerte-erreur">{{ erreur }}</div>

        <button type="submit" :disabled="chargement">
          <LogIn :size="18" />
          <span>{{ chargement ? 'Connexion…' : 'Se connecter' }}</span>
        </button>
      </form>
    </div>
  </div>
</template>
<style scoped>
.logo-connexion {
  width: 170px;
  height: 70px;
  margin-top: 0rem;
}
</style>