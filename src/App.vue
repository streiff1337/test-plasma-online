<script setup lang="ts">
import { onMounted, ref, shallowRef } from 'vue'
import { changeScenario, loadOrder } from './api/order'
import type { Order } from './domain/order'
import type { Scenario } from './domain/status'
import BackgroundMesh from './components/BackgroundMesh.vue'
import OrderFooter from './components/OrderFooter.vue'
import OrderPage from './components/OrderPage.vue'

const order = shallowRef<Order>()
const busy = ref(false)
const error = ref('')

async function refresh(scenario?: Scenario) {
  if (busy.value || (scenario && scenario === order.value?.scenario)) return
  busy.value = true
  error.value = ''

  try {
    order.value = await (scenario ? changeScenario(scenario) : loadOrder())
    document.title = `Заявка №${order.value.number} · Звено`
  } catch {
    error.value = scenario ? 'Не удалось переключить сценарий.' : 'Не удалось загрузить заявку.'
  } finally {
    busy.value = false
  }
}

onMounted(() => refresh())
</script>

<template>
  <BackgroundMesh />
  <OrderPage v-if="order" :order="order" :busy="busy" @select="refresh" />
  <div v-else class="wrap my-auto text-center text-muted" role="status">
    {{ busy ? 'Загружаем заявку…' : 'Заявка недоступна' }}
  </div>
  <div v-if="error" class="panel fixed bottom-6 left-1/2 z-40 flex w-max max-w-[92%] -translate-x-1/2 items-center gap-4 p-4 text-sm" role="alert">
    {{ error }}
    <button class="control shrink-0 px-3 py-2 font-medium" @click="refresh()">Обновить</button>
  </div>
  <OrderFooter v-if="order" />
</template>
