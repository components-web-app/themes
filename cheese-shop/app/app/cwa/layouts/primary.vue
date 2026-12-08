<template>
  <div class="flex min-h-dvh flex-col bg-default text-default">
    <header class="c-container flex flex-col items-center pt-5 pb-3">
      <NuxtLink
        to="/"
        class="flex min-h-11 items-center"
      >
        <SiteLogo />
      </NuxtLink>
      <nav
        aria-label="Main"
        class="flex flex-wrap justify-center gap-x-[clamp(1.125rem,4vw,2.25rem)]"
      >
        <CwaComponentGroup
          reference="top"
          :location="$cwa.resources.layoutIri.value"
          :allowed-components="[CwaComponentNames.NavigationLink]"
        />
      </nav>
    </header>
    <main class="grow">
      <slot />
    </main>
    <footer class="c-footer">
      <div class="c-container grid gap-x-12 gap-y-8 py-12 sm:grid-cols-[repeat(auto-fit,minmax(12rem,1fr))]">
        <CwaComponentGroup
          reference="details"
          :location="$cwa.resources.layoutIri.value"
          :allowed-components="[CwaComponentNames.HtmlContent]"
        />
      </div>
      <div class="c-container flex flex-wrap items-center gap-x-8 pb-6 text-[15px]">
        <span class="mr-auto"><SiteFooterText /></span>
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
import { CwaComponentNames, useCwa, useCwaLayout } from '#imports'

const $cwa = useCwa()
useCwaLayout()
</script>
