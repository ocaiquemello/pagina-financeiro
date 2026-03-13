'use client';

import { useRouter } from 'next/navigation';
import { Wallet, LogOut, User } from 'lucide-react';
import Link from 'next/link';

export default function Navbar({ userName }: { userName: string }) {
  const router = useRouter();

  const handleLogout = () => {
    localStorage.removeItem('auth_token');
    router.push('/login');
  };

  return (
    <nav className="border-b border-white/10 bg-black/20 backdrop-blur-md sticky top-0 z-50">
      <div className="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
        <Link href="/dashboard" className="flex items-center gap-2">
          <div className="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
            <Wallet className="text-white" size={18} />
          </div>
          <span className="font-bold text-xl tracking-tight">FinanceFlow</span>
        </Link>

        <div className="flex items-center gap-6">
          <div className="flex items-center gap-2 text-sm text-white/70">
            <User size={16} />
            <span>{userName}</span>
          </div>
          <button
            onClick={handleLogout}
            className="flex items-center gap-2 text-sm text-red-400 hover:text-red-300 transition-colors"
          >
            <LogOut size={16} />
            <span>Sair</span>
          </button>
        </div>
      </div>
    </nav>
  );
}
