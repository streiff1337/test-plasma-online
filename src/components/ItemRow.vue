<script setup lang="ts">
import { computed } from 'vue'
import type { Item } from '../domain/order'
import type { Scenario } from '../domain/status'
import Icon from './Icon.vue'

const props = defineProps<{
  item: Item
  scenario: Scenario
  money: (amount: number) => string
}>()

const offer = computed(() => {
  if (props.scenario === 'received' || props.item.status === 'pending') return null
  return props.item
})
const completed = computed(() => props.scenario === 'completed')
const rowClass = computed(() => {
  if (offer.value || props.scenario === 'received') return 'hover:bg-[#f8f9fb]'
  return completed.value ? 'bg-surface text-muted hover:bg-[#eceef2]' : 'bg-[#fffbf3] hover:bg-[#fff6e6]'
})

const paymentSuffix = ' после оплаты'
const shipping = computed(() => {
  const eta = offer.value?.shippingEta
  if (!eta) return null
  const afterPayment = eta.endsWith(paymentSuffix)
  return { duration: afterPayment ? eta.slice(0, -paymentSuffix.length) : eta, afterPayment }
})
</script>

<template>
  <tr
    class="border-t border-line text-[.9375rem] leading-[1.4] transition-colors lg:text-[.90625rem]"
    :class="rowClass"
  >
    <td class="number identifier">
      <span><span class="lg:hidden">№ </span>{{ item.id }}</span>
      <span v-if="offer" class="lg:hidden">{{ offer.supplierSku }}</span>
    </td>
    <td class="request">
      <span class="label lg:hidden">Ваша позиция</span>
      {{ item.clientName }}
    </td>
    <td class="proposal font-medium">
      <template v-if="offer">
        <span class="label lg:hidden">Предложение поставщика</span>
        {{ offer.supplierName }}
        <span class="identifier mt-0.5 hidden lg:block">{{ offer.supplierSku }}</span>
      </template>
      <template v-else>
        <span v-if="completed" class="block text-sm text-muted">Товар не подобран</span>
        <span v-else class="flex items-center gap-2 text-sm font-semibold text-waiting">
          <Icon name="clock" class="size-4" /> Ожидает подбора
        </span>
        <span v-if="scenario !== 'received'" class="mt-0.5 block text-[.8125rem] font-normal text-muted">
          {{ completed ? 'В согласованный счёт не входит' : 'Цена пока неизвестна' }}
        </span>
      </template>
    </td>
    <td class="quantity numeric">
      <span class="label lg:hidden">Кол-во</span>{{ item.quantity }} {{ item.unit }}
    </td>
    <td class="price numeric">
      <span class="label lg:hidden">Цена за ед.</span>{{ offer ? money(offer.unitPriceKopecks) : '—' }}
    </td>
    <td class="total numeric font-semibold">
      <span class="label lg:hidden">Сумма</span>{{ offer ? money(offer.lineTotalKopecks) : '—' }}
    </td>
    <td class="shipping">
      <span class="label lg:hidden">Отгрузка</span>
      <div v-if="shipping">
        {{ shipping.duration }}<span v-if="shipping.afterPayment" class="text-muted lg:mt-0.5 lg:block lg:text-[.8125rem]">{{ paymentSuffix }}</span>
      </div>
      <div v-else class="text-muted">{{ completed ? '—' : 'Уточняется' }}</div>
    </td>
  </tr>
</template>

<style scoped>
td { padding: .8125rem .625rem; vertical-align: top; text-wrap: pretty; }
.request, .proposal { overflow-wrap: anywhere; }
.number { padding-left: 1.5rem; line-height: 1.27rem; }
.numeric { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
.shipping { padding-left: clamp(1rem, 6vw - 2.8rem, 2.25rem); }
@media (max-width: 63.99rem) {
  tr {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: .75rem .5rem;
    padding: 1rem;
  }
  td { padding: 0; }
  .number, .request, .proposal, .shipping { grid-column: 1 / -1; padding: 0; }
  .number, .shipping { display: flex; flex-wrap: wrap; justify-content: space-between; gap: .25rem; }
  .label { display: block; color: var(--color-muted); font-size: .8125rem; font-weight: 400; margin-bottom: .2rem; }
  .proposal { padding-bottom: .875rem; border-bottom: 1px solid var(--color-line); }
  .quantity { text-align: left; }
  .price { text-align: center; }
  .shipping { font-size: .875rem; }
}
@media (min-width: 40rem) and (max-width: 63.99rem) {
  tr { grid-template-columns: repeat(6, 1fr); column-gap: 1rem; padding-inline: 1.5rem; }
  .request { grid-column: 1 / 4; }
  .proposal { grid-column: 4 / -1; padding: 0; border: none; }
  .numeric { grid-column: span 2; }
}
</style>
