export async function get(url) {
  const reponse = await fetch(url)

  if (!reponse.ok) {
    const erreur = await reponse.json().catch(() => ({}))
    throw new Error(erreur.erreur || 'Erreur serveur')
  }

  return reponse.json()
}