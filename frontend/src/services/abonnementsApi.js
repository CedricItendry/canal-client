import { get, post } from './http'

export function reabonner(donnees) {
  // Les données contiennent déjà date_debut et date_fin envoyées par le composant
  return post('/api/abonnements/reabonner.php', donnees)
}

export function signalements() {
  return get('/api/abonnements/signalements.php')
}

export function modifierAbonnement(donnees) {
  return post('/api/abonnements/modifier.php', donnees)
}
export function reabonnementGuichet(donnees) {
  return post('/api/abonnements/guichet.php', donnees)
}