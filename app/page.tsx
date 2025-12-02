"use client"

import { useState, useEffect } from "react"
import Sidebar from "@/components/sidebar"
import Dashboard from "@/components/dashboard"
import RealTimeMonitor from "@/components/realtime-monitor"
import WeeklyData from "@/components/weekly-data"
import MedicalReport from "@/components/medical-report"

type PageView = "home" | "realtime" | "weekly" | "report"

export default function Page() {
  const [currentView, setCurrentView] = useState<PageView>("home")
  const [userData, setUserData] = useState<any>(null)
  const [hasSubmittedProfile, setHasSubmittedProfile] = useState(false)

  useEffect(() => {
    // Check if user profile exists in localStorage
    const stored = localStorage.getItem("userProfile")
    if (stored) {
      setUserData(JSON.parse(stored))
      setHasSubmittedProfile(true)
    }
  }, [])

  const handleProfileSubmit = (data: any) => {
    localStorage.setItem("userProfile", JSON.stringify(data))
    setUserData(data)
    setHasSubmittedProfile(true)
  }

  const handleLogout = () => {
    localStorage.removeItem("userProfile")
    setUserData(null)
    setHasSubmittedProfile(false)
    setCurrentView("home")
  }

  return (
    <div className="flex min-h-screen bg-background">
      {hasSubmittedProfile && (
        <Sidebar currentView={currentView} onNavigate={setCurrentView} onLogout={handleLogout} userData={userData} />
      )}

      <main className="flex-1 overflow-auto">
        {!hasSubmittedProfile ? (
          <Dashboard onProfileSubmit={handleProfileSubmit} />
        ) : (
          <>
            {currentView === "home" && <Dashboard onProfileSubmit={handleProfileSubmit} />}
            {currentView === "realtime" && <RealTimeMonitor userData={userData} />}
            {currentView === "weekly" && <WeeklyData userData={userData} />}
            {currentView === "report" && <MedicalReport userData={userData} />}
          </>
        )}
      </main>
    </div>
  )
}
