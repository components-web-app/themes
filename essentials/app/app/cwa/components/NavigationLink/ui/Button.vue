<template>
  <CwaLink
    :to="resource?.data?.url"
    class="c-button"
    data-inline
    @click.capture="edit"
  >
    {{ resource?.data?.label || 'No Link Label' }}
  </CwaLink>
</template>

<script setup lang="ts">
import type { IriProp } from '#cwa/composables/cwa-resource'
import { useCwaComponent, defineCwaConfig } from '#imports'

defineCwaConfig({
  name: 'Button',
  styles: {
    outline: { label: 'Outline', classes: 'c-button-outline' },
  },
})

const props = defineProps<IriProp>()
const { resource, exposeMeta, $cwa } = useCwaComponent(props)
// Signing in again does nothing for an admin, so a button to the login page turns editing on.
const edit = (event: MouseEvent) => {
  if (resource.value?.data?.url === '/login' && $cwa.auth.isAdmin.value && !$cwa.admin.isEditing) {
    event.preventDefault()
    event.stopImmediatePropagation()
    $cwa.admin.toggleEdit(true)
  }
}
defineExpose(exposeMeta)
</script>
