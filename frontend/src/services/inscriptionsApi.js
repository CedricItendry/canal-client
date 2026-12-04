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

// Ajout de dateFin dans les paramètres
export function confirmerInstallation(numclient, dateDebut, dateFin) {
  return post('/api/inscriptions/confirmer.php', { 
    numclient, 
    date_debut: dateDebut, 
    date_fin: dateFin 
  })
}