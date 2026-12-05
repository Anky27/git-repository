import { Order } from './types';

export function formatTotal(order: Order): string {
  return `$${order.total.toFixed(2)}`;
}

export function filterByStatus(orders: Order[], status: Order['status']): Order[] {
  return orders.filter((order) => order.status === status);
}

export function totalRevenue(orders: Order[]): number {
  return orders.reduce((sum, order) => sum + order.total, 0);
}
