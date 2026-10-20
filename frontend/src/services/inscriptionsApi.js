import { get, post } from './http'

export function parametresInscription() {
  return get('/api/inscriptions/parametres.php')
}

export function creerInscription(donnees) {
  return post('/api/inscriptions/creer.php', donnees)
}
export function installationsEnAttente() {
  return get('/api/inscriptions/en_attente.php')
}

export function confirmerInstallation(numclient) {
  return post('/api/inscriptions/confirmer.php', { numclient })
}