<script setup>
import { ref, onMounted } from 'vue'
import { tableauDeBord } from '../../services/accueilApi'
import { installationsEnAttente } from '../../services/inscriptionsApi'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'
import { 
  Users, AlertTriangle, Bell, Clock, 
  UserPlus, Search, CheckCircle, ArrowRight 
} from 'lucide-vue-next'
import { Settings } from 'lucide-vue-next'

const donnees = ref(null)
const attentes = ref([])
const erreur = ref('')

onMounted(async () => {
  try {
    // On charge les données du haut et les installations en attente en même temps
    const [stats, listeAttente] = await Promise.all([
      tableauDeBord(),
      installationsEnAttente()
    ])
    donnees.value = stats
    attentes.value = listeAttente
  } catch (e) {
    erreur.value = e.message
  }
})
</script>

<template>
  <section class="dashboard">
    <div class="entete-accueil">
      <h1>Tableau de bord</h1>
      <p class="sous-titre">Bienvenue sur votre espace de gestion Canal+</p>
    </div>

    <MessageAlerte v-if="erreur" :message="erreur" type="erreur" />

    <div v-if="donnees" class="grille-dashboard">
      <!-- CARTE 1 : Total Abonnés -->
      <RouterLink to="/clients" class="carte-stat carte-bleue">
        <div class="icone-stat"><Users :size="28" /></div>
        <div class="contenu-stat">
          <strong>{{ donnees.abonnes }}</strong>
          <span>Abonné(s) au total</span>
        </div>
      </RouterLink>

      <!-- CARTE 2 : À prévenir -->
      <RouterLink to="/signalements" class="carte-stat carte-orange">
        <div class="icone-stat"><AlertTriangle :size="28" /></div>
        <div class="contenu-stat">
          <strong>{{ donnees.a_prevenir }}</strong>
          <span>Client(s) à prévenir</span>
        </div>
      </RouterLink>

      <!-- CARTE 3 : À rappeler -->
      <RouterLink to="/signalements" class="carte-stat carte-rouge">
        <div class="icone-stat"><Bell :size="28" /></div>
        <div class="contenu-stat">
          <strong>{{ donnees.a_rappeler }}</strong>
          <span>Client(s) à rappeler</span>
        </div>
      </RouterLink>

      <!-- CARTE 4 : Installations en attente -->
      <RouterLink to="/inscriptions/en-attente" class="carte-stat carte-indigo">
        <div class="icone-stat"><Clock :size="28" /></div>
        <div class="contenu-stat">
          <strong>{{ donnees.installations_en_attente }}</strong>
          <span>Installation(s) en attente</span>
        </div>
      </RouterLink>
    </div>

    <!-- ============================================== -->
    <!-- NOUVEAUX PANNEAUX DU BAS                       -->
    <!-- ============================================== -->
    <div class="grille-panneaux">
      
      <!-- PANNEAU GAUCHE : ACTIONS RAPIDES -->
      <div class="panneau">
        <h2>Actions rapides</h2>
        <div class="actions-grid">
          <RouterLink to="/inscriptions/nouvelle" class="action-bouton">
            <UserPlus :size="20" /> Nouvelle inscription
          </RouterLink>
          <RouterLink to="/clients" class="action-bouton">
            <Search :size="20" /> Rechercher un client
          </RouterLink>
          <RouterLink to="/clients/transfert" class="action-bouton">
            <CheckCircle :size="20" /> Transfert d'équipement
          </RouterLink>
          <RouterLink to="/parametres" class="action-bouton">
            <Settings :size="20" /> Paramètres de l'application
          </RouterLink>
        </div>
      </div>

      <!-- PANNEAU DROIT : INSTALLATIONS EN ATTENTE -->
      <div class="panneau">
        <div class="panneau-entete">
          <h2>À installer prochainement</h2>
          <RouterLink to="/inscriptions/en-attente" class="lien-voir-tout">
            Voir tout <ArrowRight :size="16" />
          </RouterLink>
        </div>
        
        <div v-if="attentes.length === 0" class="panneau-vide">
          <CheckCircle :size="24" style="color: #16a34a; margin-bottom: 0.5rem;" />
          <p>Aucune installation en attente.</p>
        </div>
        
        <ul v-else class="liste-attente">
          <!-- On n'affiche que les 4 premiers pour ne pas surcharger -->
          <li v-for="client in attentes.slice(0, 4)" :key="client.numclient">
            <div class="info-client">
              <strong>{{ client.nom }} {{ client.prenom }}</strong>
              <span>{{ client.telephone }}</span>
            </div>
            <RouterLink :to="`/clients/${client.numclient}`" class="bouton-voir">
              Fiche
            </RouterLink>
          </li>
        </ul>
      </div>

    </div>
  </section>
</template>

<style scoped>
.dashboard {
  max-width: 1200px;
  margin: 0 auto;
}

.entete-accueil {
  margin-bottom: 2rem;
}

.entete-accueil h1 {
  margin: 0 0 0.25rem 0;
  color: var(--text-main); /* Au lieu de #111827 */
}

.sous-titre {
  margin: 0;
  color: var(--text-muted); /* Au lieu de #6b7280 */
  font-size: 0.95rem;
}

/* --- GRILLE DES CARTES --- */
.grille-dashboard {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.carte-stat {
  display: flex;
  align-items: center;
  gap: 1.25rem;
  padding: 1.5rem;
  background: var(--bg-card); /* Au lieu de #fff */
  border-radius: 12px;
  text-decoration: none;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  border: 1px solid var(--border-color); /* Au lieu de #e5e7eb */
  border-left-width: 6px;
  border-left-style: solid;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.carte-stat:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}

.icone-stat {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 60px;
  height: 60px;
  border-radius: 50%;
  flex-shrink: 0;
}

.contenu-stat { display: flex; flex-direction: column; }
.contenu-stat strong { font-size: 2rem; line-height: 1.1; font-weight: 800; color: var(--text-main); }
.contenu-stat span { font-size: 0.85rem; font-weight: 500; color: var(--text-muted); }

/* Couleurs des cartes (on garde les bordures vives) */
.carte-bleue { border-left-color: #3b82f6; }
.carte-bleue .icone-stat { background: rgba(59, 130, 246, 0.15); color: #3b82f6; }

.carte-orange { border-left-color: #f97316; }
.carte-orange .icone-stat { background: rgba(249, 115, 22, 0.15); color: #f97316; }

.carte-rouge { border-left-color: #ef4444; }
.carte-rouge .icone-stat { background: rgba(239, 68, 68, 0.15); color: #ef4444; }

.carte-indigo { border-left-color: #6366f1; }
.carte-indigo .icone-stat { background: rgba(99, 102, 241, 0.15); color: #6366f1; }

/* --- PANNEAUX DU BAS --- */
.grille-panneaux {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
}

.panneau {
  background: var(--bg-card); /* Au lieu de #fff */
  border-radius: 12px;
  padding: 1.5rem;
  border: 1px solid var(--border-color); /* Au lieu de #e5e7eb */
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}

.panneau h2 {
  margin: 0 0 1.25rem 0;
  font-size: 1.1rem;
  color: var(--text-main); /* Au lieu de #1f2937 */
  border-bottom: 2px solid var(--border-color); /* Au lieu de #f3f4f6 */
  padding-bottom: 0.75rem;
}

.panneau-entete {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
  border-bottom: 2px solid var(--border-color);
  padding-bottom: 0.75rem;
}

.panneau-entete h2 { margin: 0; border: none; padding: 0; }

.lien-voir-tout {
  display: flex;
  align-items: center;
  gap: 0.25rem;
  font-size: 0.85rem;
  color: #3b82f6;
  text-decoration: none;
  font-weight: 600;
}
.lien-voir-tout:hover { text-decoration: underline; }

/* Actions Rapides */
.actions-grid { display: flex; flex-direction: column; gap: 0.75rem; }

.action-bouton {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.85rem 1rem;
  background: var(--bg-page); /* Au lieu de #f8fafc */
  border: 1px solid var(--border-color); /* Au lieu de #e2e8f0 */
  border-radius: 8px;
  color: var(--text-main); /* Au lieu de #334155 */
  font-weight: 600;
  font-size: 0.9rem;
  text-decoration: none;
  transition: background 0.2s, border-color 0.2s;
}

.action-bouton:hover {
  border-color: #3b82f6;
}

.action-bouton svg { color: var(--text-muted); }

/* Liste d'attente */
.liste-attente { list-style: none; padding: 0; margin: 0; }
.liste-attente li {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.75rem 0;
  border-bottom: 1px solid var(--border-color);
}
.liste-attente li:last-child { border-bottom: none; }

.info-client { display: flex; flex-direction: column; }
.info-client strong { color: var(--text-main); font-size: 0.95rem; }
.info-client span { color: var(--text-muted); font-size: 0.8rem; }

.bouton-voir {
  padding: 0.3rem 0.6rem;
  background: rgba(37, 99, 235, 0.1);
  color: #3b82f6;
  border-radius: 6px;
  text-decoration: none;
  font-size: 0.8rem;
  font-weight: 600;
}

.panneau-vide {
  display: flex; flex-direction: column; align-items: center;
  justify-content: center; text-align: center; padding: 2rem 0; color: var(--text-muted);
}

@media (max-width: 768px) {
  .grille-panneaux { grid-template-columns: 1fr; }
}
@media (max-width: 600px) {
  .grille-dashboard { grid-template-columns: 1fr; }
  .carte-stat { padding: 1.25rem; }
  .icone-stat { width: 50px; height: 50px; }
  .contenu-stat strong { font-size: 1.75rem; }
}
</style>