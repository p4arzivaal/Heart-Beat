<?php
/**
 * Real-time Monitor Page
 * Menampilkan live heart rate monitoring
 */
?>
<div class="page-content">
    <h2 class="page-title">Real-time Monitoring</h2>
    <p class="page-subtitle">Pantau detak jantung Anda secara langsung</p>
    
    <!-- Current BPM Display -->
    <div class="card" style="margin-bottom: 24px; text-align: center;">
        <div style="font-size: 14px; color: var(--color-text-secondary); margin-bottom: 16px;">
            <span class="loading"></span> Live Monitoring
        </div>
        <div id="current-bpm" style="font-size: 64px; font-weight: 700; color: var(--color-primary); margin-bottom: 8px;">
            --
        </div>
        <div style="color: var(--color-text-secondary); margin-bottom: 16px;">
            Beats Per Minute (BPM)
        </div>
        <div id="last-update" style="font-size: 12px; color: var(--color-text-secondary);">
            Waiting for data...
        </div>
    </div>
    
    <!-- Stats Grid -->
    <div class="grid grid-cols-4" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Average BPM</div>
                <div class="stat-value" id="stat-avg">--</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Max BPM</div>
                <div class="stat-value" id="stat-max">--</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Min BPM</div>
                <div class="stat-value" id="stat-min">--</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Activity</div>
                <div class="stat-value" style="font-size: 16px;" id="stat-activity">--</div>
            </div>
        </div>
    </div>
    
    <!-- ECG Chart -->
    <div class="card" style="margin-bottom: 24px;">
        <h3 class="card-title">Heart Rate ECG</h3>
        <div class="chart-wrapper">
            <canvas id="ecgChart"></canvas>
        </div>
    </div>
    
    <!-- Moving Averages Chart -->
    <div class="card" style="margin-bottom: 24px;">
        <h3 class="card-title">Moving Averages & Average BPM</h3>
        <div class="chart-wrapper">
            <canvas id="maChart"></canvas>
        </div>
    </div>
    
    <!-- Session Summary -->
    <div class="card">
        <h3 class="card-title">Session Summary</h3>
        <div class="grid grid-cols-2">
            <div>
                <div class="card-subtitle">Session Duration</div>
                <p id="session-duration">00:00:00</p>
            </div>
            <div>
                <div class="card-subtitle">Data Points Collected</div>
                <p id="data-points">0</p>
            </div>
            <div>
                <div class="card-subtitle">Average Heart Rate</div>
                <p id="session-avg">-- BPM</p>
            </div>
            <div>
                <div class="card-subtitle">Predicted Activity</div>
                <p id="predicted-activity" class="badge badge-info">Idle</p>
            </div>
        </div>
    </div>
</div>

<script>
// Initialize ECG Chart
const ecgCtx = document.getElementById('ecgChart').getContext('2d');
window.ecgChart = new Chart(ecgCtx, {
    type: 'line',
    data: {
        labels: [],
        datasets: [{
            label: 'Heart Rate (BPM)',
            data: [],
            borderColor: 'rgb(6, 182, 212)',
            backgroundColor: 'rgba(6, 182, 212, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.1,
            pointRadius: 0,
            pointHoverRadius: 4,
            pointBackgroundColor: 'rgb(6, 182, 212)'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                min: 40,
                max: 200,
                grid: {
                    color: 'rgba(148, 163, 184, 0.1)'
                },
                ticks: {
                    color: 'rgba(203, 213, 225, 0.7)'
                }
            },
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: 'rgba(203, 213, 225, 0.7)'
                }
            }
        }
    }
});

// Initialize Moving Average Chart
const maCtx = document.getElementById('maChart').getContext('2d');
new Chart(maCtx, {
    type: 'line',
    data: {
        labels: [],
        datasets: [
            {
                label: 'Actual BPM',
                data: [],
                borderColor: 'rgba(203, 213, 225, 0.5)',
                borderWidth: 1,
                fill: false,
                tension: 0.1,
                pointRadius: 0
            },
            {
                label: 'MA-5 (Short-term)',
                data: [],
                borderColor: 'rgb(59, 130, 246)',
                borderWidth: 2,
                fill: false,
                tension: 0.1,
                pointRadius: 0
            },
            {
                label: 'MA-10 (Long-term)',
                data: [],
                borderColor: 'rgb(236, 72, 153)',
                borderWidth: 2,
                fill: false,
                tension: 0.1,
                pointRadius: 0
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                labels: {
                    color: 'rgba(203, 213, 225, 0.7)',
                    font: { size: 12 }
                }
            }
        },
        scales: {
            y: {
                min: 40,
                max: 200,
                grid: {
                    color: 'rgba(148, 163, 184, 0.1)'
                },
                ticks: {
                    color: 'rgba(203, 213, 225, 0.7)'
                }
            },
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: 'rgba(203, 213, 225, 0.7)'
                }
            }
        }
    }
});

// Update session duration
let sessionStart = Date.now();
setInterval(() => {
    const duration = Math.floor((Date.now() - sessionStart) / 1000);
    const hours = Math.floor(duration / 3600);
    const minutes = Math.floor((duration % 3600) / 60);
    const seconds = duration % 60;
    
    document.getElementById('session-duration').textContent = 
        `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
}, 1000);
</script>

<style>
    #ecgChart, #maChart {
        height: 350px;
    }
</style>
