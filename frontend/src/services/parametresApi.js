import { get, post } from './http'

export function lireParametres() {
  return get('/api/parametres/lire.php')
}

export function modifierParametres(donnees) {
  return post('/api/parametres/modifier.php', donnees)
}