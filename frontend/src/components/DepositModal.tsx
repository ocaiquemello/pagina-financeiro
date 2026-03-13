'use client';

import { useState } from 'react';
import { X } from 'lucide-react';
import api from '@/lib/api';

interface Props {
  isOpen: boolean;
  onClose: () => void;
  onSuccess: () => void;
}

export default function DepositModal({ isOpen, onClose, onSuccess }: Props) {
  const [amount, setAmount] = useState('');
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  if (!isOpen) return null;

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    setError('');

    try {
      await api.post('/wallet/deposit', { amount: parseFloat(amount) });
      onSuccess();
      onClose();
      setAmount('');
    } catch (err: any) {
      setError(err.response?.data?.message || 'Deposit failed');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm animate-in fade-in duration-200">
      <div className="glass-card w-full max-w-sm relative animate-in zoom-in duration-300">
        <button onClick={onClose} className="absolute right-4 top-4 text-white/40 hover:text-white">
          <X size={20} />
        </button>
        <h2 className="text-xl font-bold mb-6">Depositar Fundos</h2>
        
        <form onSubmit={handleSubmit} className="space-y-4">
          <div>
            <label className="block text-sm font-medium mb-1.5 opacity-80">Valor (R$)</label>
            <input
              type="number"
              step="0.01"
              required
              className="input-field"
              placeholder="0,00"
              value={amount}
              onChange={(e) => setAmount(e.target.value)}
            />
          </div>

          {error && <p className="text-red-400 text-sm">{error}</p>}

          <button
            type="submit"
            disabled={loading}
            className="btn-primary w-full disabled:opacity-50"
          >
            {loading ? 'Processando...' : 'Confirmar Depósito'}
          </button>
        </form>
      </div>
    </div>
  );
}
