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
  color: #111827;
}

.sous-titre {
  margin: 0;
  color: #6b7280;
  font-size: 0.95rem;
}

/* =========================================
   GRILLE DES 4 CARTES DU HAUT
   ========================================= */
.grille-dashboard {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem; /* Espace avant les panneaux du bas */
}

.carte-stat {
  display: flex;
  align-items: center;
  gap: 1.25rem;
  padding: 1.5rem;
  background: #fff;
  border-radius: 12px;
  text-decoration: none;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  border: 1px solid #e5e7eb; 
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
.contenu-stat strong { font-size: 2rem; line-height: 1.1; font-weight: 800; color: #111827; }
.contenu-stat span { font-size: 0.85rem; font-weight: 500; color: #6b7280; }

/* Couleurs des cartes */
.carte-bleue { border-left-color: #3b82f6; }
.carte-bleue .icone-stat { background: #eff6ff; color: #3b82f6; }

.carte-orange { border-left-color: #f97316; }
.carte-orange .icone-stat { background: #fff7ed; color: #f97316; }

.carte-rouge { border-left-color: #ef4444; }
.carte-rouge .icone-stat { background: #fef2f2; color: #ef4444; }

.carte-indigo { border-left-color: #6366f1; }
.carte-indigo .icone-stat { background: #eef2ff; color: #6366f1; }


/* =========================================
   PANNEAUX DU BAS (50% / 50%)
   ========================================= */
.grille-panneaux {
  display: grid;
  grid-template-columns: 1fr 1fr; /* Deux colonnes égales */
  gap: 1.5rem;
}

.panneau {
  background: #fff;
  border-radius: 12px;
  padding: 1.5rem;
  border: 1px solid #e5e7eb;
  /* Ombre plus prononcée pour détacher le panneau du fond */
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

/* Effet au survol pour montrer que le panneau est interactif */
.panneau:hover {
  transform: translateY(-2px);
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.panneau h2 {
  margin: 0 0 1.25rem 0;
  font-size: 1.1rem;
  color: #1f2937;
  border-bottom: 2px solid #f3f4f6;
  padding-bottom: 0.75rem;
}

.panneau-entete {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
  border-bottom: 2px solid #f3f4f6;
  padding-bottom: 0.75rem;
}

.panneau-entete h2 {
  margin: 0;
  border: none;
  padding: 0;
}

.lien-voir-tout {
  display: flex;
  align-items: center;
  gap: 0.25rem;
  font-size: 0.85rem;
  color: #2563eb;
  text-decoration: none;
  font-weight: 600;
}
.lien-voir-tout:hover { text-decoration: underline; }

/* Contenu : Actions Rapides */
.actions-grid {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.action-bouton {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.85rem 1rem;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  color: #334155;
  font-weight: 600;
  font-size: 0.9rem;
  text-decoration: none;
  transition: background 0.2s, border-color 0.2s;
}

.action-bouton:hover {
  background: #f1f5f9;
  border-color: #cbd5e1;
}

.action-bouton svg { color: #64748b; }

/* Contenu : Liste d'attente */
.liste-attente {
  list-style: none;
  padding: 0;
  margin: 0;
}

.liste-attente li {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.75rem 0;
  border-bottom: 1px solid #f3f4f6;
}
.liste-attente li:last-child { border-bottom: none; }

.info-client {
  display: flex;
  flex-direction: column;
}

.info-client strong {
  color: #1f2937;
  font-size: 0.95rem;
}

.info-client span {
  color: #6b7280;
  font-size: 0.8rem;
}

.bouton-voir {
  padding: 0.3rem 0.6rem;
  background: #eff6ff;
  color: #2563eb;
  border-radius: 6px;
  text-decoration: none;
  font-size: 0.8rem;
  font-weight: 600;
}
.bouton-voir:hover { background: #dbeafe; }

.panneau-vide {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 2rem 0;
  color: #6b7280;
}
.panneau-vide p { margin: 0; font-size: 0.9rem; }

/* =========================================
   RESPONSIVE
   ========================================= */
@media (max-width: 768px) {
  /* Sur mobile, les panneaux passent l'un sous l'autre */
  .grille-panneaux {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 600px) {
  .grille-dashboard {
    grid-template-columns: 1fr;
  }
  .carte-stat { padding: 1.25rem; }
  .icone-stat { width: 50px; height: 50px; }
  .contenu-stat strong { font-size: 1.75rem; }
}
</style>