export function createMoneyFormatter(currency: string) {
  const formatter = new Intl.NumberFormat('ru-RU', {
    style: 'currency',
    currency,
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
  })
  return (kopecks: number) => formatter.format(kopecks / 100)
}
