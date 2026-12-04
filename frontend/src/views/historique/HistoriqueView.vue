<script setup>
import { ref } from 'vue'
import { useToastStore } from '../../stores/toast'
import { formaterMontant } from '../../utils/formats'
import { formaterDate } from '../../utils/dates'
import { FileText, Download, Search } from 'lucide-vue-next'
import html2pdf from 'html2pdf.js'
import { post } from '../../services/http'

const toast = useToastStore()
const dateDebut = ref('')
const dateFin = ref('')
const chargement = ref(false)
const rapport = ref(null)

async function genererRapport() {
  if (!dateDebut.value || !dateFin.value) {
    toast.erreur('Veuillez choisir une date de début et de fin.')
    return
  }

  chargement.value = true
  rapport.value = null
  try {
    rapport.value = await post('/api/historique/rapport.php', {
      date_debut: dateDebut.value,
      date_fin: dateFin.value
    })
  } catch (e) {
    toast.erreur(e.message)
  } finally {
    chargement.value = false
  }
}

function telechargerPDF() {
  const element = document.getElementById('rapport-pdf')
  
  const options = {
    margin:       10,
    filename:     `Rapport_Canal_${dateDebut.value}_au_${dateFin.value}.pdf`,
    image:        { type: 'jpeg', quality: 0.98 },
    html2canvas:  { scale: 2, useCORS: true },
    jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' },
    pagebreak:    { mode: ['css', 'legacy'] },
    // LA LIGNE MAGIQUE : On demande d'ignorer tout ce qui a la classe "actions-pdf" ou "bouton-pdf"
    ignoreElements: (element) => {
      return element.classList.contains('actions-pdf') || element.classList.contains('bouton-pdf')
    }
  }

  toast.succes('Génération du PDF en cours...')
  html2pdf().set(options).from(element).save()
}
</script>

<template>
  <div class="page-historique">
    <h1><FileText :size="24" style="vertical-align: middle; margin-right: 8px;" /> Journal d'Activité</h1>
    
    <!-- FORMULAIRE DE RECHERCHE (En haut à gauche) -->
    <div class="carte-filtres">
      <div class="champs-dates">
        <label>
          Du :
          <input v-model="dateDebut" type="date" />
        </label>
        <label>
          Au :
          <input v-model="dateFin" type="date" />
        </label>
        <button @click="genererRapport" :disabled="chargement" class="bouton-generer">
          <Search :size="18" /> {{ chargement ? 'Chargement...' : 'Générer le rapport' }}
        </button>
      </div>
    </div>

    <!-- AFFICHAGE DES RESULTATS -->
    <div v-if="rapport" class="rapport-container">
      
      <div id="rapport-pdf" class="document-pdf">
        <!-- EN-TETE DU PDF -->
        <div class="pdf-entete">
          <h1 class="logo-texte">CANAL+</h1>
          <h2>RAPPORT D'ACTIVITÉ</h2>
          <p>Du {{ formaterDate(rapport.date_debut) }} au {{ formaterDate(rapport.date_fin) }}</p>
        </div>

        <!-- 1. RÉSUMÉ GLOBAL (En premier) -->
        <div class="pdf-section resume-section">
          <h2>Résumé Global</h2>
          
          <ul class="liste-resume">
            <!-- Inscriptions -->
            <li>
              <span>- Nouvelles inscriptions :</span>
              <strong>
                {{ rapport.total_inscriptions }} 
                = {{ formaterMontant(rapport.montant_inscriptions) }}
              </strong>
            </li>

            <!-- Réabonnements par bouquet -->
            <li v-for="item in rapport.reabonnements" :key="item.libelle">
              <span>- Réabonnements {{ item.libelle }} :</span>
              <strong>
                {{ item.nb }} 
                = {{ formaterMontant(item.total_argent) }}
              </strong>
            </li>
            
            <!-- Si aucun réabonnement -->
            <li v-if="rapport.reabonnements.length === 0">
              <span>- Réabonnements :</span>
              <strong>0 = 0 Ar</strong>
            </li>
          </ul>

          <div class="total-box">
            <span>TOTAL GÉNÉRAL ENCAISSÉ</span>
            <strong>{{ formaterMontant(rapport.total_general) }}</strong>
          </div>
        </div>

        <!-- SAUT DE PAGE -->
        <div class="saut-de-page"></div>

        <!-- 2. DÉTAIL DES ACTIVITÉS (Page 2) -->
        <div class="pdf-section">
          <h2>Détail des activités</h2>
          <table class="pdf-tableau">
            <thead>
              <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Client</th>
                <th>Détail</th>
                <th style="text-align: right;">Montant</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(act, index) in rapport.activites" :key="index">
                <td>{{ formaterDate(act.date_action) }}</td>
                <td>
                  <span class="badge-type" :class="act.type_action === 'Inscription' ? 'badge-inscr' : 'badge-reab'">
                    {{ act.type_action }}
                  </span>
                </td>
                <td><strong>{{ act.nom }} {{ act.prenom }}</strong><br><small>{{ act.telephone }}</small></td>
                <td>{{ act.description }}</td>
                <td style="text-align: right;">{{ formaterMontant(act.montant) }}</td>
              </tr>
              <tr v-if="rapport.activites.length === 0">
                <td colspan="5" style="text-align: center;">Aucune activité sur cette période.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- PIED DE PAGE PDF -->
        <div class="pdf-pied">
          <!-- On découpe la date ISO pour ne garder que le JJ/MM/AAAA -->
          <p>Généré par l'application Canal+ le {{ formaterDate(new Date().toISOString().split('T')[0]) }}.</p>
        </div>
      </div>
      <!-- BOUTON DE TELECHARGEMENT -->
    <div class="actions-pdf">
      <button @click="telechargerPDF" class="bouton-pdf">
        <Download :size="18" /> Télécharger le rapport en PDF
        </button>
    </div>
    </div>
  </div>
</template>

<style scoped>
/* Pour le PDF et l'impression */
.pdf-tableau tr {
  page-break-inside: avoid; /* Empêche de couper une ligne en deux */
}

.pdf-entete {
  page-break-after: avoid; /* L'en-tête ne doit pas être seul en bas d'une page */
}

.pdf-section {
  page-break-inside: auto;
}
.page-historique { max-width: 1000px; margin: 0 auto; }

/* Formulaire */
.carte-filtres {
  background: var(--bg-card); padding: 1.5rem; border-radius: 8px;
  border: 1px solid var(--border-color); display: flex;
  align-items: center; margin-bottom: 2rem;
}
.champs-dates { display: flex; gap: 1.5rem; align-items: flex-end; flex-wrap: wrap; }
.champs-dates label { display: flex; flex-direction: column; gap: 0.5rem; font-weight: 600; color: var(--text-main); }
.champs-dates input { padding: 0.6rem; border: 1px solid var(--border-color); border-radius: 6px; background: var(--input-bg); color: var(--text-main); }
.bouton-generer { padding: 0.65rem 1.5rem; background: #2563eb; }

/* Document PDF */
.rapport-container { animation: fadeIn 0.4s ease; }
.document-pdf {
  background: #ffffff; color: #000000;
  padding: 2rem; border: 1px solid #d1d5db;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-radius: 8px;
}

.pdf-entete { text-align: center; border-bottom: 2px solid #000; padding-bottom: 1rem; margin-bottom: 1.5rem; }
.pdf-logo { height: 40px; margin-bottom: 0.5rem; filter: invert(1); }
.pdf-entete h2 { margin: 0; font-size: 1.4rem; }
.pdf-entete p { margin: 0.25rem 0 0 0; color: #4b5563; }

.pdf-section { margin-bottom: 2rem; }
.pdf-section h3 { font-size: 1.1rem; border-bottom: 1px solid #e5e7eb; padding-bottom: 0.5rem; margin-bottom: 1rem; }

.pdf-tableau { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
.pdf-tableau th, .pdf-tableau td { border: 1px solid #d1d5db; padding: 0.5rem; text-align: left; }
.pdf-tableau th { background: #f3f4f6; }
.pdf-tableau small { color: #6b7280; }
/* Le texte du logo */
.logo-texte {
  font-size: 2.5rem;       /* Grand */
  font-weight: 900;        /* Très gras */
  color: #000000;          /* Noir pur pour le PDF */
  letter-spacing: 1px;     /* Un peu d'espace entre les lettres */
  margin: 0 0 0.5rem 0;
  font-family: Arial, Helvetica, sans-serif; /* Police sobre */
  text-transform: uppercase;
}

/* (Garde le reste de .pdf-entete) */
.pdf-entete { text-align: center; border-bottom: 2px solid #000; padding-bottom: 1.5rem; margin-bottom: 2rem; }
.pdf-entete h2 { margin: 0; font-size: 1.4rem; }
.pdf-entete p { margin: 0.25rem 0 0 0; color: #4b5563; }

/* Badges dans le tableau */
.badge-type { padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.75rem; font-weight: bold; }
.badge-inscr { background: #dbeafe; color: #1e40af; }
.badge-reab { background: #dcfce7; color: #166534; }

/* Résumé */
.resume-grille { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem; }
.resume-item { display: flex; justify-content: space-between; border-bottom: 1px dashed #d1d5db; padding-bottom: 0.25rem; }
.total-box {
  display: flex; justify-content: space-between; align-items: center;
  background: #f3f4f6; padding: 1rem; border-radius: 6px; margin-top: 1rem;
  font-size: 1.2rem;
}

.pdf-pied { margin-top: 3rem; text-align: center; font-size: 0.75rem; color: #9ca3af; border-top: 1px dashed #d1d5db; padding-top: 1rem; }

.actions-pdf { margin-top: 1.5rem; text-align: right; }
.bouton-pdf { background: #16a34a; padding: 0.8rem 1.5rem; font-size: 1rem; }
/* Style de la liste du résumé */
.liste-resume {
  list-style: none;
  padding: 0;
  margin: 0 0 1.5rem 0;
  font-size: 1.1rem;
}
.liste-resume li {
  display: flex;
  justify-content: space-between;
  padding: 0.5rem 0;
  border-bottom: 1px dashed #d1d5db;
}
.liste-resume li strong {
  font-family: monospace; /* Pour que les chiffres soient bien alignés */
  font-size: 1.15rem;
}

/* Le saut de page */
.saut-de-page {
  page-break-after: always;
  break-after: page;
  height: 1px; /* Nécessaire pour que certains navigateurs prennent en compte le saut */
}

@media (max-width: 768px) {
  .champs-dates { flex-direction: column; align-items: stretch; width: 100%; }
  .carte-filtres { flex-direction: column; }
  .resume-grille { grid-template-columns: 1fr; }
}
</style>