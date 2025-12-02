<?php
/**
 * Weekly Data Page
 * Menampilkan data detak jantung selama satu minggu
 */
?>
<div class="page-content">
    <h2 class="page-title">Weekly Heart Rate Data</h2>
    <p class="page-subtitle">Analisis detak jantung mingguan Anda</p>
    
    <!-- Weekly Stats Grid -->
    <div class="grid grid-cols-4" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Weekly Average</div>
                <div class="stat-value">75</div>
                <div class="stat-unit">BPM</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Highest Peak</div>
                <div class="stat-value">145</div>
                <div class="stat-unit">BPM</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Lowest Value</div>
                <div class="stat-value">52</div>
                <div class="stat-unit">BPM</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Days Monitored</div>
                <div class="stat-value">7</div>
                <div class="stat-unit">days</div>
            </div>
        </div>
    </div>
    
    <!-- Average BPM Chart -->
    <div class="card" style="margin-bottom: 24px;">
        <h3 class="card-title">Daily Average BPM</h3>
        <div class="chart-wrapper">
            <canvas id="weeklyAvgChart"></canvas>
        </div>
    </div>
    
    <!-- BPM Range Chart -->
    <div class="card" style="margin-bottom: 24px;">
        <h3 class="card-title">Daily BPM Range (Min-Max)</h3>
        <div class="chart-wrapper">
            <canvas id="weeklyRangeChart"></canvas>
        </div>
    </div>
    
    <!-- Weekly Data Table -->
    <div class="card">
        <h3 class="card-title">Weekly Summary Table</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Date</th>
                        <th>Avg BPM</th>
                        <th>Min BPM</th>
                        <th>Max BPM</th>
                        <th>Primary Activity</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        $today = new DateTime();
                        
                        for ($i = 6; $i >= 0; $i--) {
                            $date = clone $today;
                            $date->modify("-{$i} days");
                            $dayName = $days[6 - $i];
                            $dateStr = $date->format('Y-m-d');
                            
                            $avgBPM = rand(65, 85);
                            $minBPM = rand(50, 65);
                            $maxBPM = rand(100, 150);
                            $activity = $avgBPM < 100 ? 'Rest' : ($avgBPM < 130 ? 'Light Activity' : 'Intense Activity');
                            $statusBadgeClass = $avgBPM < 100 ? 'badge-success' : ($avgBPM < 130 ? 'badge-warning' : 'badge-danger');
                    ?>
                        <tr>
                            <td><strong><?php echo $dayName; ?></strong></td>
                            <td><?php echo $dateStr; ?></td>
                            <td><?php echo $avgBPM; ?></td>
                            <td><?php echo $minBPM; ?></td>
                            <td><?php echo $maxBPM; ?></td>
                            <td><?php echo $activity; ?></td>
                            <td><span class="badge <?php echo $statusBadgeClass; ?>"><?php echo $activity; ?></span></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Weekly Average Chart
const weeklyAvgCtx = document.getElementById('weeklyAvgChart').getContext('2d');
new Chart(weeklyAvgCtx, {
    type: 'bar',
    data: {
        labels: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        datasets: [{
            label: 'Average BPM',
            data: [72, 75, 78, 75, 76, 80, 79],
            backgroundColor: 'rgba(6, 182, 212, 0.8)',
            borderColor: 'rgb(6, 182, 212)',
            borderWidth: 1,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                min: 40,
                max: 180,
                grid: { color: 'rgba(148, 163, 184, 0.1)' },
                ticks: { color: 'rgba(203, 213, 225, 0.7)' }
            },
            x: {
                grid: { display: false },
                ticks: { color: 'rgba(203, 213, 225, 0.7)' }
            }
        }
    }
});

// Weekly Range Chart
const weeklyRangeCtx = document.getElementById('weeklyRangeChart').getContext('2d');
new Chart(weeklyRangeCtx, {
    type: 'line',
    data: {
        labels: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        datasets: [
            {
                label: 'Max BPM',
                data: [135, 140, 145, 138, 142, 148, 145],
                borderColor: 'rgb(236, 72, 153)',
                backgroundColor: 'rgba(236, 72, 153, 0.1)',
                fill: true,
                tension: 0.3,
                pointBackgroundColor: 'rgb(236, 72, 153)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            },
            {
                label: 'Min BPM',
                data: [55, 58, 60, 57, 59, 62, 60],
                borderColor: 'rgb(16, 185, 129)',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                fill: true,
                tension: 0.3,
                pointBackgroundColor: 'rgb(16, 185, 129)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                labels: { color: 'rgba(203, 213, 225, 0.7)', font: { size: 12 } }
            }
        },
        scales: {
            y: {
                min: 40,
                max: 180,
                grid: { color: 'rgba(148, 163, 184, 0.1)' },
                ticks: { color: 'rgba(203, 213, 225, 0.7)' }
            },
            x: {
                grid: { display: false },
                ticks: { color: 'rgba(203, 213, 225, 0.7)' }
            }
        }
    }
});
</script>

<style>
    #weeklyAvgChart, #weeklyRangeChart {
        height: 350px;
    }
</style>
