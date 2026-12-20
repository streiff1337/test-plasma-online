import type { Order } from '../domain/order'
import { stages, type Scenario } from '../domain/status'

function csrfToken() {
  const cookie = document.cookie.split('; ').find(value => value.startsWith('XSRF-TOKEN='))
  return cookie ? decodeURIComponent(cookie.slice('XSRF-TOKEN='.length)) : ''
}

async function request(path: string, options: RequestInit = {}): Promise<Order> {
  const response = await fetch(path, {
    ...options,
    headers: { Accept: 'application/json', ...options.headers },
  })

  if (!response.ok) throw new Error(`HTTP ${response.status}`)

  const { data } = await response.json()
  if (!stages.some(stage => stage.id === data?.scenario) || !Array.isArray(data.items)) {
    throw new Error('Некорректный ответ сервера')
  }
  return data
}

export function loadOrder() {
  return request('/api/orders/853933')
}

export function changeScenario(scenario: Scenario) {
  return request('/api/demo/scenario', {
    method: 'PATCH',
    headers: { 'Content-Type': 'application/json', 'X-XSRF-TOKEN': csrfToken() },
    body: JSON.stringify({ scenario }),
  })
}
