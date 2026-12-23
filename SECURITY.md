# Security policy

## Supported versions

This repository has no releases of its own: its `main` branch is what `cwa add` downloads. Security fixes go into
`main`, for the themes and components that work with the supported `@cwa/nuxt` and api-components-bundle releases
(each one's `module` and `bundle`). See [Versions and support](https://cwa.rocks/getting-started/releases#versions-and-support)
for how long those are supported.

`cwa add` copies a theme's or component's code into your project, so a fix here doesn't reach a site that already has
it. There's no update command. To take a fix, either:

- apply the change shown in the advisory to your copy by hand, which keeps your own changes, or
- replace the component: `npx -p create-cwa cwa remove component <name> --no-database`, then
  `npx -p create-cwa cwa add component <name> --no-database`. `remove` stops if you changed or added its files; copy
  what you want to keep first. A theme is replaced the same way, with `theme` in place of `component`.

Your `cwa.lock.json` records the commit each item came from, so you can tell whether a fix is in your copy.

### The cheese-shop theme is a demo

`cheese-shop` is the demo shop for [trycwa.com](https://trycwa.com). It isn't complete for production use: for
example, its order form has no spam protection, no rate limiting and no CSRF protection, and nothing stores or sends
an order. The comments in its code say what a real shop would need to add. `playground` is a set of examples, and its
forms are the same. Reports about these gaps are welcome, but they're known limits of a demo, not vulnerabilities.

Vulnerabilities in the Nuxt module, the API bundle or the template can be reported the same way, on
[cwa-nuxt-module](https://github.com/components-web-app/cwa-nuxt-module),
[api-components-bundle](https://github.com/components-web-app/api-components-bundle) or
[components-web-app](https://github.com/components-web-app/components-web-app).

## Reporting a vulnerability

Please don't open a public issue, pull request or discussion for a security problem. Report it privately:

- on GitHub: **Security** tab → **Report a vulnerability** (private vulnerability reporting), or
- by email to **hello@cwa.rocks**.

Include:

- the theme or component, and the commit from your `cwa.lock.json`,
- the `@cwa/nuxt` and api-components-bundle versions, if relevant,
- what is affected and how it could be exploited,
- steps to reproduce, or a proof of concept,
- any fix or mitigation you have in mind.

## What to expect

We aim to acknowledge a report within 3 working days, keep you updated while we look into it, and credit you when a fix
is released, unless you'd rather stay anonymous.

## Fixing vulnerabilities

The same time frames apply to a vulnerability reported to us and to a published advisory for a package a theme or
component adds, counted from when we confirm it affects them:

| Severity (CVSS) | Fix released within |
|---|---|
| Critical | 7 days |
| High | 30 days |
| Medium | 90 days |
| Low | the next planned release |

A fix is released when it's merged into `main`. We publish an advisory for anything that needs sites to update their
copies.

Every push and pull request is scanned with Semgrep (`scripts/security-scan.sh`), and Dependabot checks the GitHub
Actions every week. The npm and Composer packages a theme or component adds go into your project's own `package.json`
and `composer.json`, so your project's audits and Dependabot cover them.

These are our aims, not a guarantee: this is a small open-source project with no bug bounty, and the software is
provided "as is", without warranty, under the [MIT licence](LICENSE).
