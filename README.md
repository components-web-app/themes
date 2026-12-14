# CWA themes

Themes, components and example pages for the [CWA template](https://github.com/components-web-app/components-web-app), which starts plain.

| Theme | |
|---|---|
| `essentials` | Page templates, example pages and six core components: title, text, image, section, columns and links. The other themes need it. |
| `playground` | The dark CWA playground look |
| `cheese-shop` | A small shop, with its own pages, pictures and order form |

| Component | | Needs |
|---|---|---|
| `card` | A title and a line of text, with a picture and a link | |
| `collection` | A list of pages, such as blog articles, with search and pages of results | |
| `form` | A form, and the fields to build one with | |
| `price` | What something costs, and a note about it | |
| `question` | A question that opens to show its answer | `rich-text` |
| `quote` | Something a customer said, and their name | |
| `rich-text` | The rich-text editor: headings, links, languages and live co-editing | |
| `video` | A YouTube or Vimeo video, with a picture until it plays | |

Themes and components are Nuxt layers with their own `cwa/` folders. They need `@cwa/nuxt` 2.0.0-alpha.55, and those using links need api-components-bundle 2.0.0-alpha.68.

## Add one

In a CWA project with its stack running (`sh bin/up`):

```sh
npx -p create-cwa cwa add theme playground
npx -p create-cwa cwa add component price
npx -p create-cwa cwa add component price --sample
npx -p create-cwa cwa remove component price
npx -p create-cwa cwa remove theme playground
```

It downloads them from here. To use your own copy, pass its folder: `npx -p create-cwa cwa add theme ../themes/playground`.

A theme adds the components it lists first, and a component adds the components it needs. A theme loads its example pages unless you pass `--no-pages`. A component adds nothing but itself unless you pass `--sample`.

`cwa` comes with `create-cwa`. In the template repository it's `node packages/create-cwa/bin/cwa.js`.

## A theme's folder

- `theme.json`: its name, the themes it needs, the components its pages use (`components`), the npm packages its code imports (`packages`), the Composer packages it uses (`composer`), and the oldest `@cwa/nuxt` (`module`) and api-components-bundle (`bundle`) it works with.
- `app/`: a Nuxt layer, copied to `app/themes/<name>/`. Its `theme.css` is added to the site's CSS. Its CSS styles every component's `c-*` classes, including components it doesn't add.
- `api/`: PHP classes, serializer config, tests and new YAML files in `config/packages/` and `config/routes/`, copied to the same paths under `api/`.

A theme can replace essentials' example pages with its own: see `cheese-shop/api/src/DataFixtures/Theme/CheeseShop/`.

## A component's folder

`components/<name>/`:

- `component.json`: its name, the components it needs (`needs`), its packages, and the oldest `@cwa/nuxt` and api-components-bundle it works with.
- `app/`: copied into the shared components layer, `app/themes/components/`. A theme's layer comes before it, so a theme can replace a component's files. `app/nuxt.config.ts`, if there is one, holds the component's own Nuxt settings.
- `api/`: its entity and tests, as for a theme.
- `sample/api/`: its example content, copied only with `--sample`: a scaffold part in `src/DataFixtures/Theme/Parts/`, its pictures, and any classes only the sample uses, such as form types. A sample adds a section to the Components page from essentials, so it needs essentials.

`cwa add` puts the packages a project doesn't have yet in `app/package.json` and its lockfile, and `cwa remove` takes those out again. List peer dependencies that aren't `vue`, `nuxt` or `tailwindcss` too.

There are no migrations here. `cwa add` generates one from the entities, so it fits whatever tables the project already has.

## The text editor

The `rich-text` component has the TipTap editor with co-editing (`components/rich-text/app/app/components/TipTapHtmlEditor.vue`, `components/rich-text/app/app/tiptap/`) and `HtmlField`. Sites made from a template older than this repository have their own copy in `app/app/`: take editor fixes from here, the component and the `tiptap/` folder together.

`TipTapHtmlEditor`'s props let a site keep one identical copy:

- `config`: hides a menu button (`{ h1: false }`) or shows an opt-in one (`{ orderedList: true, blockquote: true }`).
- `no-menu`: no menus, for a plain text box such as a call to action. Keyboard shortcuts still apply.
- `extensions`: the site's own TipTap extensions, added after the editor's, for example to keep markup an older editor stored.
- `to-stored-html`: rewrites the editor's HTML before it's saved; the editor must read the result back as the same document.

Keep a site's own extensions in their own file under `app/app/tiptap/`, so the editor's files can be replaced from here.
