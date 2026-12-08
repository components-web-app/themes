<!-- On wide screens the footer sits at the bottom of the menu's column: the header's md:pb-36 keeps the menu off it. -->
<template>
  <div class="min-h-dvh bg-default text-default max-md:flex max-md:flex-col md:grid md:grid-cols-[16rem_1fr] md:grid-rows-[1fr_auto]">
    <header class="border-default bg-elevated p-8 max-md:border-b max-md:px-6 max-md:py-4 md:col-start-1 md:row-span-2 md:row-start-1 md:border-r md:pb-36">
      <div class="top-8 flex flex-col gap-8 max-md:gap-2 md:sticky">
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
      </div>
    </header>
    <main class="max-md:grow md:col-start-2 md:row-span-2 md:row-start-1">
      <slot />
    </main>
    <footer class="flex flex-col gap-2 border-default text-sm text-muted max-md:border-t max-md:bg-elevated max-md:px-6 max-md:py-4 md:col-start-1 md:row-start-2 md:px-8 md:pb-8">
      <CwaComponentGroup
        reference="bottom"
        :location="$cwa.resources.layoutIri.value"
        :allowed-components="[CwaComponentNames.NavigationLink]"
      />
      <SiteFooterText />
    </footer>
  </div>
</template>

<script setup lang="ts">
import { CwaComponentNames, useCwa, useCwaLayout } from '#imports'

const $cwa = useCwa()
useCwaLayout()
</script>
