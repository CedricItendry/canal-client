import { post } from './http'

export function reabonner(donnees) {
  return post('/api/abonnements/reabonner.php', donnees)
}