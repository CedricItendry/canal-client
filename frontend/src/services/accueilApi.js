import { get } from './http'

export function tableauDeBord() {
  return get('/api/accueil/tableau_bord.php')
}