async function envoyer(url, options = {}) {
  const reponse = await fetch(url, options)

  if (!reponse.ok) {
    const erreur = await reponse.json().catch(() => ({}))
    const e = new Error(erreur.erreur || 'Erreur serveur')
    e.statut = reponse.status
    throw e
  }

  return reponse.json()
}

export function get(url) {
  return envoyer(url)
}

export function post(url, donnees = {}) {
  return envoyer(url, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(donnees),
  })
}