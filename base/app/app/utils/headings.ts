const H2 = /<h2\b[^>]*>([\s\S]*?)<\/h2>/g
const ENTITIES: Record<string, string> = { '&amp;': '&', '&lt;': '<', '&gt;': '>', '&quot;': '"', '&#39;': '\'', '&nbsp;': ' ' }

export function listHeadings(html = '') {
  const used: Record<string, number> = {}
  return [...html.matchAll(H2)].map(([, inner = '']) => {
    const text = inner.replace(/<[^>]+>/g, '').replace(/&[a-z#\d]+;/g, entity => ENTITIES[entity] ?? entity).trim()
    const slug = text.toLowerCase().replace(/[^\p{L}\p{N}]+/gu, '-').replace(/^-|-$/g, '') || 'section'
    used[slug] = (used[slug] ?? 0) + 1
    return { text, id: used[slug] > 1 ? `${slug}-${used[slug]}` : slug }
  })
}

export function addHeadingIds(html = '') {
  const headings = listHeadings(html)
  return html.replace(H2, match => match.replace('<h2', `<h2 id="${headings.shift()?.id}"`))
}
