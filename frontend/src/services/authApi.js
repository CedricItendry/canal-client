import { get, post } from './http'

export function connexion(login, motDePasse) {
  return post('/api/auth/connexion.php', { login, mot_de_passe: motDePasse })
}

export function deconnexion() {
  return post('/api/auth/deconnexion.php')
}

export function session() {
  return get('/api/auth/session.php')
}
export function changerMotDePasse(donnees) {
  return post('/api/auth/changer_mot_de_passe.php', donnees)
}