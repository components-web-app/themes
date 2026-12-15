const H2 = /<h2\b([^>]*)>([\s\S]*?)<\/h2>/g
const ID = /\sid\s*=\s*(?:"([^"]*)"|'([^']*)'|([^\s"'>]+))/i
// The ids CWA keeps in rich text: a letter, then letters, digits, - or _, up to 64 in all.
const VALID_ID = /^[A-Za-z][A-Za-z0-9_-]{0,63}$/
const ENTITIES: Record<string, string> = { '&amp;': '&', '&lt;': '<', '&gt;': '>', '&quot;': '"', '&#39;': '\'', '&nbsp;': ' ' }

function ownId(attributes: string) {
  const [, double, single, bare] = attributes.match(ID) ?? []
  const id = double ?? single ?? bare
  return id && VALID_ID.test(id) ? id : undefined
}

function slugOf(text: string) {
  const slug = text.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '')
  return (/^[a-z]/.test(slug) ? slug : `section${slug && `-${slug}`}`).slice(0, 56).replace(/-$/, '')
}

/** Each h2's text and id: its own if it has one, otherwise one made from its text. */
export function listHeadings(html = '') {
  const headings = [...html.matchAll(H2)].map(([, attributes = '', inner = '']) => ({
    text: inner.replace(/<[^>]+>/g, '').replace(/&[a-z#\d]+;/g, entity => ENTITIES[entity] ?? entity).trim(),
    id: ownId(attributes),
  }))
  const taken = new Set(headings.map(({ id }) => id))
  return headings.map(({ text, id }) => {
    if (id) return { text, id }
    const slug = slugOf(text)
    let made = slug
    for (let n = 2; taken.has(made); n++) made = `${slug}-${n}`
    taken.add(made)
    return { text, id: made }
  })
}

export function addHeadingIds(html = '') {
  const headings = listHeadings(html)
  return html.replace(H2, (match, attributes: string) => {
    const id = headings.shift()?.id
    return ownId(attributes) ? match : match.replace(/^<h2[^>]*>/, `<h2${attributes.replace(ID, '')} id="${id}">`)
  })
}
