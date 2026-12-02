// Normaliza una URL a su pathname para comparar con la página actual.
export function pathOf(url) {
  try {
    return new URL(url, window.location.origin).pathname.replace(/\/+$/, "") || "/"
  } catch {
    return url
  }
}

export function isCurrent(url) {
  return pathOf(url) === pathOf(window.location.href)
}
