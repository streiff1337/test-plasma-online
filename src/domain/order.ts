import data from '../data/order.json'

export interface Payer {
  name: string
  inn: string
  kpp: string
  address: string
  email: string
  isFictional: boolean
  note: string
}

export interface Invoice {
  number: string
  filename: string
  url: string
  isTraining: boolean
  note: string
}

interface RequestedItem {
  id: number
  clientName: string
  quantity: number
  unit: string
}

export type Item = RequestedItem & (
  | {
      status: 'matched'
      supplierName: string
      supplierSku: string
      unitPriceKopecks: number
      lineTotalKopecks: number
      shippingEta: string | null
    }
  | {
      status: 'pending'
      supplierName: null
      supplierSku: null
      unitPriceKopecks: null
      lineTotalKopecks: null
      shippingEta: null
    }
)

export interface Order {
  number: string
  paymentStatus: 'unpaid' | 'paid'
  processedCount: number
  totalCount: number
  currency: string
  totalKopecks: number
  payer: Payer
  invoice: Invoice
  items: readonly Item[]
  processingNote: string
}

function parseItem(item: typeof data.items[number]): Item {
  const { supplierName, supplierSku, unitPriceKopecks, lineTotalKopecks, shippingEta } = item
  if (item.status === 'matched' && supplierName && supplierSku &&
      unitPriceKopecks !== null && lineTotalKopecks === unitPriceKopecks * item.quantity) {
    return { ...item, status: 'matched', supplierName, supplierSku, unitPriceKopecks, lineTotalKopecks }
  }
  if (item.status === 'pending' && supplierName === null && supplierSku === null &&
      unitPriceKopecks === null && lineTotalKopecks === null && shippingEta === null) {
    return { ...item, status: 'pending', supplierName, supplierSku, unitPriceKopecks, lineTotalKopecks, shippingEta }
  }
  throw new Error(`Некорректные данные позиции №${item.id}`)
}

const items = data.items.map(parseItem)
const matched = items.filter(item => item.status === 'matched')
if (items.length !== data.totalCount || matched.length !== data.processedCount ||
    matched.reduce((sum, item) => sum + item.lineTotalKopecks, 0) !== data.totalKopecks) {
  throw new Error('Количество или сумма позиций не совпадает с итогом заявки')
}
if (data.paymentStatus !== 'unpaid' && data.paymentStatus !== 'paid') {
  throw new Error('Неизвестный статус оплаты')
}

export const order: Readonly<Order> = { ...data, paymentStatus: data.paymentStatus, items }
