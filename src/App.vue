<script setup lang="ts">
import { computed, ref } from 'vue'
import { order } from './domain/order'
import { describeStage, type Scenario } from './domain/status'
import { createMoneyFormatter } from './domain/money'
import BackgroundMesh from './components/BackgroundMesh.vue'
import OrderHeader from './components/OrderHeader.vue'
import OrderFooter from './components/OrderFooter.vue'
import OrderProgress from './components/OrderProgress.vue'
import InvoiceCard from './components/InvoiceCard.vue'
import OrderItems from './components/OrderItems.vue'

document.title = `Заявка №${order.number} · Звено`

const scenario = ref<Scenario>('matching')
const stage = computed(() => describeStage(scenario.value, order))
const money = createMoneyFormatter(order.currency)
</script>

<template>
  <BackgroundMesh />
  <OrderHeader v-model="scenario" :order="order" :badge="stage.badge" />

  <main class="wrap grow pb-8 sm:pb-12">
    <div class="summary panel grid">
      <OrderProgress :stage="stage" :matched="order.processedCount" :total="order.totalCount" />
      <InvoiceCard :order="order" :scenario="scenario" :amount="money(order.totalKopecks)" />
    </div>
    <OrderItems :items="order.items" :money="money" :scenario="scenario" />
  </main>
  <OrderFooter />
</template>

<style scoped>
@media (min-width: 58rem) {
  .summary { grid-template-columns: minmax(0, 1fr) max(26rem, 37%); }
}
</style>
