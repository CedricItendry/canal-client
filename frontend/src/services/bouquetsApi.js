import { get } from './http'

export function listerBouquets() {
  return get('/api/bouquets/liste.php')
}