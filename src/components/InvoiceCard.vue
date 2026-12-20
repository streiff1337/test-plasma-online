<script setup lang="ts">
import { computed } from 'vue'
import type { Order } from '../domain/order'
import { paymentLabels, type Scenario } from '../domain/status'
import Icon from './Icon.vue'

const { order, scenario, amount } = defineProps<{
  order: Order
  scenario: Scenario
  amount: string
}>()

const invoiceUrl = computed(() => import.meta.env.BASE_URL + order.invoice.url.replace(/^\//, ''))
const pending = computed(() => order.items.find(item => item.status === 'pending'))
const isPaid = computed(() => order.paymentStatus === 'paid')
const isFinal = computed(() => scenario === 'completed')
</script>

<template>
  <section class="invoice flex flex-col border-line p-4 sm:px-6 sm:py-5" aria-label="Счёт и оплата">
    <div v-if="scenario === 'received'" class="my-auto">
      <h2>Счёт ещё не сформирован</h2>
      <p class="mt-2 text-[.9375rem] text-muted">Цены пока неизвестны. Счёт можно будет скачать, когда поставщики подтвердят цены на подобранные товары.</p>
    </div>
    <template v-else>
      <div class="flex flex-wrap items-center justify-between gap-x-2 gap-y-1.5">
        <h2 class="text-sm font-semibold tracking-normal">
          {{ isFinal ? 'Итоговая сумма счёта' : 'Предварительная сумма' }}
        </h2>
        <span
          class="flex items-center gap-1.5 text-[.8125rem] font-medium"
          :class="isPaid ? 'text-positive' : 'text-waiting'"
        >
          <Icon :name="isPaid ? 'check' : 'clock'" class="size-4" />
          <span class="sr-only">Оплата счёта. </span>{{ paymentLabels[order.paymentStatus] }}
        </span>
      </div>
      <strong class="mt-1 text-[2rem] leading-tight font-semibold tracking-[-.035em] tabular-nums sm:text-[2.125rem]">{{ amount }}</strong>
      <p v-if="pending" class="mt-1 mb-4 text-sm leading-5 text-muted">
        Без позиции №{{ pending.id }}.<span v-if="!isFinal"> Итог может измениться.</span>
      </p>
      <div class="document mt-auto flex items-center justify-between gap-3 border-t border-line pt-4">
        <div>
          <p class="text-sm font-medium">Счёт <span class="font-mono text-[.8125rem]">{{ order.invoice.number }}</span></p>
          <p class="mt-0.5 text-[.8125rem] text-muted" :title="order.invoice.note">Учебный, не для оплаты</p>
        </div>
        <a
          :href="invoiceUrl"
          :download="order.invoice.filename"
          :title="`Счёт №${order.invoice.number}`"
          :aria-label="`Скачать счёт №${order.invoice.number} в PDF`"
          class="flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-lg bg-accent px-3 text-sm font-semibold text-white hover:bg-accent-dark active:bg-[#0d454e] sm:px-4"
        >
          <Icon name="download" class="size-4.5" /> Скачать PDF
        </a>
      </div>
    </template>
  </section>
</template>

<style scoped>
.invoice { container-type: inline-size; border-top-width: 1px; }
@media (min-width: 58rem) {
  .invoice { border-top: 0; border-left-width: 1px; }
}
@container (width < 19rem) {
  .document { flex-direction: column; align-items: stretch; }
}
</style>
