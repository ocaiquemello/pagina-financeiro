'use client';

import { useEffect, useState, useCallback } from 'react';
import { useRouter } from 'next/navigation';
import Navbar from '@/components/Navbar';
import DepositModal from '@/components/DepositModal';
import TransferModal from '@/components/TransferModal';
import api from '@/lib/api';
import { Transaction, User } from '@/lib/types';
import { 
  ArrowUpRight, 
  ArrowDownLeft, 
  RotateCcw, 
  Clock, 
  PlusCircle, 
  Send,
  History,
  Wallet
} from 'lucide-react';
import { clsx } from 'clsx';

export default function Dashboard() {
  const router = useRouter();
  const [user, setUser] = useState<User | null>(null);
  const [transactions, setTransactions] = useState<Transaction[]>([]);
  const [isLoading, setIsLoading] = useState(true);
  const [showDeposit, setShowDeposit] = useState(false);
  const [showTransfer, setShowTransfer] = useState(false);

  const fetchData = useCallback(async () => {
    try {
      const [userRes, transRes] = await Promise.all([
        api.get('/user'),
        api.get('/wallet/transactions'),
      ]);
      setUser(userRes.data.data);
      setTransactions(transRes.data.data || []);
    } catch (err) {
      router.push('/login');
    } finally {
      setIsLoading(false);
    }
  }, [router]);

  useEffect(() => {
    fetchData();
  }, [fetchData]);

  const handleReverse = async (id: number) => {
    if (!confirm('Are you sure you want to reverse this transaction?')) return;
    try {
      await api.post(`/wallet/reverse/${id}`);
      fetchData();
    } catch (err: any) {
      alert(err.response?.data?.error || 'Reversal failed');
    }
  };

  if (isLoading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
      </div>
    );
  }

  return (
    <div className="min-h-screen">
      <Navbar userName={user?.name || ''} />
      
      <main className="max-w-7xl mx-auto px-4 py-12">
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
          
          {/* Main Content */}
          <div className="lg:col-span-2 space-y-8">
            
            {/* Balance Card */}
            <div className="glass-card relative overflow-hidden group">
              <div className="absolute top-0 right-0 p-8 opacity-5 group-hover:opacity-10 transition-opacity">
                <Wallet size={120} />
              </div>
              <h2 className="text-white/60 text-sm font-medium mb-2">Saldo Disponível</h2>
              <div className="flex items-baseline gap-2">
                <span className="text-4xl font-bold tracking-tight">R$</span>
                <span className="text-6xl font-bold tracking-tight">
                  {(user?.balance || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}
                </span>
              </div>
              
              <div className="flex gap-4 mt-12">
                <button 
                  onClick={() => setShowDeposit(true)}
                  className="btn-primary flex-1 flex items-center justify-center gap-2"
                >
                  <PlusCircle size={20} />
                  Depositar
                </button>
                <button 
                  onClick={() => setShowTransfer(true)}
                  className="btn-secondary flex-1 flex items-center justify-center gap-2"
                >
                  <Send size={20} />
                  Transferir
                </button>
              </div>
            </div>

            {/* Transaction History */}
            <div className="glass-card !p-0 overflow-hidden">
              <div className="p-6 border-b border-white/10 flex items-center justify-between">
                <div className="flex items-center gap-2">
                  <History size={20} className="text-blue-400" />
                  <h3 className="font-semibold text-lg">Histórico de Transações</h3>
                </div>
              </div>

              <div className="overflow-x-auto">
                <table className="w-full text-left">
                  <thead className="bg-white/5 text-sm">
                    <tr>
                      <th className="px-6 py-4 font-medium opacity-60">Tipo</th>
                      <th className="px-6 py-4 font-medium opacity-60">Status</th>
                      <th className="px-6 py-4 font-medium opacity-60">Valor</th>
                      <th className="px-6 py-4 font-medium opacity-60 text-right">Ações</th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-white/5">
                    {transactions.map((t) => (
                      <tr key={t.id} className="hover:bg-white/[0.02] transition-colors">
                        <td className="px-6 py-4">
                          <div className="flex items-center gap-3">
                            <div className={clsx(
                              "w-10 h-10 rounded-full flex items-center justify-center",
                              t.type === 'transfer' ? "bg-orange-500/10 text-orange-400" : 
                              t.type === 'deposit' ? "bg-green-500/10 text-green-400" :
                              "bg-purple-500/10 text-purple-400"
                            )}>
                              {t.type === 'transfer' ? <ArrowUpRight size={18} /> : 
                               t.type === 'deposit' ? <ArrowDownLeft size={18} /> : 
                               <RotateCcw size={18} />}
                            </div>
                            <div>
                              <p className="font-medium capitalize">
                                {t.type === 'deposit' ? 'Depósito' : t.type === 'transfer' ? 'Transferência' : 'Estorno'}
                              </p>
                              <p className="text-xs opacity-50 flex items-center gap-1">
                                <Clock size={12} />
                                {new Date(t.created_at).toLocaleDateString('pt-BR')}
                              </p>
                            </div>
                          </div>
                        </td>
                        <td className="px-6 py-4">
                          <span className={clsx(
                            "status-badge",
                            t.status === 'completed' ? "bg-green-500/20 text-green-400" : "bg-red-500/20 text-red-400"
                          )}>
                            {t.status === 'completed' ? 'concluído' : 'estornado'}
                          </span>
                        </td>
                        <td className="px-6 py-4 font-semibold">
                          {t.type === 'transfer' ? '-' : '+'}R${(t.amount || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}
                        </td>
                        <td className="px-6 py-4 text-right">
                          {t.status === 'completed' && t.type !== 'reversal' && (
                            <button
                              onClick={() => handleReverse(t.id)}
                              className="text-xs font-medium text-white/40 hover:text-red-400 transition-colors flex items-center gap-1 ml-auto"
                            >
                              <RotateCcw size={14} />
                              Estornar
                            </button>
                          )}
                        </td>
                      </tr>
                    ))}
                    {transactions.length === 0 && (
                      <tr>
                        <td colSpan={4} className="px-6 py-12 text-center opacity-40">
                          Nenhuma transação encontrada
                        </td>
                      </tr>
                    )}
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          {/* Sidebar / Profile details */}
          <div className="space-y-6">
            <div className="glass-card">
              <h3 className="font-semibold mb-4 flex items-center gap-2">
                <div className="w-1.5 h-1.5 bg-blue-500 rounded-full shadow-[0_0_8px_rgba(59,130,246,0.5)]"></div>
                Segurança da Conta
              </h3>
              <p className="text-sm text-white/60 mb-6">
                Suas transações são protegidas por criptografia de nível bancário.
              </p>
              <div className="space-y-3">
                <div className="flex items-center justify-between text-xs py-2 border-b border-white/5">
                  <span className="opacity-50">E-mail</span>
                  <span>{user?.email}</span>
                </div>
                <div className="flex items-center justify-between text-xs py-2 border-b border-white/5">
                  <span className="opacity-50">Status</span>
                  <span className="text-green-400">Verificado</span>
                </div>
              </div>
            </div>
          </div>

        </div>
      </main>

      <DepositModal 
        isOpen={showDeposit} 
        onClose={() => setShowDeposit(false)} 
        onSuccess={fetchData} 
      />
      <TransferModal 
        isOpen={showTransfer} 
        onClose={() => setShowTransfer(false)} 
        onSuccess={fetchData} 
      />
    </div>
  );
}
