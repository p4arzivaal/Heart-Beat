<?php
/**
 * Export Page - Halaman Export Data
 * Download Grafik PDF dengan Tampilan Jelas & Besar
 */
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<div class="page-content">
    <h2 class="page-title">Export Data PDF</h2>
    <p class="page-subtitle">Download grafik laporan berdasarkan rentang tanggal.</p>
    
    <div class="card" style="margin-bottom: 24px;">
        <h3 class="card-title">Filter Rentang Tanggal</h3>
        
        <form id="exportForm" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; align-items: end;">
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Tanggal Mulai</label>
                <input type="date" id="startDate" class="form-control"
                    value="<?php echo date('Y-m-d', strtotime('-7 days')); ?>"
                    style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>
            
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Tanggal Akhir</label>
                <input type="date" id="endDate" class="form-control"
                    value="<?php echo date('Y-m-d'); ?>"
                    style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>
        </form>
        
        <div style="margin-top: 20px;">
            <button type="button" class="btn btn-primary" id="btn-export-pdf" onclick="generateFilteredPDF();" style="width: 100%;">
                ⬇️ Download Laporan PDF (Grafik)
            </button>
        </div>
    </div>

    <div id="pdf-render-container" style="position: absolute; left: -9999px; top: 0; width: 1120px; background: white; padding: 40px; font-family: sans-serif;">
        
        <div class="pdf-header" style="text-align: center; margin-bottom: 40px; border-bottom: 3px solid #0ea5e9; padding-bottom: 20px;">
            <h1 style="color: #1e3a8a; margin: 0; font-size: 32px;">Laporan Grafik Detak Jantung</h1>
            <p style="color: #64748b; margin: 10px 0; font-size: 18px;">Heart Beat Tracker System Report</p>
        </div>

        <div style="margin-bottom: 40px; background: #f8fafc; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0;">
            <h3 style="margin-top: 0; color: #334155; font-size: 24px; margin-bottom: 15px;">Informasi Pasien</h3>
            <table style="width: 100%; text-align: left; font-size: 18px;">
                <tr>
                    <td style="width: 200px; font-weight: bold; padding: 8px 0;">Nama Pasien:</td>
                    <td><?php echo htmlspecialchars($_SESSION['user_name']); ?></td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding: 8px 0;">Periode Data:</td>
                    <td id="render-period">-- s/d --</td>
                </tr>
                <tr>
                    <td style="font-weight: bold; padding: 8px 0;">Tanggal Cetak:</td>
                    <td><?php echo date('d F Y H:i'); ?></td>
                </tr>
            </table>
        </div>

        <div style="margin-bottom: 40px;">
            <h3 style="color: #334155; border-left: 6px solid #0ea5e9; padding-left: 15px; font-size: 24px;">Grafik Rata-rata BPM (Harian)</h3>
            <div style="position: relative; height: 400px; width: 100%;">
                <canvas id="exportAvgChart"></canvas>
            </div>
        </div>

        <div style="margin-bottom: 40px;">
            <h3 style="color: #334155; border-left: 6px solid #ec4899; padding-left: 15px; font-size: 24px;">Grafik Min/Max BPM</h3>
            <div style="position: relative; height: 400px; width: 100%;">
                <canvas id="exportRangeChart"></canvas>
            </div>
        </div>
        
        <div style="text-align: center; color: #94a3b8; font-size: 14px; margin-top: 80px; border-top: 1px solid #e2e8f0; padding-top: 20px;">
            Dokumen ini digenerate secara otomatis oleh sistem Heart Beat Tracker.
        </div>
    </div>
</div>

<script>
// --- INISIALISASI CHART KOSONG ---
let avgChartInstance = null;
let rangeChartInstance = null;

// Konfigurasi Font agar Besar di PDF
const commonOptions = {
    responsive: true,
    maintainAspectRatio: false, // Penting agar menuruti height container
    animation: false,
    plugins: {
        legend: {
            labels: { font: { size: 16 } } // Font Legend Besar
        }
    },
    scales: {
        y: { 
            min: 0, 
            max: 180,
            ticks: { font: { size: 14 } } // Font Sumbu Y Besar
        },
        x: {
            ticks: { font: { size: 14 } } // Font Sumbu X Besar
        }
    }
};

function initExportCharts() {
    // Chart 1
    const avgCtx = document.getElementById('exportAvgChart').getContext('2d');
    avgChartInstance = new Chart(avgCtx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'Average BPM',
                data: [],
                backgroundColor: 'rgba(14, 165, 233, 0.7)',
                borderColor: '#0ea5e9',
                borderWidth: 2
            }]
        },
        options: commonOptions
    });

    // Chart 2
    const rangeCtx = document.getElementById('exportRangeChart').getContext('2d');
    rangeChartInstance = new Chart(rangeCtx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [
                {
                    label: 'Max BPM',
                    data: [],
                    borderColor: '#ec4899',
                    backgroundColor: 'rgba(236, 72, 153, 0.1)',
                    borderWidth: 3,
                    pointRadius: 4,
                    fill: true
                },
                {
                    label: 'Min BPM',
                    data: [],
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 3,
                    pointRadius: 4,
                    fill: true
                }
            ]
        },
        options: {
            ...commonOptions,
            scales: { 
                y: { min: 40, max: 200, ticks: { font: { size: 14 } } },
                x: { ticks: { font: { size: 14 } } }
            }
        }
    });
}

// Panggil init saat load
initExportCharts();

// --- FUNGSI GENERATE PDF ---
async function generateFilteredPDF() {
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;
    const btn = document.getElementById('btn-export-pdf');

    if(!startDate || !endDate) {
        alert("Pilih tanggal mulai dan akhir terlebih dahulu!");
        return;
    }

    // 1. Ubah UI Tombol
    const originalText = btn.innerText;
    btn.innerText = "⏳ Generate Grafik & PDF...";
    btn.disabled = true;

    try {
        // 2. Update Info Tanggal
        document.getElementById('render-period').innerText = `${startDate} s/d ${endDate}`;

        // 3. Simulasi Update Data Chart (Grafik Dummy)
        const start = new Date(startDate);
        const end = new Date(endDate);
        const diffTime = Math.abs(end - start);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
        
        let labels = [];
        let avgData = [];
        let minData = [];
        let maxData = [];

        for(let i=0; i<diffDays; i++) {
            let d = new Date(start);
            d.setDate(d.getDate() + i);
            labels.push(d.toISOString().slice(0,10)); // YYYY-MM-DD
            
            avgData.push(Math.floor(Math.random() * (90 - 70) + 70));
            minData.push(Math.floor(Math.random() * (65 - 55) + 55));
            maxData.push(Math.floor(Math.random() * (150 - 110) + 110));
        }

        // Update Charts
        avgChartInstance.data.labels = labels;
        avgChartInstance.data.datasets[0].data = avgData;
        avgChartInstance.update();

        rangeChartInstance.data.labels = labels;
        rangeChartInstance.data.datasets[0].data = maxData;
        rangeChartInstance.data.datasets[1].data = minData;
        rangeChartInstance.update();

        // Delay agar rendering canvas selesai
        await new Promise(resolve => setTimeout(resolve, 800));

        // 4. Capture dengan html2canvas
        const element = document.getElementById('pdf-render-container');
        const { jsPDF } = window.jspdf;
        
        const canvas = await html2canvas(element, {
            scale: 2, // Scale 2 agar tajam saat di zoom di PDF
            useCORS: true,
            backgroundColor: '#ffffff'
        });

        // 5. Masukkan ke PDF (Full Width A4)
        const imgData = canvas.toDataURL('image/png');
        const pdf = new jsPDF('p', 'mm', 'a4'); // Portrait
        
        const pdfWidth = pdf.internal.pageSize.getWidth(); // Lebar A4 (210mm)
        const pdfHeight = (canvas.height * pdfWidth) / canvas.width; // Hitung tinggi proporsional

        pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
        
        // 6. Download
        pdf.save(`Grafik_BPM_${startDate}_${endDate}.pdf`);

    } catch (error) {
        console.error(error);
        alert("Terjadi kesalahan saat membuat PDF.");
    } finally {
        btn.innerText = originalText;
        btn.disabled = false;
    }
}
</script>