<?php
/**
 * Medical Report Page
 * Generate laporan medis komprehensif
 */
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<style>
    /* CSS KHUSUS PRINT (Agar tidak terpotong saat Ctrl+P) */
    @media print {
        @page { size: A4; margin: 10mm; }
        body { background: white; -webkit-print-color-adjust: exact; }
        
        /* Sembunyikan elemen non-report */
        .sidebar, .header, .btn, .page-subtitle, .sidebar-overlay { display: none !important; }
        
        /* Reset Layout */
        .dashboard-wrapper, .main-content, .page-container, .page-content {
            margin: 0 !important; padding: 0 !important; width: 100% !important;
            display: block !important;
        }

        /* Atur Card agar rapi */
        .card {
            border: 1px solid #ddd;
            box-shadow: none;
            break-inside: avoid; /* Mencegah card terpotong di tengah halaman */
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        
        /* Pastikan Grafik tercetak jelas */
        canvas { max-width: 100% !important; height: auto !important; }
    }
</style>

<div class="page-content" id="report-content">
    <h2 class="page-title">Medical Report</h2>
    <p class="page-subtitle">Laporan medis komprehensif detak jantung Anda</p>
    
    <div class="card report-element" style="margin-bottom: 24px;">
        <h3 class="card-title">Patient Information</h3>
        <div class="grid grid-cols-4">
            <div>
                <div class="card-subtitle">Nama Pasien</div>
                <p style="font-weight: bold;"><?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
            </div>
            <div>
                <div class="card-subtitle">Jenis Kelamin</div>
                <p><?php echo htmlspecialchars($_SESSION['user_gender']); ?></p>
            </div>
            <div>
                <div class="card-subtitle">Umur</div>
                <p><?php echo htmlspecialchars($_SESSION['user_umur']); ?> tahun</p>
            </div>
            <div>
                <div class="card-subtitle">Report Date</div>
                <p><?php echo date('d M Y'); ?></p>
            </div>
        </div>
    </div>
    
    <div class="card report-element" style="margin-bottom: 24px;">
        <h3 class="card-title">Heart ECG Pattern</h3>
        <div class="chart-wrapper">
            <canvas id="ecgReportChart"></canvas>
        </div>
    </div>
    
    <div class="card report-element" style="margin-bottom: 24px;">
        <h3 class="card-title">Heart Rate Trends (MA & Average BPM)</h3>
        <div class="chart-wrapper">
            <canvas id="maReportChart"></canvas>
        </div>
    </div>
    
    <div class="grid grid-cols-3 report-element" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Average Heart Rate</div>
                <div class="stat-value">72</div>
                <div class="stat-unit">BPM</div>
                <div class="stat-trend">✓ Normal Range</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Heart Rate Variability</div>
                <div class="stat-value">38</div>
                <div class="stat-unit">ms</div>
                <div class="stat-trend">✓ Good</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Resting Heart Rate</div>
                <div class="stat-value">62</div>
                <div class="stat-unit">BPM</div>
                <div class="stat-trend">✓ Excellent</div>
            </div>
        </div>
    </div>
    
    <div class="card report-element" style="margin-bottom: 24px;">
        <h3 class="card-title">Clinical Assessment</h3>
        <div style="line-height: 1.8;">
            <p style="margin-bottom: 12px;">
                <strong>Overall Status:</strong> <span class="badge badge-success">Normal</span>
            </p>
            <p style="margin-bottom: 12px;">
                <strong>Heart Rate Zone Distribution:</strong>
            </p>
            <ul style="margin-left: 20px; margin-bottom: 12px; color: var(--color-text-secondary);">
                <li>Rest (60-100 BPM): 65%</li>
                <li>Light Activity (100-130 BPM): 25%</li>
                <li>Moderate Activity (130-150 BPM): 8%</li>
                <li>High Intensity (150+ BPM): 2%</li>
            </ul>
            <p style="margin-bottom: 12px; color: var(--color-text-secondary);">
                Pasien menunjukkan pola detak jantung yang sehat dan normal sesuai dengan kategori usia dan aktivitas. 
                Variabilitas detak jantung berada dalam range normal, yang mengindikasikan kesehatan kardiovaskular yang baik.
            </p>
        </div>
    </div>
    
    <div class="card report-element" style="margin-bottom: 24px;">
        <h3 class="card-title">Health Recommendations</h3>
        <div style="line-height: 1.8;">
            <ul style="margin-left: 20px; color: var(--color-text-secondary);">
                <li>Pertahankan aktivitas fisik regular minimal 30 menit sehari</li>
                <li>Kelola stress dengan meditasi atau relaxation techniques</li>
                <li>Hindari konsumsi kafein berlebihan</li>
                <li>Pastikan tidur cukup (7-8 jam per malam)</li>
                <li>Lakukan check-up rutin setiap 6 bulan</li>
            </ul>
        </div>
    </div>
    
    <div style="display: flex; gap: 12px;" class="no-print">
        <button class="btn btn-primary" onclick="window.print();">
            🖨️ Print Report
        </button>
        <button class="btn btn-secondary" onclick="downloadPDF();" id="btn-download">
            📥 Download as PDF
        </button>
    </div>
</div>

<script>
// --- CHART INITIALIZATION ---
// ECG Report Chart
const ecgReportCtx = document.getElementById('ecgReportChart').getContext('2d');
new Chart(ecgReportCtx, {
    type: 'line',
    data: {
        labels: Array.from({length: 60}, (_, i) => i),
        datasets: [{
            label: 'Heart ECG Pattern',
            data: Array.from({length: 60}, () => Math.floor(Math.random() * (100 - 60) + 60)),
            borderColor: 'rgb(6, 182, 212)',
            backgroundColor: 'rgba(6, 182, 212, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.3,
            pointRadius: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { min: 40, max: 180 }, x: { display: false } },
        animation: false // Matikan animasi agar PDF capture lebih cepat
    }
});

// MA Report Chart
const maReportCtx = document.getElementById('maReportChart').getContext('2d');
new Chart(maReportCtx, {
    type: 'line',
    data: {
        labels: Array.from({length: 60}, (_, i) => i),
        datasets: [
            {
                label: 'Actual BPM',
                data: Array.from({length: 60}, () => Math.floor(Math.random() * (100 - 60) + 60)),
                borderColor: 'rgba(203, 213, 225, 0.5)',
                borderWidth: 1,
                pointRadius: 0
            },
            {
                label: 'MA-5',
                data: Array.from({length: 60}, () => Math.floor(Math.random() * (85 - 70) + 70)),
                borderColor: 'rgb(59, 130, 246)',
                borderWidth: 2,
                pointRadius: 0
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: false,
        scales: { y: { min: 40, max: 180 }, x: { display: false } }
    }
});

// --- PDF GENERATION LOGIC ---
async function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const btn = document.getElementById('btn-download');
    const originalText = btn.innerText;
    
    btn.innerText = "⏳ Generating PDF...";
    btn.disabled = true;

    try {
        const doc = new jsPDF('p', 'mm', 'a4');
        const pageWidth = doc.internal.pageSize.getWidth();
        const pageHeight = doc.internal.pageSize.getHeight();
        const margin = 10;
        const contentWidth = pageWidth - (margin * 2);
        
        // Judul Utama
        doc.setFontSize(18);
        doc.setTextColor(30, 58, 138); // Navy Blue
        doc.text("Medical Heart Rate Report", margin, 20);
        
        doc.setFontSize(10);
        doc.setTextColor(100);
        doc.text("Generated by Heart Beat Tracker System", margin, 26);
        
        let currentY = 35; // Posisi awal Y

        // Ambil semua elemen report
        const elements = document.querySelectorAll('.report-element');

        for (let i = 0; i < elements.length; i++) {
            const el = elements[i];
            
            // Capture elemen sebagai canvas image
            const canvas = await html2canvas(el, {
                scale: 2, // High resolution
                useCORS: true,
                backgroundColor: '#ffffff'
            });

            const imgData = canvas.toDataURL('image/png');
            const imgHeight = (canvas.height * contentWidth) / canvas.width;

            // Cek apakah elemen muat di halaman ini, jika tidak tambah halaman baru
            if (currentY + imgHeight > pageHeight - margin) {
                doc.addPage();
                currentY = margin; // Reset ke atas halaman baru
            }

            doc.addImage(imgData, 'PNG', margin, currentY, contentWidth, imgHeight);
            currentY += imgHeight + 5; // Jarak antar elemen
        }

        // Simpan File
        doc.save(`Medical_Report_${new Date().toISOString().slice(0,10)}.pdf`);

    } catch (err) {
        console.error(err);
        alert("Gagal membuat PDF. Coba lagi.");
    } finally {
        btn.innerText = originalText;
        btn.disabled = false;
    }
}
</script>

<style>
    #ecgReportChart, #maReportChart {
        height: 300px; /* Tinggi fix agar pas di A4 */
    }
</style>