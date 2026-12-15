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
          v-bind="checkIcon(name)"
          @blur="name.onBlur"
          @input="name.onInput"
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
          v-bind="checkIcon(email)"
          @blur="email.onBlur"
          @input="email.onInput"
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
          @update:model-value="project.onInput()"
          @blur="project.onBlur"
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
        v-bind="checkIcon(message)"
        @blur="message.onBlur"
        @input="message.onInput"
      />
    </UFormField>
    <div class="flex flex-wrap items-center gap-4">
      <button
        type="submit"
        class="c-button cursor-pointer"
        @mousedown.prevent
      >
        Send message
      </button>
      <p
        role="status"
        class="text-primary"
      >
        {{ form.submitting.value ? 'Checking…' : form.success.value && !fieldErrors.length ? 'That all looks right.' : '' }}
      </p>
      <p
        role="alert"
        :class="problems.length ? 'sr-only' : 'text-error'"
      >
        {{ failed ? problems.join(' ') || form.formErrors.value[0] || 'Something went wrong. Try again.' : '' }}
      </p>
    </div>
  </form>
</template>

<script setup lang="ts">
import { toRef } from 'vue'
import type { IriProp } from '#cwa/composables/cwa-resource'
import { defineCwaConfig, useCwaForm, useCwaFormInput, useCwaResource } from '#imports'
import { checkIcon, useFormSend } from '#layers/components/app/cwa/components/Form/_parts/use-form-send'

defineCwaConfig({ name: 'Contact Form' })

const props = defineProps<IriProp>()
const iri = toRef(props, 'iri')
const { exposeMeta } = useCwaResource(iri)
defineExpose(exposeMeta)

// Each answer is checked as you type. Pressing Send doesn't leave the field, or its error could move the button mid-click.
const form = useCwaForm(iri)
const name = useCwaFormInput(iri, 'contact_form[name]')
const email = useCwaFormInput(iri, 'contact_form[email]')
const project = useCwaFormInput(iri, 'contact_form[project]')
const message = useCwaFormInput(iri, 'contact_form[message]')

const { element, errorOf, failed, fieldErrors, problems, send } = useFormSend(form, [name, email, project, message])
</script>
