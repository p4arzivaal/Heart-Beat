<div class="page-content">
    <h2 class="page-title">Selamat Datang Kembali</h2>
    <p class="page-subtitle">Pantau kesehatan jantung Anda secara real-time</p>
    
    <div class="grid grid-cols-4" style="margin-bottom: 32px;">
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Current BPM</div>
                <div class="stat-value" id="home-bpm">--</div>
                <div class="stat-unit">beats per minute</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Average BPM</div>
                <div class="stat-value" id="home-avg">--</div>
                <div class="stat-unit">24 hours</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Highest BPM</div>
                <div class="stat-value" id="home-max">--</div>
                <div class="stat-unit">peak</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Activity Status</div>
                <div class="stat-value" style="font-size: 16px;" id="home-activity">Standby</div>
                <div class="stat-unit">monitoring</div>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-2">
        <div class="card">
            <h3 class="card-title">Kontrol Monitoring</h3>
            <p style="color: var(--color-text-secondary); margin-bottom: 16px;">
                Klik tombol di bawah untuk memulai atau menghentikan sesi monitoring.
            </p>
            <button id="btn-monitor-action" onclick="toggleMonitoring()" class="btn btn-primary" style="justify-content: center; width: 100%;">
                ▶️ Mulai Monitoring
            </button>
        </div>
        
        <div class="card">
            <h3 class="card-title">Session Timer</h3>
            <div id="global-timer" style="font-size: 24px; font-weight: bold; color: var(--color-primary); text-align: center; margin: 10px 0;">
                00:00:00
            </div>
            <p style="text-align: center; font-size: 12px; color: #888;">Durasi Sesi Berjalan</p>
        </div>
    </div>
    
    <div class="card" style="margin-top: 24px;">
         </div>
</div>