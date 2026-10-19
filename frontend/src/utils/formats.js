const DEVISE = 'Ar'

export function formaterMontant(valeur) {
  const nombre = Number(valeur)
  if (Number.isNaN(nombre)) return ''
  return new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 }).format(nombre) + ' ' + DEVISE
}

export function formaterNumeroCarte(numero) {
  return String(numero).replace(/(\d{4})(?=\d)/g, '$1 ')
}