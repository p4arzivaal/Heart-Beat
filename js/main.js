/**
 * Heart Beat Tracker - Main JavaScript Logic
 */

const API_BASE = "api"; 
const POLL_INTERVAL = 2000; 
let pollingInterval = null;
let timerInterval = null;

// --- 1. SYSTEM INITIALIZATION ---
document.addEventListener("DOMContentLoaded", () => {
    // Cek status monitoring saat halaman dimuat
    checkSystemStatus();
    
    // Jalankan timer jika sesi tersimpan di browser
    if (localStorage.getItem("isMonitoring") === "true") {
        startTimerUI();
        startPolling();
        updateButtonState(true);
    }
});

// --- 2. MONITORING CONTROL (START/STOP) ---
async function toggleMonitoring() {
    const isRunning = localStorage.getItem("isMonitoring") === "true";
    const action = isRunning ? "stop" : "start";

    try {
        // Kirim perintah ke Server
        const response = await fetch(`${API_BASE}/status.php`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ action: action })
        });
        
        if (response.ok) {
            if (action === "start") {
                // MULAI
                localStorage.setItem("isMonitoring", "true");
                localStorage.setItem("sessionStartTime", Date.now()); // Simpan waktu mulai
                startTimerUI();
                startPolling();
                updateButtonState(true);
                // Redirect ke realtime jika tombol ditekan (opsional)
                // window.location.href = "dashboard.php?page=realtime";
            } else {
                // BERHENTI
                stopMonitoringLocal();
            }
        }
    } catch (e) {
        alert("Gagal menghubungi server");
    }
}

function stopMonitoringLocal() {
    localStorage.removeItem("isMonitoring");
    localStorage.removeItem("sessionStartTime");
    clearInterval(pollingInterval);
    clearInterval(timerInterval);
    updateButtonState(false);
    
    // Reset Timer Display
    const timerEls = ["session-duration", "global-timer"];
    timerEls.forEach(id => {
        if(document.getElementById(id)) document.getElementById(id).textContent = "00:00:00";
    });
}

// --- 3. UI UPDATES ---
function updateButtonState(isRunning) {
    const btn = document.getElementById("btn-monitor-action");
    if (btn) {
        if (isRunning) {
            btn.innerHTML = "⏹️ Stop Monitoring";
            btn.className = "btn btn-danger"; // Merah
            btn.style.backgroundColor = "#ef4444";
        } else {
            btn.innerHTML = "▶️ Mulai Monitoring";
            btn.className = "btn btn-primary"; // Biru
            btn.style.backgroundColor = "";
        }
    }
}

// --- 4. TIMER LOGIC (PERSISTENT) ---
function startTimerUI() {
    if (timerInterval) clearInterval(timerInterval);
    
    timerInterval = setInterval(() => {
        const startTime = parseInt(localStorage.getItem("sessionStartTime"));
        if (!startTime) return;

        const now = Date.now();
        const diff = Math.floor((now - startTime) / 1000);
        
        const h = String(Math.floor(diff / 3600)).padStart(2, '0');
        const m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
        const s = String(diff % 60).padStart(2, '0');
        const timeString = `${h}:${m}:${s}`;

        // Update timer di Home Page
        if (document.getElementById("global-timer")) {
            document.getElementById("global-timer").textContent = timeString;
        }
        // Update timer di Realtime Page
        if (document.getElementById("session-duration")) {
            document.getElementById("session-duration").textContent = timeString;
        }
    }, 1000);
}

// --- 5. DATA POLLING ---
function startPolling() {
    if (pollingInterval) clearInterval(pollingInterval);
    fetchRealtimeData(); // First run
    pollingInterval = setInterval(fetchRealtimeData, POLL_INTERVAL);
}

async function fetchRealtimeData() {
    // Hanya fetch jika monitoring aktif
    if (localStorage.getItem("isMonitoring") !== "true") return;

    try {
        const response = await fetch(`${API_BASE}/get-realtime-data.php`);
        const result = await response.json();
        if (result.success && result.data) {
            updateDashboardData(result.data);
        }
    } catch (error) {
        console.error("Polling error", error);
    }
}

function updateDashboardData(data) {
    // A. Update Halaman REALTIME MONITOR
    if (document.getElementById("current-bpm")) {
        document.getElementById("current-bpm").innerText = data.current_bpm;
        // ... (Logika update grafik dan stats realtime yang lama tetap di sini) ...
        updateRealtimeUI(data); // Panggil fungsi lama Anda di sini
    }

    // B. Update Halaman HOME (Fitur Baru)
    if (document.getElementById("home-bpm")) {
        document.getElementById("home-bpm").innerText = data.current_bpm;
        document.getElementById("home-avg").innerText = data.avg_bpm;
        document.getElementById("home-max").innerText = data.max_bpm;
        
        const actEl = document.getElementById("home-activity");
        actEl.innerText = data.activity;
        // Warna status home
        if(data.activity.includes("Intensif")) actEl.style.color = "#ef4444";
        else if(data.activity.includes("Ringan")) actEl.style.color = "#f59e0b";
        else actEl.style.color = "#10b981";
    }
}

// Fungsi Lama yang sudah ada (untuk grafik dll) biarkan saja, 
// tapi pastikan dipanggil di dalam updateDashboardData bagian A.
// ... (Salin fungsi updateRealtimeUI, updateCharts, calculateMovingAverage Anda di sini) ...

// --- 6. LOGOUT (CLEANUP) ---
function logout() {
    if (confirm("Yakin ingin logout?")) {
        // Hapus status monitoring saat logout
        stopMonitoringLocal(); 
        // Stop di server juga (opsional, agar ESP32 berhenti)
        fetch(`${API_BASE}/status.php`, {
            method: "POST", 
            body: JSON.stringify({action: "stop"})
        }).then(() => {
             window.location.href = "logout.php";
        });
    }
}

async function checkSystemStatus() {
    // Sinkronisasi status server dan local storage saat load
    try {
        const res = await fetch(`${API_BASE}/status.php`);
        const data = await res.json();
        if(data.status === 'idle') {
            localStorage.removeItem("isMonitoring");
        } else {
            localStorage.setItem("isMonitoring", "true");
        }
    } catch(e) {}
}