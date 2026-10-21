import { get, post } from './http'

export function rechercherClients(texte) {
  return get('/api/clients/rechercher.php?q=' + encodeURIComponent(texte))
}

export function ficheClient(numclient) {
  return get('/api/clients/fiche.php?numclient=' + numclient)
}

export function modifierClient(donnees) {
  return post('/api/clients/modifier.php', donnees)
}
export function transfererEquipement(donnees) {
  return post('/api/clients/transferer.php', donnees)
}