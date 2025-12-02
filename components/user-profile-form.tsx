"use client"

import type React from "react"

import { useState } from "react"
import { Heart, AlertCircle } from "lucide-react"

interface UserProfileFormProps {
  onSubmit: (data: any) => void
}

interface FormErrors {
  nama?: string
  umur?: string
  pekerjaan?: string
}

export default function UserProfileForm({ onSubmit }: UserProfileFormProps) {
  const [formData, setFormData] = useState({
    nama: "",
    gender: "Laki-laki",
    umur: "",
    pekerjaan: "",
  })

  const [errors, setErrors] = useState<FormErrors>({})
  const [isSubmitting, setIsSubmitting] = useState(false)
  const [submitSuccess, setSubmitSuccess] = useState(false)

  const validateForm = (): boolean => {
    const newErrors: FormErrors = {}

    // Validate name
    if (!formData.nama.trim()) {
      newErrors.nama = "Full name is required"
    } else if (formData.nama.trim().length < 3) {
      newErrors.nama = "Name must be at least 3 characters long"
    }

    // Validate age
    if (!formData.umur) {
      newErrors.umur = "Age is required"
    } else {
      const age = Number.parseInt(formData.umur)
      if (isNaN(age) || age < 18 || age > 120) {
        newErrors.umur = "Age must be between 18 and 120 years"
      }
    }

    // Validate occupation
    if (!formData.pekerjaan.trim()) {
      newErrors.pekerjaan = "Occupation is required"
    } else if (formData.pekerjaan.trim().length < 2) {
      newErrors.pekerjaan = "Occupation must be at least 2 characters long"
    }

    setErrors(newErrors)
    return Object.keys(newErrors).length === 0
  }

  const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement>) => {
    const { name, value } = e.target
    setFormData((prev) => ({
      ...prev,
      [name]: value,
    }))
    if (errors[name as keyof FormErrors]) {
      setErrors((prev) => ({
        ...prev,
        [name]: undefined,
      }))
    }
  }

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()

    if (!validateForm()) {
      return
    }

    setIsSubmitting(true)
    try {
      // Simulate submission delay
      await new Promise((resolve) => setTimeout(resolve, 500))
      onSubmit(formData)
      setSubmitSuccess(true)
    } catch (error) {
      console.error("Error submitting form:", error)
    } finally {
      setIsSubmitting(false)
    }
  }

  return (
    <div className="min-h-screen bg-gradient-to-br from-background via-surface to-background flex items-center justify-center p-4">
      <div className="w-full max-w-md">
        {/* Logo Section */}
        <div className="text-center mb-8">
          <div className="inline-flex items-center justify-center w-16 h-16 rounded-full bg-secondary bg-opacity-20 mb-4">
            <Heart className="w-8 h-8 text-secondary animate-pulse" fill="currentColor" />
          </div>
          <h1 className="text-3xl font-bold text-text-primary mb-2">Heart Beat Tracking</h1>
          <p className="text-text-secondary">Elektro - Real-time Monitoring</p>
        </div>

        {/* Form Card */}
        <form onSubmit={handleSubmit} className="bg-surface border border-border rounded-xl shadow-lg p-8 space-y-5">
          <h2 className="text-xl font-semibold text-text-primary mb-6">Create Your Profile</h2>

          {/* Nama */}
          <div>
            <label className="block text-sm font-medium text-text-primary mb-2">Full Name</label>
            <input
              type="text"
              name="nama"
              value={formData.nama}
              onChange={handleChange}
              placeholder="Enter your full name"
              className={`w-full px-4 py-2 bg-surface-light border rounded-lg text-text-primary placeholder-text-secondary focus:outline-none focus:ring-2 transition ${
                errors.nama
                  ? "border-secondary focus:border-secondary focus:ring-secondary"
                  : "border-border focus:border-primary focus:ring-primary"
              } focus:ring-opacity-20`}
              disabled={isSubmitting}
            />
            {errors.nama && (
              <div className="flex items-center gap-2 mt-2 text-secondary text-sm">
                <AlertCircle className="w-4 h-4" />
                <span>{errors.nama}</span>
              </div>
            )}
          </div>

          {/* Gender */}
          <div>
            <label className="block text-sm font-medium text-text-primary mb-2">Gender</label>
            <select
              name="gender"
              value={formData.gender}
              onChange={handleChange}
              className="w-full px-4 py-2 bg-surface-light border border-border rounded-lg text-text-primary focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary focus:ring-opacity-20 transition"
              disabled={isSubmitting}
            >
              <option value="Laki-laki">Male</option>
              <option value="Perempuan">Female</option>
            </select>
          </div>

          {/* Age */}
          <div>
            <label className="block text-sm font-medium text-text-primary mb-2">Age (Years)</label>
            <input
              type="number"
              name="umur"
              value={formData.umur}
              onChange={handleChange}
              placeholder="Enter your age"
              className={`w-full px-4 py-2 bg-surface-light border rounded-lg text-text-primary placeholder-text-secondary focus:outline-none focus:ring-2 transition ${
                errors.umur
                  ? "border-secondary focus:border-secondary focus:ring-secondary"
                  : "border-border focus:border-primary focus:ring-primary"
              } focus:ring-opacity-20`}
              disabled={isSubmitting}
              min="18"
              max="120"
            />
            {errors.umur && (
              <div className="flex items-center gap-2 mt-2 text-secondary text-sm">
                <AlertCircle className="w-4 h-4" />
                <span>{errors.umur}</span>
              </div>
            )}
          </div>

          {/* Occupation */}
          <div>
            <label className="block text-sm font-medium text-text-primary mb-2">Occupation</label>
            <input
              type="text"
              name="pekerjaan"
              value={formData.pekerjaan}
              onChange={handleChange}
              placeholder="Enter your occupation"
              className={`w-full px-4 py-2 bg-surface-light border rounded-lg text-text-primary placeholder-text-secondary focus:outline-none focus:ring-2 transition ${
                errors.pekerjaan
                  ? "border-secondary focus:border-secondary focus:ring-secondary"
                  : "border-border focus:border-primary focus:ring-primary"
              } focus:ring-opacity-20`}
              disabled={isSubmitting}
            />
            {errors.pekerjaan && (
              <div className="flex items-center gap-2 mt-2 text-secondary text-sm">
                <AlertCircle className="w-4 h-4" />
                <span>{errors.pekerjaan}</span>
              </div>
            )}
          </div>

          {/* Submit Button */}
          <button
            type="submit"
            disabled={isSubmitting || submitSuccess}
            className={`w-full py-3 px-4 font-semibold rounded-lg transition-all duration-200 mt-6 ${
              isSubmitting || submitSuccess
                ? "bg-primary bg-opacity-50 cursor-not-allowed"
                : "bg-gradient-to-r from-primary to-primary-dark text-background hover:shadow-lg hover:shadow-primary/30"
            }`}
          >
            {isSubmitting ? "Processing..." : submitSuccess ? "Profile Created!" : "Start Monitoring"}
          </button>

          {/* Info Text */}
          <p className="text-xs text-text-secondary text-center mt-4">
            Your data will be used to track and analyze your heart rate patterns for health monitoring purposes.
          </p>
        </form>
      </div>
    </div>
  )
}
