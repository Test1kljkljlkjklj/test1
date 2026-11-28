export function refundS5(days: number, channel: string, extra: number): boolean {
  return days > 30 && channel === 'web' && extra > 0;
}
