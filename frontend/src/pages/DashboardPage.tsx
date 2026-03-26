import { useAuthStore } from '@/stores/authStore';
import { Users, BookOpen, GraduationCap, Calendar, DollarSign, LayoutDashboard } from 'lucide-react';

export default function DashboardPage() {
  const { user } = useAuthStore();

  const cards = [
    {
      title: 'Total Students',
      value: '245',
      icon: GraduationCap,
      color: 'bg-blue-50 text-blue-600',
    },
    {
      title: 'Total Teachers',
      value: '28',
      icon: Users,
      color: 'bg-green-50 text-green-600',
    },
    {
      title: 'Active Batches',
      value: '42',
      icon: BookOpen,
      color: 'bg-purple-50 text-purple-600',
    },
    {
      title: 'Today\'s Classes',
      value: '18',
      icon: Calendar,
      color: 'bg-orange-50 text-orange-600',
    },
  ];

  const getRoleLabel = (role: string) => {
    const labels: Record<string, string> = {
      admin: 'Administrator',
      staff: 'Staff',
      teacher: 'Teacher',
      student: 'Student',
      parent: 'Parent',
    };
    return labels[role] || role;
  };

  return (
    <div className="min-h-screen bg-surface">
      <header className="bg-white border-b border-border px-6 py-4">
        <div className="flex items-center justify-between">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 bg-primary rounded-xl flex items-center justify-center">
              <LayoutDashboard className="text-white" size={24} />
            </div>
            <div>
              <h1 className="text-xl font-bold text-primary">Dashboard</h1>
              <p className="text-sm text-gray-500">Welcome back!</p>
            </div>
          </div>
          <div className="flex items-center gap-4">
            <div className="text-right">
              <p className="font-medium text-primary">{user?.name}</p>
              <p className="text-sm text-gray-500">{getRoleLabel(user?.role || '')}</p>
            </div>
            <div className="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center">
              <span className="text-primary font-medium">
                {user?.name?.charAt(0).toUpperCase()}
              </span>
            </div>
          </div>
        </div>
      </header>

      <main className="p-6">
        <div className="bento-grid mb-8">
          {cards.map((card, index) => (
            <div
              key={index}
              className="glass rounded-2xl p-6 shadow-card hover:shadow-glass transition-shadow"
            >
              <div className="flex items-center justify-between">
                <div>
                  <p className="text-sm text-gray-500 mb-1">{card.title}</p>
                  <p className="text-3xl font-bold text-primary">{card.value}</p>
                </div>
                <div className={`w-12 h-12 rounded-xl ${card.color} flex items-center justify-center`}>
                  <card.icon size={24} />
                </div>
              </div>
            </div>
          ))}
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <div className="glass rounded-2xl p-6 shadow-card">
            <h2 className="text-lg font-semibold text-primary mb-4">Recent Activity</h2>
            <div className="space-y-4">
              {[1, 2, 3, 4].map((item) => (
                <div key={item} className="flex items-center gap-4 pb-4 border-b border-border last:border-0">
                  <div className="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center">
                    <DollarSign size={20} className="text-primary" />
                  </div>
                  <div className="flex-1">
                    <p className="text-sm font-medium text-primary">Payment received</p>
                    <p className="text-xs text-gray-500">Rs. 5,000 from John Doe</p>
                  </div>
                  <span className="text-xs text-gray-400">2 min ago</span>
                </div>
              ))}
            </div>
          </div>

          <div className="glass rounded-2xl p-6 shadow-card">
            <h2 className="text-lg font-semibold text-primary mb-4">Quick Actions</h2>
            <div className="grid grid-cols-2 gap-4">
              <button className="p-4 bg-surface rounded-xl border border-border hover:border-primary/30 transition-colors text-left">
                <Users size={24} className="text-primary mb-2" />
                <p className="font-medium text-sm">Add Student</p>
              </button>
              <button className="p-4 bg-surface rounded-xl border border-border hover:border-primary/30 transition-colors text-left">
                <BookOpen size={24} className="text-primary mb-2" />
                <p className="font-medium text-sm">Create Batch</p>
              </button>
              <button className="p-4 bg-surface rounded-xl border border-border hover:border-primary/30 transition-colors text-left">
                <Calendar size={24} className="text-primary mb-2" />
                <p className="font-medium text-sm">Schedule Class</p>
              </button>
              <button className="p-4 bg-surface rounded-xl border border-border hover:border-primary/30 transition-colors text-left">
                <DollarSign size={24} className="text-primary mb-2" />
                <p className="font-medium text-sm">Record Payment</p>
              </button>
            </div>
          </div>
        </div>
      </main>
    </div>
  );
}