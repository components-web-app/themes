<template>
  <div class="flex min-h-dvh flex-col bg-default text-default">
    <header class="border-b border-default">
      <div class="c-container flex flex-wrap items-center gap-6 py-3">
        <NuxtLink
          to="/"
          class="flex min-h-11 items-center"
        >
          <SiteLogo />
        </NuxtLink>
        <nav
          aria-label="Main"
          class="flex flex-wrap gap-5"
        >
          <CwaComponentGroup
            reference="top"
            :location="$cwa.resources.layoutIri.value"
            :allowed-components="[CwaComponentNames.NavigationLink]"
          />
        </nav>
      </div>
    </header>
    <main class="grow">
      <slot />
    </main>
    <footer class="border-t border-default">
      <div class="c-container flex flex-wrap items-center justify-between gap-4 py-4 text-sm text-muted">
        <SiteFooterText />
        <CwaComponentGroup
          reference="bottom"
          :location="$cwa.resources.layoutIri.value"
          :allowed-components="[CwaComponentNames.NavigationLink]"
        />
      </div>
    </footer>
  </div>
</template>

<script setup lang="ts">
import { CwaComponentNames, useCwa, useCwaLayout, defineCwaConfig } from '#imports'

defineCwaConfig({ name: 'Primary Layout' })

const $cwa = useCwa()
useCwaLayout()
</script>
