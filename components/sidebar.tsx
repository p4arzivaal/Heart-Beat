"use client"

import { Heart, Activity, TrendingUp, FileText, LogOut } from "lucide-react"

interface SidebarProps {
  currentView: string
  onNavigate: (view: string) => void
  onLogout: () => void
  userData: any
}

export default function Sidebar({ currentView, onNavigate, onLogout, userData }: SidebarProps) {
  const menuItems = [
    { id: "home", label: "Dashboard", icon: Heart },
    { id: "realtime", label: "Real-time Monitor", icon: Activity },
    { id: "weekly", label: "Weekly Data", icon: TrendingUp },
    { id: "report", label: "Medical Report", icon: FileText },
  ]

  return (
    <aside className="w-64 bg-surface border-r border-border flex flex-col">
      {/* Header */}
      <div className="p-6 border-b border-border">
        <div className="flex items-center gap-3 mb-2">
          <Heart className="w-8 h-8 text-secondary" fill="currentColor" />
          <div>
            <h1 className="text-xl font-bold text-primary">Heart Beat</h1>
            <p className="text-xs text-text-secondary">Tracking Elektro</p>
          </div>
        </div>
      </div>

      {/* User Info */}
      <div className="p-4 mx-3 mt-4 bg-surface-light rounded-lg border border-border">
        <p className="text-xs text-text-secondary mb-1">User Profile</p>
        <p className="font-semibold text-text-primary">{userData?.nama || "N/A"}</p>
        <p className="text-xs text-text-secondary">
          {userData?.umur} years • {userData?.gender}
        </p>
      </div>

      {/* Navigation */}
      <nav className="flex-1 p-4 space-y-2 mt-6">
        {menuItems.map((item) => {
          const Icon = item.icon
          const isActive = currentView === item.id
          return (
            <button
              key={item.id}
              onClick={() => onNavigate(item.id)}
              className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 ${
                isActive
                  ? "bg-primary bg-opacity-20 text-primary border border-primary"
                  : "text-text-secondary hover:text-text-primary hover:bg-surface-light"
              }`}
            >
              <Icon className="w-5 h-5" />
              <span className="font-medium">{item.label}</span>
            </button>
          )
        })}
      </nav>

      {/* Footer */}
      <div className="p-4 border-t border-border">
        <button
          onClick={onLogout}
          className="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-text-secondary hover:text-secondary hover:bg-surface-light transition-all"
        >
          <LogOut className="w-5 h-5" />
          <span className="font-medium">Logout</span>
        </button>
      </div>
    </aside>
  )
}
