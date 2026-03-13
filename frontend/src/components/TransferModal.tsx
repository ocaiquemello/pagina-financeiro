'use client';

import { useState } from 'react';
import { X } from 'lucide-react';
import api from '@/lib/api';

interface Props {
  isOpen: boolean;
  onClose: () => void;
  onSuccess: () => void;
}

export default function TransferModal({ isOpen, onClose, onSuccess }: Props) {
  const [formData, setFormData] = useState({ receiver_email: '', amount: '' });
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  if (!isOpen) return null;

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    setError('');

    try {
      await api.post('/wallet/transfer', {
        receiver_email: formData.receiver_email,
        amount: parseFloat(formData.amount),
      });
      onSuccess();
      onClose();
      setFormData({ receiver_email: '', amount: '' });
    } catch (err: any) {
      setError(err.response?.data?.error || err.response?.data?.message || 'Transfer failed');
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
        <h2 className="text-xl font-bold mb-6">Transferir Dinheiro</h2>
        
        <form onSubmit={handleSubmit} className="space-y-4">
          <div>
            <label className="block text-sm font-medium mb-1.5 opacity-80">E-mail do Destinatário</label>
            <input
              type="email"
              required
              className="input-field"
              placeholder="amigo@exemplo.com"
              value={formData.receiver_email}
              onChange={(e) => setFormData({ ...formData, receiver_email: e.target.value })}
            />
          </div>

          <div>
            <label className="block text-sm font-medium mb-1.5 opacity-80">Valor (R$)</label>
            <input
              type="number"
              step="0.01"
              required
              className="input-field"
              placeholder="0,00"
              value={formData.amount}
              onChange={(e) => setFormData({ ...formData, amount: e.target.value })}
            />
          </div>

          {error && <p className="text-red-400 text-sm">{error}</p>}

          <button
            type="submit"
            disabled={loading}
            className="btn-primary w-full disabled:opacity-50"
          >
            {loading ? 'Processando...' : 'Transferir Agora'}
          </button>
        </form>
      </div>
    </div>
  );
}
