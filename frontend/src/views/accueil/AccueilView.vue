<script setup>
import { ref, onMounted } from 'vue'
import { tableauDeBord } from '../../services/accueilApi'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'

const donnees = ref(null)
const erreur = ref('')

onMounted(async () => {
  try {
    donnees.value = await tableauDeBord()
  } catch (e) {
    erreur.value = e.message
  }
})
</script>

<template>
  <section>
    <h1>Accueil</h1>
    <MessageAlerte :message="erreur" type="erreur" />

    <div v-if="donnees" class="cartes">
      <RouterLink to="/clients" class="carte">
        <strong>{{ donnees.abonnes }}</strong>
        <span>abonné(s) au total</span>
      </RouterLink>
      <RouterLink to="/signalements" class="carte">
        <strong>{{ donnees.a_prevenir }}</strong>
        <span>client(s) à prévenir</span>
      </RouterLink>
      <RouterLink to="/signalements" class="carte">
        <strong>{{ donnees.a_rappeler }}</strong>
        <span>client(s) à rappeler</span>
      </RouterLink>
      <RouterLink to="/inscriptions/en-attente" class="carte">
        <strong>{{ donnees.installations_en_attente }}</strong>
        <span>installation(s) en attente</span>
      </RouterLink>
    </div>
  </section>
</template>