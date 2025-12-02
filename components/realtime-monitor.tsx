"use client"

import { useState, useEffect } from "react"
import {
  LineChart,
  Line,
  AreaChart,
  Area,
  XAxis,
  YAxis,
  CartesianGrid,
  Tooltip,
  Legend,
  ResponsiveContainer,
} from "recharts"
import { Activity, Heart, Zap, Play, Square } from "lucide-react"
import StatsCard from "./stats-card"

interface RealTimeMonitorProps {
  userData: any
}

export default function RealTimeMonitor({ userData }: RealTimeMonitorProps) {
  const [isMonitoring, setIsMonitoring] = useState(false)
  const [bpmData, setBpmData] = useState<any[]>([])
  const [currentBPM, setCurrentBPM] = useState(0)
  const [avgBPM, setAvgBPM] = useState(0)
  const [predictedActivity, setPredictedActivity] = useState("Idle")
  const [startTime, setStartTime] = useState<number | null>(null)

  // Simulate real-time BPM data
  useEffect(() => {
    if (!isMonitoring) return

    if (startTime === null) {
      setStartTime(Date.now())
    }

    const interval = setInterval(() => {
      const newBPM = Math.floor(Math.random() * 40) + 60 // 60-100 BPM
      const timestamp = new Date().toLocaleTimeString()

      setBpmData((prev) => {
        const updated = [...prev, { time: timestamp, bpm: newBPM }]
        return updated.slice(-60) // Keep last 60 data points
      })

      setCurrentBPM(newBPM)

      // Calculate average
      setBpmData((prev) => {
        const avg = Math.round(prev.reduce((sum, item) => sum + item.bpm, 0) / prev.length)
        setAvgBPM(avg)

        // Predict activity
        if (avg >= 60 && avg <= 100) {
          setPredictedActivity("Menganggur (Rest)")
        } else if (avg > 100 && avg < 130) {
          setPredictedActivity("Aktivitas Ringan")
        } else if (avg >= 130 && avg <= 150) {
          setPredictedActivity("Kerja Berat")
        } else if (avg > 150) {
          setPredictedActivity("Intens")
        }

        return prev
      })
    }, 2000)

    return () => clearInterval(interval)
  }, [isMonitoring, startTime])

  const getActivityColor = () => {
    if (predictedActivity === "Menganggur (Rest)") return "text-rest"
    if (predictedActivity.includes("Ringan")) return "text-warning"
    if (predictedActivity.includes("Kerja Berat")) return "text-secondary"
    return "text-success"
  }

  // Calculate moving averages
  const calculateMovingAverage = (data: any[], period: number) => {
    return data.map((_, index) => {
      const start = Math.max(0, index - period + 1)
      const slice = data.slice(start, index + 1)
      const avg = slice.reduce((sum, item) => sum + item.bpm, 0) / slice.length
      return { ..._, ma: Math.round(avg) }
    })
  }

  const dataWithMA = calculateMovingAverage(bpmData, 5)

  return (
    <div className="min-h-screen bg-background">
      {/* Header */}
      <div className="bg-gradient-to-r from-surface to-surface-light border-b border-border p-8">
        <div className="flex items-center justify-between">
          <div>
            <h2 className="text-2xl font-bold text-text-primary flex items-center gap-2">
              <Activity className="w-6 h-6 text-primary" />
              Real-time Heart Rate Monitoring
            </h2>
            <p className="text-text-secondary text-sm mt-1">Live data from your pulse sensor</p>
          </div>
          <button
            onClick={() => setIsMonitoring(!isMonitoring)}
            className={`flex items-center gap-2 px-6 py-3 rounded-lg font-semibold transition-all ${
              isMonitoring
                ? "bg-secondary text-background hover:shadow-lg hover:shadow-secondary/30"
                : "bg-primary text-background hover:shadow-lg hover:shadow-primary/30"
            }`}
          >
            {isMonitoring ? (
              <>
                <Square className="w-5 h-5" />
                Stop Monitoring
              </>
            ) : (
              <>
                <Play className="w-5 h-5" />
                Start Monitoring
              </>
            )}
          </button>
        </div>
      </div>

      {/* Content */}
      <div className="p-8">
        <div className="max-w-7xl mx-auto">
          {/* Stats Row */}
          <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <StatsCard
              title="Current BPM"
              value={currentBPM}
              unit="bpm"
              icon={Heart}
              color="secondary"
              pulse={isMonitoring}
            />
            <StatsCard title="Average BPM" value={avgBPM} unit="bpm" icon={Activity} color="primary" />
            <StatsCard
              title="Activity Status"
              value={predictedActivity}
              icon={Zap}
              color={getActivityColor().replace("text-", "")}
            />
          </div>

          {/* Charts Row */}
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            {/* Heart Rate ECG */}
            <div className="bg-surface border border-border rounded-xl p-6">
              <h3 className="text-lg font-semibold text-text-primary mb-4 flex items-center gap-2">
                <Heart className="w-5 h-5 text-secondary" />
                Heart Rate ECG Graph
              </h3>
              {bpmData.length > 0 ? (
                <ResponsiveContainer width="100%" height={300}>
                  <LineChart data={bpmData}>
                    <CartesianGrid strokeDasharray="3 3" stroke="rgba(255,255,255,0.1)" />
                    <XAxis dataKey="time" stroke="#a8b3c8" style={{ fontSize: "12px" }} />
                    <YAxis stroke="#a8b3c8" style={{ fontSize: "12px" }} domain={[40, 180]} />
                    <Tooltip
                      contentStyle={{ backgroundColor: "#1a1f3a", border: "1px solid #2a3350", borderRadius: "8px" }}
                      labelStyle={{ color: "#e8eef7" }}
                    />
                    <Line
                      type="monotone"
                      dataKey="bpm"
                      stroke="#ff1493"
                      dot={false}
                      strokeWidth={2}
                      isAnimationActive={true}
                    />
                  </LineChart>
                </ResponsiveContainer>
              ) : (
                <div className="h-80 flex items-center justify-center text-text-secondary">
                  Press Start to begin monitoring
                </div>
              )}
            </div>

            {/* Moving Averages */}
            <div className="bg-surface border border-border rounded-xl p-6">
              <h3 className="text-lg font-semibold text-text-primary mb-4 flex items-center gap-2">
                <Activity className="w-5 h-5 text-primary" />
                Moving Averages Analysis
              </h3>
              {dataWithMA.length > 0 ? (
                <ResponsiveContainer width="100%" height={300}>
                  <AreaChart data={dataWithMA}>
                    <CartesianGrid strokeDasharray="3 3" stroke="rgba(255,255,255,0.1)" />
                    <XAxis dataKey="time" stroke="#a8b3c8" style={{ fontSize: "12px" }} />
                    <YAxis stroke="#a8b3c8" style={{ fontSize: "12px" }} domain={[40, 180]} />
                    <Tooltip
                      contentStyle={{ backgroundColor: "#1a1f3a", border: "1px solid #2a3350", borderRadius: "8px" }}
                      labelStyle={{ color: "#e8eef7" }}
                    />
                    <Legend wrapperStyle={{ paddingTop: "20px" }} />
                    <Area
                      type="monotone"
                      dataKey="bpm"
                      stroke="#a8b3c8"
                      fill="rgba(168, 179, 200, 0.1)"
                      name="Actual BPM"
                    />
                    <Area
                      type="monotone"
                      dataKey="ma"
                      stroke="#00d4ff"
                      fill="rgba(0, 212, 255, 0.15)"
                      name="Moving Avg"
                    />
                  </AreaChart>
                </ResponsiveContainer>
              ) : (
                <div className="h-80 flex items-center justify-center text-text-secondary">
                  Press Start to begin monitoring
                </div>
              )}
            </div>
          </div>

          {/* Data Summary */}
          {bpmData.length > 0 && (
            <div className="bg-surface border border-border rounded-xl p-6">
              <h3 className="text-lg font-semibold text-text-primary mb-4">Session Summary</h3>
              <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div className="bg-surface-light rounded-lg p-4">
                  <p className="text-text-secondary text-sm mb-1">Total Readings</p>
                  <p className="text-2xl font-bold text-primary">{bpmData.length}</p>
                </div>
                <div className="bg-surface-light rounded-lg p-4">
                  <p className="text-text-secondary text-sm mb-1">Max BPM</p>
                  <p className="text-2xl font-bold text-warning">{Math.max(...bpmData.map((d) => d.bpm))}</p>
                </div>
                <div className="bg-surface-light rounded-lg p-4">
                  <p className="text-text-secondary text-sm mb-1">Min BPM</p>
                  <p className="text-2xl font-bold text-success">{Math.min(...bpmData.map((d) => d.bpm))}</p>
                </div>
                <div className="bg-surface-light rounded-lg p-4">
                  <p className="text-text-secondary text-sm mb-1">Duration</p>
                  <p className="text-2xl font-bold text-primary">{Math.floor((bpmData.length * 2) / 60)}m</p>
                </div>
              </div>
            </div>
          )}
        </div>
      </div>
    </div>
  )
}
