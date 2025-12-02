"use client"

import { useState, useEffect } from "react"
import {
  BarChart,
  Bar,
  LineChart,
  Line,
  XAxis,
  YAxis,
  CartesianGrid,
  Tooltip,
  Legend,
  ResponsiveContainer,
  Cell,
} from "recharts"
import { Calendar, TrendingUp, AlertCircle } from "lucide-react"

interface WeeklyDataProps {
  userData: any
}

export default function WeeklyData({ userData }: WeeklyDataProps) {
  const [weeklyData, setWeeklyData] = useState<any[]>([])

  useEffect(() => {
    // Generate mock weekly data
    const days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"]
    const data = days.map((day) => ({
      day,
      avgBPM: Math.floor(Math.random() * 50) + 70,
      maxBPM: Math.floor(Math.random() * 30) + 110,
      minBPM: Math.floor(Math.random() * 20) + 50,
      activity: ["Rest", "Light", "Moderate", "Intense"][Math.floor(Math.random() * 4)],
    }))
    setWeeklyData(data)
  }, [])

  const getBarColor = (value: number) => {
    if (value < 75) return "#00ff88"
    if (value < 90) return "#00d4ff"
    if (value < 105) return "#ffaa00"
    return "#ff1493"
  }

  const calculateStats = () => {
    if (weeklyData.length === 0) return null
    const avgBPMs = weeklyData.map((d) => d.avgBPM)
    return {
      avgWeek: Math.round(avgBPMs.reduce((a, b) => a + b) / avgBPMs.length),
      maxWeek: Math.max(...avgBPMs),
      minWeek: Math.min(...avgBPMs),
    }
  }

  const stats = calculateStats()

  return (
    <div className="min-h-screen bg-background">
      {/* Header */}
      <div className="bg-gradient-to-r from-surface to-surface-light border-b border-border p-8">
        <div className="flex items-center justify-between">
          <div>
            <h2 className="text-2xl font-bold text-text-primary flex items-center gap-2">
              <Calendar className="w-6 h-6 text-primary" />
              Weekly Heart Rate Analysis
            </h2>
            <p className="text-text-secondary text-sm mt-1">7-day tracking overview</p>
          </div>
        </div>
      </div>

      {/* Content */}
      <div className="p-8">
        <div className="max-w-7xl mx-auto">
          {/* Stats Summary */}
          {stats && (
            <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
              <div className="bg-surface border border-border rounded-xl p-6">
                <p className="text-text-secondary text-sm mb-2">Weekly Average</p>
                <p className="text-4xl font-bold text-primary">{stats.avgWeek}</p>
                <p className="text-xs text-text-secondary mt-2">BPM</p>
              </div>
              <div className="bg-surface border border-border rounded-xl p-6">
                <p className="text-text-secondary text-sm mb-2">Weekly High</p>
                <p className="text-4xl font-bold text-warning">{stats.maxWeek}</p>
                <p className="text-xs text-text-secondary mt-2">BPM</p>
              </div>
              <div className="bg-surface border border-border rounded-xl p-6">
                <p className="text-text-secondary text-sm mb-2">Weekly Low</p>
                <p className="text-4xl font-bold text-success">{stats.minWeek}</p>
                <p className="text-xs text-text-secondary mt-2">BPM</p>
              </div>
            </div>
          )}

          {/* Charts */}
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            {/* Average BPM by Day */}
            <div className="bg-surface border border-border rounded-xl p-6">
              <h3 className="text-lg font-semibold text-text-primary mb-4">Average BPM by Day</h3>
              <ResponsiveContainer width="100%" height={300}>
                <BarChart data={weeklyData}>
                  <CartesianGrid strokeDasharray="3 3" stroke="rgba(255,255,255,0.1)" />
                  <XAxis dataKey="day" stroke="#a8b3c8" style={{ fontSize: "12px" }} />
                  <YAxis stroke="#a8b3c8" style={{ fontSize: "12px" }} />
                  <Tooltip
                    contentStyle={{ backgroundColor: "#1a1f3a", border: "1px solid #2a3350", borderRadius: "8px" }}
                    labelStyle={{ color: "#e8eef7" }}
                  />
                  <Bar dataKey="avgBPM" name="Avg BPM" radius={[8, 8, 0, 0]}>
                    {weeklyData.map((entry, index) => (
                      <Cell key={`cell-${index}`} fill={getBarColor(entry.avgBPM)} />
                    ))}
                  </Bar>
                </BarChart>
              </ResponsiveContainer>
            </div>

            {/* BPM Range */}
            <div className="bg-surface border border-border rounded-xl p-6">
              <h3 className="text-lg font-semibold text-text-primary mb-4">BPM Range (Min-Max)</h3>
              <ResponsiveContainer width="100%" height={300}>
                <LineChart data={weeklyData}>
                  <CartesianGrid strokeDasharray="3 3" stroke="rgba(255,255,255,0.1)" />
                  <XAxis dataKey="day" stroke="#a8b3c8" style={{ fontSize: "12px" }} />
                  <YAxis stroke="#a8b3c8" style={{ fontSize: "12px" }} />
                  <Tooltip
                    contentStyle={{ backgroundColor: "#1a1f3a", border: "1px solid #2a3350", borderRadius: "8px" }}
                    labelStyle={{ color: "#e8eef7" }}
                  />
                  <Legend wrapperStyle={{ paddingTop: "20px" }} />
                  <Line type="monotone" dataKey="maxBPM" stroke="#ff1493" name="Max BPM" strokeWidth={2} />
                  <Line type="monotone" dataKey="minBPM" stroke="#00ff88" name="Min BPM" strokeWidth={2} />
                </LineChart>
              </ResponsiveContainer>
            </div>
          </div>

          {/* Weekly Summary Table */}
          <div className="bg-surface border border-border rounded-xl p-6 mb-8">
            <h3 className="text-lg font-semibold text-text-primary mb-4 flex items-center gap-2">
              <TrendingUp className="w-5 h-5 text-primary" />
              Weekly Summary
            </h3>
            <div className="overflow-x-auto">
              <table className="w-full">
                <thead>
                  <tr className="border-b border-border">
                    <th className="text-left py-3 px-4 text-text-secondary font-medium">Day</th>
                    <th className="text-left py-3 px-4 text-text-secondary font-medium">Avg BPM</th>
                    <th className="text-left py-3 px-4 text-text-secondary font-medium">Min BPM</th>
                    <th className="text-left py-3 px-4 text-text-secondary font-medium">Max BPM</th>
                    <th className="text-left py-3 px-4 text-text-secondary font-medium">Activity</th>
                  </tr>
                </thead>
                <tbody>
                  {weeklyData.map((day, idx) => (
                    <tr key={idx} className="border-b border-border hover:bg-surface-light transition">
                      <td className="py-3 px-4 text-text-primary font-medium">{day.day}</td>
                      <td className="py-3 px-4 text-primary font-semibold">{day.avgBPM}</td>
                      <td className="py-3 px-4 text-success">{day.minBPM}</td>
                      <td className="py-3 px-4 text-warning">{day.maxBPM}</td>
                      <td className="py-3 px-4">
                        <span
                          className={`px-3 py-1 rounded-full text-xs font-medium ${
                            day.activity === "Rest"
                              ? "bg-rest bg-opacity-20 text-rest"
                              : day.activity === "Light"
                                ? "bg-warning bg-opacity-20 text-warning"
                                : day.activity === "Moderate"
                                  ? "bg-primary bg-opacity-20 text-primary"
                                  : "bg-secondary bg-opacity-20 text-secondary"
                          }`}
                        >
                          {day.activity}
                        </span>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>

          {/* Health Insights */}
          <div className="bg-surface border border-border rounded-xl p-6">
            <h3 className="text-lg font-semibold text-text-primary mb-4">Weekly Insights</h3>
            <div className="space-y-3">
              <div className="flex gap-3 p-3 bg-surface-light rounded-lg border border-border">
                <div className="w-2 h-2 rounded-full bg-success mt-1.5 flex-shrink-0"></div>
                <div>
                  <p className="text-text-primary text-sm font-medium">Consistent Resting Heart Rate</p>
                  <p className="text-text-secondary text-xs">Your resting BPM remains stable throughout the week</p>
                </div>
              </div>
              <div className="flex gap-3 p-3 bg-surface-light rounded-lg border border-border">
                <div className="w-2 h-2 rounded-full bg-primary mt-1.5 flex-shrink-0"></div>
                <div>
                  <p className="text-text-primary text-sm font-medium">Activity Variability</p>
                  <p className="text-text-secondary text-xs">
                    Activity levels vary based on your daily routine and workload
                  </p>
                </div>
              </div>
              <div className="flex gap-3 p-3 bg-surface-light rounded-lg border border-border">
                <AlertCircle className="w-4 h-4 text-warning mt-0.5 flex-shrink-0" />
                <div>
                  <p className="text-text-primary text-sm font-medium">Recommendation</p>
                  <p className="text-text-secondary text-xs">
                    Maintain regular monitoring and exercise for optimal cardiovascular health
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}
