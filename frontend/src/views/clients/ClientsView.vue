<script setup>
import { ref, onMounted } from 'vue'
import { rechercherClients } from '../../services/clientsApi'
import BarreRecherche from '../../components/commun/BarreRecherche.vue'
import TableauDonnees from '../../components/commun/TableauDonnees.vue'
import MessageAlerte from '../../components/commun/MessageAlerte.vue'
import { List, ArrowRightLeft } from 'lucide-vue-next'
import { Eye } from 'lucide-vue-next'

const colonnes = [
  { cle: 'numclient', titre: 'N° client' },
  { cle: 'nom', titre: 'Nom' },
  { cle: 'prenom', titre: 'Prénom' },
  { cle: 'telephone', titre: 'Téléphone' },
  { cle: 'action', titre: '' },
]

const clients = ref([])
const erreur = ref('')

async function chercher(texte) {
  erreur.value = ''
  try {
    clients.value = await rechercherClients(texte)
  } catch (e) {
    erreur.value = e.message
  }
}

onMounted(() => chercher(''))
</script>

<template>
  <section>
    <nav class="sous-menu">
      <RouterLink to="/clients"><List :size="16" /> Liste des clients</RouterLink>
      <RouterLink to="/clients/transfert"><ArrowRightLeft :size="16" /> Transfert d'équipement</RouterLink>    </nav>
    <h1>Clients</h1>
    <BarreRecherche placeholder="Numéro client, nom ou numéro de carte" @rechercher="chercher" />
    <MessageAlerte :message="erreur" type="erreur" />
    <TableauDonnees :colonnes="colonnes" :lignes="clients" cle-ligne="numclient">
      <template #cellule-action="{ ligne }">
<RouterLink :to="`/clients/${ligne.numclient}`" class="bouton-action">
  <Eye :size="16" />
  <span>Fiche</span>
</RouterLink>      </template>
    </TableauDonnees>
  </section>
</template>
<style scoped>

.bouton-action {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.4rem 0.8rem;
  background: #2563eb;
  color: #ffffff;
  border-radius: 6px;
  text-decoration: none;
  font-size: 0.85rem;
  font-weight: 500;
  transition: background 0.15s, transform 0.15s;
}

.bouton-action:hover {
  background: #1d4ed8;
  transform: scale(1.05);
}

</style>
