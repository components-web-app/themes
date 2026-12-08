<template>
  <form
    ref="element"
    class="c-form flex flex-col gap-5.5"
    novalidate
    @submit.prevent="send"
  >
    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,17.5rem),1fr))] items-start gap-x-6 gap-y-5.5">
      <UFormField
        size="xl"
        :label="name.vars.value?.label"
        :error="errorOf(name)"
      >
        <UInput
          v-model="name.value.value"
          class="w-full"
          autocomplete="name"
          required
        />
      </UFormField>
      <UFormField
        size="xl"
        :label="email.vars.value?.label"
        :error="errorOf(email)"
      >
        <UInput
          v-model="email.value.value"
          class="w-full"
          type="email"
          autocomplete="email"
          required
        />
      </UFormField>
      <UFormField
        size="xl"
        :label="project.vars.value?.label"
        :error="errorOf(project)"
      >
        <USelect
          v-model="project.value.value"
          class="w-full"
          :items="project.vars.value?.choices || []"
          value-key="value"
          label-key="label"
        />
      </UFormField>
    </div>
    <UFormField
      size="xl"
      :label="message.vars.value?.label"
      :error="errorOf(message)"
    >
      <UTextarea
        v-model="message.value.value"
        class="w-full"
        :rows="5"
        required
      />
    </UFormField>
    <div class="flex flex-wrap items-center gap-4">
      <button
        type="submit"
        class="c-button cursor-pointer"
      >
        Send message
      </button>
      <p
        role="status"
        class="text-primary"
      >
        {{ form.submitting.value ? 'Checking…' : form.success.value ? 'That all looks right.' : '' }}
      </p>
      <p
        role="alert"
        :class="fieldErrors.length ? 'sr-only' : 'text-error'"
      >
        {{ failed ? fieldErrors.join(' ') || form.formErrors.value[0] || 'Something went wrong. Try again.' : '' }}
      </p>
    </div>
  </form>
</template>

<script setup lang="ts">
import { computed, toRef } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaForm, useCwaFormInput, useCwaResource } from '#imports'
import { useFormSend } from '../_parts/use-form-send'

defineCwaConfig({ name: 'Contact Form' })

const props = defineProps<IriProp>()
const iri = toRef(props, 'iri')
const { exposeMeta } = useCwaResource(iri)
defineExpose(exposeMeta)

// Answers are only checked on Send: errors that come and go while typing move the button, and clicks miss it.
const form = useCwaForm(iri)
const name = useCwaFormInput(iri, 'contact_form[name]')
const email = useCwaFormInput(iri, 'contact_form[email]')
const project = useCwaFormInput(iri, 'contact_form[project]')
const message = useCwaFormInput(iri, 'contact_form[message]')
const errorOf = (field: typeof name) => field.displayErrors.value ? field.errors.value[0] : undefined
const fieldErrors = computed(() => [name, email, project, message].map(errorOf).filter(Boolean))

const { element, failed, send } = useFormSend(form)
</script>
