import { refundS5 } from './pricing';

export function pay(): boolean {
  return refundS5(31, 'web', 1);
}
