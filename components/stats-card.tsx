import type { LucideIcon } from "lucide-react"

interface StatsCardProps {
  title: string
  value: string | number
  unit?: string
  icon: LucideIcon
  color: string
  pulse?: boolean
}

export default function StatsCard({ title, value, unit, icon: Icon, color, pulse }: StatsCardProps) {
  const colorMap: Record<string, string> = {
    primary: "from-primary to-primary-dark",
    secondary: "text-secondary",
    success: "text-success",
    warning: "text-warning",
  }

  return (
    <div
      className={`bg-surface border border-border rounded-xl p-6 ${pulse ? "ring-2 ring-secondary ring-opacity-30" : ""}`}
    >
      <div className="flex items-start justify-between mb-4">
        <div>
          <p className="text-text-secondary text-sm font-medium mb-1">{title}</p>
          <div className="flex items-baseline gap-1">
            <p
              className={`text-4xl font-bold ${color === "secondary" ? "text-secondary" : color === "primary" ? "text-primary" : color === "success" ? "text-success" : color === "warning" ? "text-warning" : "text-text-primary"}`}
            >
              {value}
            </p>
            {unit && <span className="text-text-secondary text-sm">{unit}</span>}
          </div>
        </div>
        <div
          className={`p-3 rounded-lg ${color === "secondary" ? "bg-secondary bg-opacity-20 text-secondary" : color === "primary" ? "bg-primary bg-opacity-20 text-primary" : color === "success" ? "bg-success bg-opacity-20 text-success" : color === "warning" ? "bg-warning bg-opacity-20 text-warning" : "bg-primary bg-opacity-20 text-primary"}`}
        >
          <Icon className="w-6 h-6" />
        </div>
      </div>
    </div>
  )
}
