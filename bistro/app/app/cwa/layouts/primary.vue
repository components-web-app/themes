<template>
  <div class="min-h-dvh bg-default text-default md:grid md:grid-cols-[16rem_1fr]">
    <header class="border-default bg-elevated p-8 max-md:border-b md:border-r">
      <div class="top-8 flex flex-col gap-8 md:sticky">
        <NuxtLink
          to="/"
          class="flex min-h-11 items-center text-2xl text-primary"
        >
          <SiteLogo />
        </NuxtLink>
        <nav
          aria-label="Main"
          class="flex flex-wrap gap-4 text-lg md:flex-col"
        >
          <CwaComponentGroup
            reference="top"
            :location="$cwa.resources.layoutIri.value"
            :allowed-components="[CwaComponentNames.NavigationLink]"
          />
        </nav>
        <div class="flex flex-col gap-2 text-sm text-muted">
          <CwaComponentGroup
            reference="bottom"
            :location="$cwa.resources.layoutIri.value"
            :allowed-components="[CwaComponentNames.NavigationLink]"
          />
          <SiteFooterText />
        </div>
      </div>
    </header>
    <main>
      <slot />
    </main>
  </div>
</template>

<script setup lang="ts">
import { CwaComponentNames, useCwa, useCwaLayout } from '#imports'

const $cwa = useCwa()
useCwaLayout()
</script>
