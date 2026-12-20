<script setup lang="ts">
import { ref } from 'vue'
import type { Payer } from '../domain/order'
import Icon from './Icon.vue'

defineProps<{ payer: Payer }>()
const dialog = ref<HTMLDialogElement>()
</script>

<template>
  <div>
    <button class="group flex rounded-lg items-center gap-2 text-sm font-medium sm:gap-2.5"
      title="Реквизиты плательщика" aria-haspopup="dialog"
      :aria-label="`Реквизиты плательщика, ${payer.name}`"
      @click="dialog?.showModal()">
      <span class="grid place-items-center text-muted sm:size-9 sm:rounded-lg sm:border sm:border-line sm:text-ink">
        <Icon name="building" />
      </span>
      <span class="payer-name text-left">
        <span class="hidden text-[.8125rem] font-normal text-muted sm:block">Плательщик</span>
        <span class="flex items-center gap-2 transition-colors group-hover:text-accent-dark">
          {{ payer.name }}
          <Icon name="info" class="size-4 text-muted transition-colors group-hover:text-accent-dark" />
        </span>
      </span>
    </button>

    <dialog ref="dialog" class="m-auto w-[min(28rem,92vw)] rounded-xl p-6 text-ink backdrop:bg-black/35"
      aria-label="Реквизиты плательщика" @click.self="dialog?.close()">
      <section @click.stop>
        <div class="mb-6 flex items-center justify-between gap-2">
          <h2>Реквизиты плательщика</h2>
          <button class="grid size-9 shrink-0 place-items-center rounded-lg bg-surface hover:bg-line"
            aria-label="Закрыть" @click="dialog?.close()"><Icon name="close" /></button>
        </div>
        <dl class="grid grid-cols-[auto_1fr] gap-x-5 gap-y-3 text-[.9375rem] [&_dt]:text-muted">
          <dt>Плательщик</dt><dd>{{ payer.name }}</dd>
          <dt>ИНН</dt><dd>{{ payer.inn }}</dd>
          <dt>КПП</dt><dd>{{ payer.kpp }}</dd>
          <dt>Адрес</dt><dd>{{ payer.address }}</dd>
          <dt>Почта</dt><dd class="wrap-anywhere">{{ payer.email }}</dd>
        </dl>
        <p class="mt-6 rounded-lg bg-surface p-3 text-sm text-muted">{{ payer.note }}</p>
      </section>
    </dialog>
  </div>
</template>
