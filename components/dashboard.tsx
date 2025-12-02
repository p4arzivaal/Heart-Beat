"use client"

import { useState } from "react"
import UserProfileForm from "./user-profile-form"
import DashboardHeader from "./dashboard-header"

interface DashboardProps {
  onProfileSubmit: (data: any) => void
}

export default function Dashboard({ onProfileSubmit }: DashboardProps) {
  const [showForm, setShowForm] = useState(true)

  if (showForm) {
    return (
      <UserProfileForm
        onSubmit={(data) => {
          onProfileSubmit(data)
          setShowForm(false)
        }}
      />
    )
  }

  return (
    <div className="min-h-screen bg-background">
      <DashboardHeader />
      <div className="p-8">
        <div className="max-w-6xl mx-auto">
          <h2 className="text-2xl font-bold text-text-primary mb-4">Welcome Back</h2>
          <p className="text-text-secondary">
            Select an option from the sidebar to continue monitoring your heart rate.
          </p>
        </div>
      </div>
    </div>
  )
}
