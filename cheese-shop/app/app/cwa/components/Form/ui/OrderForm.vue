<template>
  <form
    ref="element"
    class="c-form flex flex-col gap-5.5"
    novalidate
    @submit.prevent="send"
  >
    <div class="grid sm:grid-cols-2 items-start gap-x-6 gap-y-5.5">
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
        :label="board.vars.value?.label"
        :error="errorOf(board)"
      >
        <USelect
          v-model="board.value.value"
          class="w-full"
          :items="board.vars.value?.choices || []"
          value-key="value"
          label-key="label"
        />
      </UFormField>
      <UFormField
        size="xl"
        :label="day.vars.value?.label"
        :error="errorOf(day)"
      >
        <USelect
          v-model="day.value.value"
          class="w-full"
          :items="day.vars.value?.choices || []"
          value-key="value"
          label-key="label"
        />
      </UFormField>
    </div>
    <UFormField
      size="xl"
      :label="note.vars.value?.label"
      :error="errorOf(note)"
    >
      <UTextarea
        v-model="note.value.value"
        class="w-full"
        :rows="3"
      />
    </UFormField>
    <div class="flex flex-wrap items-center gap-4">
      <button
        type="submit"
        class="c-button cursor-pointer"
      >
        Send order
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
import { useFormSend } from '#layers/base/app/cwa/components/Form/_parts/use-form-send'

defineCwaConfig({ name: 'Order Form' })

const props = defineProps<IriProp>()
const iri = toRef(props, 'iri')
const { exposeMeta } = useCwaResource(iri)
defineExpose(exposeMeta)

// Answers are only checked on Send: errors that come and go while typing move the button, and clicks miss it.
const form = useCwaForm(iri)
const name = useCwaFormInput(iri, 'order_form[name]')
const email = useCwaFormInput(iri, 'order_form[email]')
const board = useCwaFormInput(iri, 'order_form[board]')
const day = useCwaFormInput(iri, 'order_form[day]')
const note = useCwaFormInput(iri, 'order_form[note]')
const errorOf = (field: typeof name) => field.displayErrors.value ? field.errors.value[0] : undefined
const fieldErrors = computed(() => [name, email, board, day, note].map(errorOf).filter(Boolean))

const { element, failed, send } = useFormSend(form)
</script>
