export type OrderStatus = 'pending' | 'paid' | 'shipped' | 'cancelled';

export interface Order {
  id: number;
  customer: string;
  total: number;
  status: OrderStatus;
}
