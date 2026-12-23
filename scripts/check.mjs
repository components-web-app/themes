#!/usr/bin/env node
// Checks what `cwa add` reads from this repository, which is the release: main is what projects download.
// Usage: node scripts/check.mjs. Prints each problem and exits 1 if there is one. No dependencies.
import { execFileSync } from 'node:child_process'
import { readFileSync } from 'node:fs'
import { dirname, join } from 'node:path'
import { fileURLToPath } from 'node:url'

const ROOT = join(dirname(fileURLToPath(import.meta.url)), '..')
// The same rules as create-cwa's bin/cwa.js: an item it would refuse is a broken release.
const NAME = /^[a-z][a-z0-9-]*$/
const API_FILES = /^(?:(?:src|templates|config\/serializer|tests)\/|config\/(?:packages|routes)\/(?:(?:dev|prod|test)\/)?[^/]+\.yaml$)/
const VERSION = /^\d+\.\d+\.\d+(?:-[\w.]+)?$/
const COMPOSER_NAME = /^[a-z0-9][a-z0-9_.-]*\/[a-z0-9][a-z0-9_.-]*$/
const CONSTRAINT = /^[\w.*^~<>=!|@, -]+$/

const problems = []
const problem = message => problems.push(message)

// What a clone of main has, plus new files not yet committed when it runs locally.
const files = execFileSync('git', ['ls-files', '--cached', '--others', '--exclude-standard'], { cwd: ROOT, encoding: 'utf8' })
  .split('\n').filter(Boolean)
const under = folder => files.filter(file => file.startsWith(`${folder}/`)).map(file => file.slice(folder.length + 1))

function read(kind, folder, file) {
  const path = `${folder}/${file}`
  let item
  try {
    item = JSON.parse(readFileSync(join(ROOT, path), 'utf8'))
  }
  catch (error) {
    problem(`${path}: ${error.message}`)
    return
  }
  const name = folder.split('/').pop()
  if (item.name !== name) problem(`${path}: its name is ${item.name}, but cwa finds it by its folder, ${name}`)
  for (const key of ['module', 'bundle']) {
    if (key in item && !VERSION.test(item[key])) problem(`${path}: ${key} ${item[key]} isn't a version`)
  }
  // Without it cwa can't stop a project whose bundle is too old for the entity.
  if (under(folder).some(file => file.startsWith('api/src/Entity/')) && !item.bundle) problem(`${path}: it has entities, so it needs a bundle version`)
  for (const [pkg, constraint] of Object.entries(item.packages ?? {})) {
    if (typeof constraint !== 'string' || !constraint) problem(`${path}: npm package ${pkg} has no version`)
  }
  for (const [pkg, constraint] of Object.entries(item.composer ?? {})) {
    if (!COMPOSER_NAME.test(pkg) || typeof constraint !== 'string' || !CONSTRAINT.test(constraint)) problem(`${path}: invalid Composer package ${pkg} ${constraint}`)
  }
  for (const file of under(`${folder}/api`)) {
    if (!API_FILES.test(file)) problem(`${folder}/api/${file}: cwa refuses to add it`)
  }
  // Known by its folder from here on, as cwa finds it.
  return { ...item, name, kind, folder }
}

const components = new Map()
for (const file of files.filter(file => /^components\/[^/]+\/component\.json$/.test(file))) {
  const item = read('component', dirname(file), 'component.json')
  if (item) components.set(item.name, item)
}
const themes = files.filter(file => /^[^/]+\/theme\.json$/.test(file))
  .map(file => read('theme', dirname(file), 'theme.json')).filter(Boolean)

for (const item of [...components.values(), ...themes]) {
  for (const name of [...item.needs ?? [], ...item.components ?? []]) {
    if (!NAME.test(name) || !components.has(name)) problem(`${item.folder}: there's no component called ${name}`)
  }
}

// A component that needs itself, through others, would never finish adding.
function needs(name, path = []) {
  if (path.includes(name)) {
    problem(`components/${name}: it needs itself (${[...path, name].join(' → ')})`)
    return []
  }
  return [name, ...(components.get(name)?.needs ?? []).flatMap(other => needs(other, [...path, name]))]
}

// cwa never replaces a file, so two items writing the same path can't be added together.
function clashes(owner, items) {
  const seen = new Map()
  for (const item of items) {
    const appTarget = item.kind === 'theme' ? `app/themes/${item.name}` : 'app/themes/components'
    const targets = [...under(`${item.folder}/app`).map(file => `${appTarget}/${file}`), ...under(`${item.folder}/api`).map(file => `api/${file}`)]
    for (const target of targets) {
      if (seen.has(target) && seen.get(target) !== item.name) problem(`${owner}: ${seen.get(target)} and ${item.name} both add ${target}`)
      seen.set(target, item.name)
    }
  }
}
// Any mix of components can be added to one project.
clashes('components', [...components.values()])
for (const theme of themes) {
  const names = new Set((theme.components ?? []).flatMap(name => needs(name)))
  clashes(theme.folder, [theme, ...[...names].map(name => components.get(name)).filter(Boolean)])
}
for (const name of components.keys()) needs(name)

// tests/run.sh picks a folder's tests by the component of the same name.
for (const folder of new Set(files.filter(file => /^tests\/[^/]+\//.test(file)).map(file => file.split('/')[1]))) {
  if (!components.has(folder)) problem(`tests/${folder}: there's no component called ${folder}, so run.sh never runs these`)
}

for (const message of [...new Set(problems)]) console.log(message)
console.log(`${new Set(problems).size} problems in ${themes.length} themes and ${components.size} components.`)
process.exit(problems.length ? 1 : 0)
