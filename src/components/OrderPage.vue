<script setup lang="ts">
import { computed } from 'vue'
import type { Order } from '../domain/order'
import { describeStage, type Scenario } from '../domain/status'
import { createMoneyFormatter } from '../domain/money'
import OrderHeader from './OrderHeader.vue'
import OrderProgress from './OrderProgress.vue'
import InvoiceCard from './InvoiceCard.vue'
import OrderItems from './OrderItems.vue'

const { order, busy } = defineProps<{ order: Order; busy: boolean }>()
defineEmits<{ select: [scenario: Scenario] }>()

const stage = computed(() => describeStage(order.scenario, order))
const money = computed(() => createMoneyFormatter(order.currency))
</script>

<template>
  <OrderHeader
    :order="order"
    :model-value="order.scenario"
    :badge="stage.badge"
    :busy="busy"
    @update:model-value="$emit('select', $event)"
  />

  <main class="wrap grow pb-8 sm:pb-12">
    <p v-if="busy" class="sr-only" role="status">Обновляем заявку…</p>
    <div class="summary panel grid">
      <OrderProgress :stage="stage" :matched="order.processedCount" :total="order.totalCount" />
      <InvoiceCard :order="order" :money="money" />
    </div>
    <OrderItems :items="order.items" :money="money" :scenario="order.scenario" />
  </main>
</template>

<style scoped>
@media (min-width: 58rem) {
  .summary { grid-template-columns: minmax(0, 1fr) max(26rem, 37%); }
}
</style>
