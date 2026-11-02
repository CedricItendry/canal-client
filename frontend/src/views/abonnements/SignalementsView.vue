<script setup>
import { ref, onMounted } from 'vue'
import { signalements } from '../../services/abonnementsApi'
import { formaterDate } from '../../utils/dates'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'

const donnees = ref(null)
const erreur = ref('')

onMounted(async () => {
  try {
    donnees.value = await signalements()
  } catch (e) {
    erreur.value = e.message
  }
})
</script>

<template>
  <div>
    <h1>Signalements</h1>
    <MessageAlerte v-if="erreur" type="erreur" :message="erreur" />

    <div v-if="donnees" class="grille-signalements">
      
      <!-- LISTE A : À PREVENIR -->
      <div class="panneau">
        <h2 class="titre-a">À prévenir (Bientôt expirés)</h2>
        <div v-if="donnees.a_prevenir.length === 0" class="vide">Aucun client à prévenir.</div>
        <ul v-else class="liste">
          <li v-for="client in donnees.a_prevenir" :key="client.numab">
            <div class="info">
              <strong>{{ client.nom }} {{ client.prenom }}</strong>
              <span>{{ client.telephone }}</span>
            </div>
            <div class="badge badge-orange">
              Expire dans {{ client.jours_restants }} j
            </div>
          </li>
        </ul>
      </div>

      <!-- LISTE B : À RAPPELER (EXPIRÉS) -->
      <div class="panneau">
        <h2 class="titre-b">À rappeler (Abonnements expirés)</h2>
        <div v-if="donnees.a_rappeler.length === 0" class="vide">Aucun client à rappeler.</div>
        <ul v-else class="liste">
          <li v-for="client in donnees.a_rappeler" :key="client.numab">
            <div class="info">
              <strong>{{ client.nom }} {{ client.prenom }}</strong>
              <span>{{ client.telephone }}</span>
            </div>
            <div class="badge badge-rouge">
              Expiré depuis {{ client.jours_retard }} j
            </div>
          </li>
        </ul>
      </div>

    </div>
  </div>
</template>

<style scoped>
.grille-signalements {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
}

@media (max-width: 768px) {
  .grille-signalements { grid-template-columns: 1fr; }
}

.panneau {
  background: var(--bg-card);
  border: 1px solid var(--border-color);
  border-radius: 8px;
  padding: 1.5rem;
}

.titre-a { color: #f97316; border-bottom: 2px solid var(--border-color); padding-bottom: 0.5rem; margin-top: 0;}
.titre-b { color: #ef4444; border-bottom: 2px solid var(--border-color); padding-bottom: 0.5rem; margin-top: 0;}

.liste { list-style: none; padding: 0; margin: 0; }
.liste li {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.75rem 0;
  border-bottom: 1px solid var(--border-color);
}
.liste li:last-child { border-bottom: none; }

.info { display: flex; flex-direction: column; }
.info strong { color: var(--text-main); }
.info span { color: var(--text-muted); font-size: 0.85rem; }

.badge {
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
  font-size: 0.75rem;
  font-weight: bold;
}
.badge-orange { background: rgba(249, 115, 22, 0.15); color: #f97316; }
.badge-rouge { background: rgba(239, 68, 68, 0.15); color: #ef4444; }

.vide { color: var(--text-muted); font-style: italic; }
</style>