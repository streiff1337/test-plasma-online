import type { Order, PaymentStatus } from './order'

export const paymentLabels = {
  unpaid: 'Не оплачено',
  paid: 'Оплачено',
} satisfies Record<PaymentStatus, string>

export const stages = [
  {
    id: 'received',
    label: 'Получена',
    badge: 'Получена',
    title: 'Заявка получена',
    description: () => 'Проверяем список и количество товаров. Затем начнём подбор у поставщиков.',
    action: 'Пока от вас ничего не требуется.',
  },
  {
    id: 'matching',
    label: 'Подбор товаров',
    badge: 'В работе',
    title: 'Подбираем товары',
    description: (progress: string) => `Подобрано ${progress} позиций. Для последней уточняем цену и срок отгрузки.`,
    action: 'Далее — согласование. Пока от вас ничего не требуется.',
  },
  {
    id: 'review',
    label: 'Согласование',
    badge: 'На согласовании',
    title: 'Проверьте предложение',
    description: (progress: string) => `Подобрано ${progress} позиций. После согласования зафиксируем сумму счёта.`,
    action: 'Сверьте товары, цены и сроки, затем согласуйте состав с менеджером.',
  },
  {
    id: 'completed',
    label: 'Завершена',
    badge: 'Завершена',
    title: 'Обработка завершена',
    description: (progress: string) => `Согласовано ${progress} позиций. В счёт вошли только согласованные товары.`,
    action: 'Можно сохранить PDF. Оплачивать учебный счёт не нужно.',
  },
] as const

export type Scenario = typeof stages[number]['id']
export type OrderStage = ReturnType<typeof describeStage>

export function describeStage(id: Scenario, { processedCount, totalCount }: Order) {
  const index = stages.findIndex(stage => stage.id === id)
  const stage = stages[index]
  const description = stage.description(`${processedCount} из ${totalCount}`)

  return { ...stage, index, description }
}
