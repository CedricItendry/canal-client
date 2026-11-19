<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import { LogIn, Eye, EyeOff, User, Lock } from 'lucide-vue-next'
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
      <p class="sous-titre">Gestion locale des clients</p>

      <form class="formulaire-connexion" @submit.prevent="seConnecter">
        
        <!-- CHAMP LOGIN avec icône -->
        <label>
          Login
          <div class="input-avec-icone">
            <User class="icone-gauche" :size="18" />
            <input
              v-model="login"
              type="text"
              autocomplete="username"
              placeholder="Votre identifiant"
              required
            />
          </div>
        </label>

        <!-- CHAMP MOT DE PASSE avec cadenas et œil -->
        <label>
          Mot de passe
          <div class="input-avec-icone">
            <Lock class="icone-gauche" :size="18" />
            <input
              v-model="motDePasse"
              :type="motDePasseVisible ? 'text' : 'password'"
              autocomplete="current-password"
              placeholder="Votre mot de passe"
              style="padding-right: 2.5rem;" 
              required
            />
            <button
              type="button"
              class="oeil"
              :aria-label="motDePasseVisible ? 'Cacher le mot de passe' : 'Voir le mot de passe'"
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
/* Tout le design existant de la page */
.page-connexion {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 1.5rem;
  background: linear-gradient(135deg, #131d2b 0%, #1e3a5f 100%);
}

.carte-connexion {
  width: 100%;
  max-width: 24rem;
  padding: 2rem 1.75rem;
  background: var(--bg-card);
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
  text-align: center;
}

.logo-connexion {
  display: block;
  margin: 0 auto 1rem;
  height: 60px;
  width: auto;
}

.carte-connexion h1 {
  margin: 0 0 0.25rem;
  font-size: 1.5rem;
  color: var(--text-main);
}

.carte-connexion .sous-titre {
  margin: 0 0 1.5rem;
  color: var(--text-muted);
  font-size: 0.9rem;
}

.formulaire-connexion {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  text-align: left;
}

.formulaire-connexion label {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
  font-size: 0.9rem;
  color: var(--text-main);
  font-weight: 500;
}

/* --- LE NOUVEAU SYSTÈME D'ICÔNES (Gauche et Droite) --- */
.input-avec-icone {
  position: relative;
  display: flex;
  align-items: center;
  width: 100%;
  border: 1px solid var(--border-color);
  border-radius: 6px;
  background: var(--input-bg);
  transition: all 0.2s;
}

.input-avec-icone:focus-within {
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

.icone-gauche {
  position: absolute;
  left: 0.75rem;
  color: var(--text-muted);
  pointer-events: none; /* L'icône ne gêne pas le clic */
}

.input-avec-icone input {
  flex: 1;
  min-width: 0;
  width: 100%;
  padding: 0.6rem 0.75rem 0.6rem 2.5rem; /* Padding à gauche pour l'icône */
  border: none;
  outline: none;
  background: transparent;
  color: var(--text-main);
  font-size: 0.95rem;
}

.input-avec-icone input:focus {
  border: none;
  box-shadow: none;
}

/* Bouton de l'œil (à droite) */
.formulaire-connexion .oeil {
  width: auto;
  flex-shrink: 0;
  margin-top: 0;
  padding: 0.25rem 0.5rem;
  border-radius: 0 6px 6px 0;
  background: transparent;
  color: var(--text-muted);
  cursor: pointer;
  border: none;
}

.formulaire-connexion .oeil:hover {
  background: var(--border-color);
  color: var(--text-main);
  transform: none;
}

.formulaire-connexion button[type="submit"] {
  margin-top: 0.5rem;
  width: 100%;
  padding: 0.65rem 1rem;
}
</style>