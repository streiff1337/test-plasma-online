import type { Item } from './order'

export type SortField = 'quantity' | 'unitPriceKopecks' | 'lineTotalKopecks'
export type ItemSort = { field: SortField; direction: 'ascending' | 'descending' }

export function nextSort(current: ItemSort | null, field: SortField): ItemSort | null {
  if (current?.field !== field) return { field, direction: 'descending' }
  if (current.direction === 'descending') return { field, direction: 'ascending' }
  return null
}

export function sortItems(items: readonly Item[], sort: ItemSort | null) {
  if (!sort) return items

  const { field, direction } = sort
  return [...items].sort((a, b) => {
    const left = a[field]
    const right = b[field]
    if (left === right) return 0
    if (left === null) return 1
    if (right === null) return -1
    return direction === 'ascending' ? left - right : right - left
  })
}
