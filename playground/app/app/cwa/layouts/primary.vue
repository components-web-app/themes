<template>
  <div class="relative flex min-h-dvh flex-col overflow-x-clip bg-default text-[17px]/[1.6] text-default">
    <header class="relative z-10 flex justify-center px-4 pt-4">
      <div class="flex min-h-15 items-center justify-center gap-x-[clamp(20px,5vw,44px)] rounded-[30px] border border-white/12 bg-[#16161b]/72 px-[clamp(18px,4vw,26px)] backdrop-blur-lg">
        <NuxtLink
          to="/"
          class="flex min-h-11 shrink-0 items-center text-white max-[481px]:hidden"
        >
          <SiteLogo />
        </NuxtLink>
        <nav
          aria-label="Main"
          class="flex flex-wrap justify-center gap-x-[clamp(18px,4vw,30px)]"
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
    <footer class="relative border-t border-[#222228]">
      <div class="c-container flex flex-wrap items-center justify-between gap-x-8 py-4 text-[15px] text-muted">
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
import { CwaComponentNames, useCwa, useCwaLayout } from '#imports'

const $cwa = useCwa()
useCwaLayout()
</script>
