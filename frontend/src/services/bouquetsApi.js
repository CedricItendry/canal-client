import { get, post } from './http'

export function listerBouquets() {
  return get('/api/bouquets/liste.php')
}

export function modifierBouquet(donnees) {
  return post('/api/bouquets/modifier.php', donnees)
}