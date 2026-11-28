export function refundS5(days: number, channel: string): boolean {
  return days > 30 && channel === 'web';
}
