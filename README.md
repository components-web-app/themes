# CWA themes

Themes, components and example pages for the [CWA template](https://github.com/components-web-app/components-web-app), which starts plain.

A site has components, and at most one theme. A component is code: an entity, its Vue files and its admin. A theme is a look and example pages: it lists the components it uses, and cwa adds them with it.

| Theme | |
|---|---|
| `playground` | Every component on example pages, with a dark look |
| `cheese-shop` | A small shop, with its own pages, pictures and order form |

| Component | | Needs |
|---|---|---|
| `card` | A title and a line of text, with a picture and a link | |
| `collection` | A list of pages, such as blog articles, with search and pages of results | |
| `columns` | Two columns side by side, each holding its own components | |
| `form` | A form, and the fields to build one with | |
| `html-content` | Text with headings, links and lists | `rich-text` |
| `image` | A picture, with its alt text | |
| `navigation-link` | A link to a page or an address, in the menus or as a button | |
| `pages` | Six page templates, with page data for blog articles and nested pages | `title`, `navigation-link`, `html-content`, `image` |
| `price` | What something costs, and a note about it | |
| `question` | A question that opens to show its answer | `rich-text` |
| `quote` | Something a customer said, and their name | |
| `rich-text` | The rich-text editor: headings, links, languages and live co-editing | |
| `section` | A heading with components under it, moved as one | |
| `title` | A heading, with a line of text under it | |
| `video` | A YouTube or Vimeo video, with a picture until it plays | |

They need `@cwa/nuxt` 2.0.0-alpha.55, and those with API code need api-components-bundle 2.0.0-alpha.70, for its `Cwa\ApiBundle` namespace. `rich-text` needs more: `@cwa/nuxt` 2.0.0-beta.2 and api-components-bundle 2.0.0-beta.3, and for co-editing, `NUXT_CWA_COLLABORATION_SECRET` (32 characters or more, the same on every Nuxt server).

## Add one

In a CWA project with its stack running (`sh bin/up`):

```sh
npx -p create-cwa cwa add theme playground
npx -p create-cwa cwa add component price
npx -p create-cwa cwa remove component price
npx -p create-cwa cwa remove theme playground
```

It downloads them from here. To use your own copy, pass its folder: `npx -p create-cwa cwa add theme ../themes/playground`.

A theme adds the components it lists, and a component adds the components it needs. A theme loads its example pages unless you pass `--no-pages`. A component adds no content: put it on a page in the admin, or in a theme's pages.

`cwa` comes with `create-cwa`. In the template repository it's `node packages/create-cwa/bin/cwa.js`.

## A theme's folder

- `theme.json`: its name, the components it uses (`components`), the npm packages its code imports (`packages`), the Composer packages it uses (`composer`), and the oldest `@cwa/nuxt` (`module`) and api-components-bundle (`bundle`) it works with.
- `app/`: a Nuxt layer, copied to `app/themes/<name>/`. It comes before the components layer, so a theme can replace a component's files. Its `theme.css` is added to the site's CSS, and styles the `c-*` classes of the components it uses: `css/defaults/` has the default look to start from.
- `api/`: its example pages (a class implementing the template's `App\DataFixtures\ScaffoldInterface`), any entities and form types of its own, serializer config, and new YAML files in `config/packages/` and `config/routes/`, copied to the same paths under `api/`.

## The classes a theme styles

Components and page templates put these classes on their markup, and a theme styles them in `@layer components`. They're public API: renaming or removing one breaks themes, so keep them few. A theme's own classes, such as the cheese shop's `c-sign`, aren't on this list.

| From | Classes |
|---|---|
| `pages` | `c-container` `c-content` `c-stack` `c-buttons` `c-page-heading` (`data-size`: `compact` or `large`) `c-article` `c-article-image` `c-related` |
| `title` | `c-title` `c-title-underlined` `c-intro` |
| `navigation-link` | `c-nav-link` (`data-active`) `c-button` `c-button-outline` |
| `section` | `c-section` `c-section-header` `c-section-title` |
| `columns` | `c-stack` |
| `card` | `c-card` `c-card-plain` `c-card-linked` `c-card-link` `c-card-image` `c-card-body` `c-card-title` |
| `image` | `c-image` |
| `html-content` | `c-panel` `c-callout` |
| `collection` | `c-posts` `c-post` `c-post-image` `c-post-title` |
| `form` | `c-form` |
| `price` | `c-price` `c-price-amount` `c-price-highlight` |
| `question` | `c-question` `c-question-title` |
| `quote` | `c-quote` |
| `video` | `c-video` `c-video-play` |

`css/defaults/` in each theme has the default rules for them.

## A component's folder

`components/<name>/`:

- `component.json`: its name, the components it needs (`needs`), its packages, and the oldest `@cwa/nuxt` and api-components-bundle it works with.
- `app/`: copied into the shared components layer, `app/themes/components/`. `app/nuxt.config.ts`, if there is one, holds the component's own Nuxt settings.
- `api/`: its entity, as for a theme.

Its tests go in [`tests/<name>/`](#tests), not here: `cwa add` copies everything in `api/`, and a site doesn't need them.

`cwa add` puts the packages a project doesn't have yet in `app/package.json` and its lockfile, and `cwa remove` takes those out again. List peer dependencies that aren't `vue`, `nuxt` or `tailwindcss` too.

When a change to a component breaks the components that use it, raise its `module`, even if it would work with an older one. It's the only way `cwa add` can tell that a project's copy is too old.

There are no migrations here. `cwa add` generates one from the entities, so it fits whatever tables the project already has.

## Tests

`tests/<component>/` has a component's API tests, laid out as in a project's `api/tests/`. They stay in this repository. Run them in a project that has the components and is running:

```sh
npx create-cwa my-test --theme none --start
cd my-test && npx -p create-cwa cwa add theme ../themes/playground && cd ..
themes/tests/run.sh my-test
```

The script copies the tests in, runs them on a separate `themes_test` database, and takes them out again. Run them before you push a change to a component's `api/`.

## The text editor

The `rich-text` component adds the [`@cwa/nuxt-tiptap`](https://github.com/components-web-app/cwa-nuxt-tiptap) package: the TipTap editor with co-editing, and `<CwaHtmlField>`. Its README lists the props, and how to add your own TipTap extensions in `app/app/tiptap.config.ts`.

Older sites have a copy of the editor and use `<HtmlField>`. To move one to the package, follow "Move from the copied editor" in that README.
