export function formaterDate(date) {
  if (!date) return '—'
  const [annee, mois, jour] = date.split('-')
  return `${jour}/${mois}/${annee}`
}

function aujourdhui() {
  const d = new Date()
  return new Date(d.getFullYear(), d.getMonth(), d.getDate())
}

export function joursRestants(dateFin) {
  if (!dateFin) return null
  const [annee, mois, jour] = dateFin.split('-').map(Number)
  const fin = new Date(annee, mois - 1, jour)
  return Math.round((fin - aujourdhui()) / 86400000)
}

export function etatAbonnement(dateFin) {
  if (!dateFin) return 'en attente'
  return joursRestants(dateFin) >= 0 ? 'en cours' : 'expiré'
}