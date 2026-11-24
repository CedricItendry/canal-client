<script setup>
import { ref, onMounted } from 'vue'
import { signalements } from '../../services/abonnementsApi'
import { formaterDate } from '../../utils/dates'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'
import { User, Phone, ArrowRight } from 'lucide-vue-next'

const donnees = ref(null)
const erreur = ref('')
const chargement = ref(true)

onMounted(async () => {
  try {
    donnees.value = await signalements()
  } catch (e) {
    erreur.value = e.message
  } finally {
    chargement.value = false
  }
})
</script>

<template>
  <div>
    <h1>Signalements</h1>
    <MessageAlerte v-if="erreur" type="erreur" :message="erreur" />

    <div v-if="chargement" class="chargement">Chargement des signalements...</div>

    <div v-else-if="donnees" class="grille-signalements">
      
      <!-- LISTE A : À PREVENIR -->
      <div class="panneau">
        <div class="panneau-entete">
          <h2 class="titre-a">À prévenir (Bientôt expirés)</h2>
          <span class="compteur">{{ donnees.a_prevenir.length }}</span>
        </div>
        
        <div v-if="donnees.a_prevenir.length === 0" class="vide">
          Aucun client à prévenir.
        </div>
        
        <ul v-else class="liste">
          <li v-for="client in donnees.a_prevenir" :key="client.numab">
            <div class="info">
              <strong>{{ client.nom }} {{ client.prenom }}</strong>
              <span class="tel"><Phone :size="12" /> {{ client.telephone }}</span>
            </div>
            
            <!-- LE CORRECTIF EST ICI -->
            <div class="actions-client">
              <span v-if="client.jours_restants === 0" class="badge badge-urgent">
                Dernier jour !
              </span>
              <span v-else class="badge badge-orange">
                Expire dans {{ client.jours_restants }} j
              </span>
              
              <RouterLink :to="`/clients/${client.numclient}`" class="bouton-fiche">
                Fiche <ArrowRight :size="14" />
              </RouterLink>
            </div>
          </li>
        </ul>
      </div>

      <!-- LISTE B : À RAPPELER (EXPIRÉS) -->
      <div class="panneau">
        <div class="panneau-entete">
          <h2 class="titre-b">À rappeler (Abonnements expirés)</h2>
          <span class="compteur">{{ donnees.a_rappeler.length }}</span>
        </div>
        
        <div v-if="donnees.a_rappeler.length === 0" class="vide">
          Aucun client à rappeler.
        </div>
        
        <ul v-else class="liste">
          <li v-for="client in donnees.a_rappeler" :key="client.numab">
            <div class="info">
              <strong>{{ client.nom }} {{ client.prenom }}</strong>
              <span class="tel"><Phone :size="12" /> {{ client.telephone }}</span>
            </div>
            
            <div class="actions-client">
              <span class="badge badge-rouge">
                Expiré depuis {{ client.jours_retard }} j
              </span>
              <RouterLink :to="`/clients/${client.numclient}`" class="bouton-fiche">
                Fiche <ArrowRight :size="14" />
              </RouterLink>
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
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
}

.panneau-entete {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 2px solid var(--border-color);
  padding-bottom: 0.75rem;
  margin-bottom: 1rem;
}

.titre-a { color: #f97316; margin: 0; font-size: 1.1rem; }
.titre-b { color: #ef4444; margin: 0; font-size: 1.1rem; }

.compteur {
  background: var(--border-color);
  color: var(--text-main);
  padding: 0.2rem 0.6rem;
  border-radius: 20px;
  font-weight: bold;
  font-size: 0.9rem;
}

.liste { list-style: none; padding: 0; margin: 0; }

.liste li {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.85rem 0;
  border-bottom: 1px solid var(--border-color);
}
.liste li:last-child { border-bottom: none; }

.info { display: flex; flex-direction: column; gap: 0.2rem; }
.info strong { color: var(--text-main); font-size: 0.95rem; }
.tel { color: var(--text-muted); font-size: 0.8rem; display: flex; align-items: center; gap: 0.3rem; }

.actions-client {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 0.5rem;
}

.badge {
  padding: 0.25rem 0.6rem;
  border-radius: 4px;
  font-size: 0.75rem;
  font-weight: bold;
  white-space: nowrap;
}

/* J'ai ajouté une classe "badge-urgent" pour le dernier jour */
.badge-urgent { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; animation: pulse 2s infinite; }
.badge-orange { background: rgba(249, 115, 22, 0.15); color: #f97316; }
.badge-rouge { background: rgba(239, 68, 68, 0.15); color: #ef4444; }

/* Animation d'urgence pour le dernier jour */
@keyframes pulse {
  0% { opacity: 1; }
  50% { opacity: 0.5; }
  100% { opacity: 1; }
}

.bouton-fiche {
  display: inline-flex;
  align-items: center;
  gap: 0.2rem;
  padding: 0.25rem 0.5rem;
  background: var(--border-color);
  color: var(--text-main);
  border-radius: 4px;
  text-decoration: none;
  font-size: 0.75rem;
  font-weight: 600;
  transition: background 0.2s;
}

.bouton-fiche:hover {
  background: #3b82f6;
  color: white;
}

.vide { color: var(--text-muted); font-style: italic; text-align: center; padding: 2rem 0; }
.chargement { text-align: center; padding: 3rem; color: var(--text-muted); }
</style>