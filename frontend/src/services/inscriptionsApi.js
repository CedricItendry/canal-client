import { get, post } from './http'

export function parametresInscription() {
  return get('/api/inscriptions/parametres.php')
}

export function creerInscription(donnees) {
  return post('/api/inscriptions/creer.php', donnees)
}