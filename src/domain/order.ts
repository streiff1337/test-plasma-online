import type { Scenario } from './status'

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

export type PaymentStatus = 'unpaid' | 'paid'

export type Order = {
  number: string
  processedCount: number
  totalCount: number
  currency: string
  payer: Payer
  items: readonly Item[]
} & (
  | {
      scenario: 'received'
      paymentStatus: null
      totalKopecks: null
      invoice: null
    }
  | {
      scenario: Exclude<Scenario, 'received'>
      paymentStatus: PaymentStatus
      totalKopecks: number
      invoice: Invoice
    }
)
