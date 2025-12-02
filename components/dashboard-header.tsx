"use client"

import { Heart } from "lucide-react"

export default function DashboardHeader() {
  return (
    <header className="bg-gradient-to-r from-surface to-surface-light border-b border-border">
      <div className="px-8 py-6">
        <div className="flex items-center gap-4">
          <div className="p-3 bg-secondary bg-opacity-20 rounded-lg">
            <Heart className="w-8 h-8 text-secondary" fill="currentColor" />
          </div>
          <div>
            <h1 className="text-3xl font-bold text-text-primary">Heart Beat Tracking Elektro</h1>
            <p className="text-text-secondary text-sm mt-1">Real-time cardiovascular monitoring system</p>
          </div>
        </div>
      </div>
    </header>
  )
}
