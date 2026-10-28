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

// Ajout de la date_debut
export function confirmerInstallation(numclient, dateDebut) {
  return post('/api/inscriptions/confirmer.php', { numclient, date_debut: dateDebut })
}