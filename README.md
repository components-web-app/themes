# CWA themes

Themes, components and example pages for the [CWA template](https://github.com/components-web-app/components-web-app), which starts plain.

| Theme | |
|---|---|
| `base` | Every component, page template, entity, form and example page, with a simple look. The other themes need it. |
| `playground` | The dark CWA playground look |
| `cheese-shop` | A small shop, with its own pages, pictures and order form |

Themes are Nuxt layers with their own `cwa/` folders, so they need `@cwa/nuxt` 2.0.0-alpha.55.

## Add one

In a CWA project with its stack running (`sh bin/up`):

```sh
npx -p create-cwa cwa add playground
npx -p create-cwa cwa remove playground
```

It downloads the theme from here. To use your own copy, pass its folder: `npx -p create-cwa cwa add ../themes/playground`.

`cwa` comes with `create-cwa`. In the template repository it's `node packages/create-cwa/bin/cwa.js`.

## A theme's folder

- `theme.json`: its name, the themes it needs, the npm packages its code imports (`packages`), the Composer packages it uses (`composer`) and the oldest `@cwa/nuxt` it works with.
- `app/`: a Nuxt layer, copied to `app/themes/<name>/`. Its `theme.css` is added to the site's CSS.
- `api/`: PHP classes, serializer config, tests and new YAML files in `config/packages/` and `config/routes/`, copied to the same paths under `api/`.

`cwa add` puts the packages a project doesn't have yet in `app/package.json` and its lockfile, and `cwa remove` takes those out again. List peer dependencies that aren't `vue`, `nuxt` or `tailwindcss` too.

A theme can replace `base`'s example pages with its own: see `cheese-shop/api/src/DataFixtures/Theme/CheeseShop/`.

There are no migrations here. `cwa add` generates one from the entities, so it fits whatever tables the project already has.

## The text editor

`base` has the TipTap editor with co-editing (`base/app/app/components/TipTapHtmlEditor.vue`, `base/app/app/tiptap/`), `HtmlField` and the `HtmlContent` entity. Sites made from a template older than this repository have their own copy in `app/app/`: take editor fixes from here, the component and the `tiptap/` folder together.

`TipTapHtmlEditor`'s props let a site keep one identical copy:

- `config`: hides a menu button (`{ h1: false }`) or shows an opt-in one (`{ orderedList: true, blockquote: true }`).
- `no-menu`: no menus, for a plain text box such as a call to action. Keyboard shortcuts still apply.
- `extensions`: the site's own TipTap extensions, added after the editor's, for example to keep markup an older editor stored.
- `to-stored-html`: rewrites the editor's HTML before it's saved; the editor must read the result back as the same document.

Keep a site's own extensions in their own file under `app/app/tiptap/`, so the editor's files can be replaced from here.
