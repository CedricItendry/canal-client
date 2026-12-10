import { get, post } from './http'

export function rechercherClients(q) {
  return get('/api/clients/rechercher.php?q=' + encodeURIComponent(q))
}

export function ficheClient(numclient) {
  return get('/api/clients/fiche.php?numclient=' + numclient)
}

export function modifierClient(numclient, donnees) {
  // On s'assure d'envoyer un objet plat au serveur
  return post('/api/clients/modifier.php', { numclient, ...donnees })
}

export function transfererEquipement(donnees) {
  return post('/api/clients/transferer.php', donnees)
}
export function ajouterEquipement(donnees) {
  return post('/api/clients/ajouter_equipement.php', donnees)
}