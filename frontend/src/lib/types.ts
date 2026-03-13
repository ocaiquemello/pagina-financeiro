export type TransactionType = 'deposit' | 'transfer' | 'reversal';
export type TransactionStatus = 'completed' | 'reversed';

export interface Transaction {
  id: number;
  user_id: number;
  receiver_id: number | null;
  type: TransactionType;
  amount: number;
  status: TransactionStatus;
  created_at: string;
  receiver?: { name: string; email: string };
  user?: { name: string; email: string };
}

export interface User {
  id: number;
  name: string;
  email: string;
  balance: number;
}
