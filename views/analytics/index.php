
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-bar"></i> Analytics Dashboard</h1>
            <p class="text-muted mb-0">Analisis mendalam kualitas udara kampus</p>
        </div>
        <div>
            <div class="btn-group me-2" role="group">
                <a href="?days=7" class="btn btn-sm <?= $days == 7 ? 'btn-primary' : 'btn-outline-primary' ?>">7 Hari</a>
                <a href="?days=14" class="btn btn-sm <?= $days == 14 ? 'btn-primary' : 'btn-outline-primary' ?>">14 Hari</a>
                <a href="?days=30" class="btn btn-sm <?= $days == 30 ? 'btn-primary' : 'btn-outline-primary' ?>">30 Hari</a>
            </div>
            <a href="/analytics/export?days=<?= $days ?>" class="btn btn-sm btn-success">
                <i class="fas fa-download"></i> Export CSV
            </a>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-muted mb-1 small">Average AQI</p>
                        <h3 class="mb-0"><?= number_format($stats['avg_aqi'], 1) ?></h3>
                        <?php if (isset($comparison['aqi_change'])): ?>
                            <small class="<?= $comparison['aqi_change'] > 0 ? 'text-danger' : 'text-success' ?>">
                                <i class="fas fa-arrow-<?= $comparison['aqi_change'] > 0 ? 'up' : 'down' ?>"></i>
                                <?= abs(number_format($comparison['aqi_change'], 1)) ?>%
                            </small>
                        <?php endif; ?>
                    </div>
                    <div class="text-primary fs-1">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-muted mb-1 small">Average PM2.5</p>
                        <h3 class="mb-0"><?= number_format($stats['avg_pm25'], 1) ?> <small>μg/m³</small></h3>
                        <?php if (isset($comparison['pm25_change'])): ?>
                            <small class="<?= $comparison['pm25_change'] > 0 ? 'text-danger' : 'text-success' ?>">
                                <i class="fas fa-arrow-<?= $comparison['pm25_change'] > 0 ? 'up' : 'down' ?>"></i>
                                <?= abs(number_format($comparison['pm25_change'], 1)) ?>%
                            </small>
                        <?php endif; ?>
                    </div>
                    <div class="text-warning fs-1">
                        <i class="fas fa-wind"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-muted mb-1 small">Max AQI</p>
                        <h3 class="mb-0"><?= number_format($stats['max_aqi'], 0) ?></h3>
                        <small class="text-muted">Tertinggi: <?= number_format($stats['max_aqi'], 0) ?></small>
                    </div>
                    <div class="text-danger fs-1">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-muted mb-1 small">Total Records</p>
                        <h3 class="mb-0"><?= number_format($stats['total_records']) ?></h3>
                        <small class="text-muted">Data points</small>
                    </div>
                    <div class="text-info fs-1">
                        <i class="fas fa-database"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recommendations -->
<?php if (!empty($recommendations)): ?>
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-lightbulb text-warning"></i> Rekomendasi & Insight</h5>
            </div>
            <div class="card-body">
                <?php foreach ($recommendations as $rec): ?>
                    <div class="alert alert-<?= $rec['level'] ?> mb-2" role="alert">
                        <h6 class="alert-heading mb-1">
                            <i class="fas fa-<?= $rec['level'] == 'danger' ? 'exclamation-circle' : ($rec['level'] == 'warning' ? 'exclamation-triangle' : ($rec['level'] == 'success' ? 'check-circle' : 'info-circle')) ?>"></i>
                            <?= htmlspecialchars($rec['title']) ?>
                        </h6>
                        <p class="mb-0 small"><?= htmlspecialchars($rec['message']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Charts Row 1 -->
<div class="row mt-4">
    <!-- Status Distribution -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Distribusi Status Kualitas Udara</h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <!-- Trend Analysis -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Trend AQI Harian</h5>
            </div>
            <div class="card-body">
                <canvas id="trendChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 2 -->
<div class="row mt-4">
    <!-- Location Analytics -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">AQI Rata-rata per Lokasi</h5>
            </div>
            <div class="card-body">
                <canvas id="locationChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <!-- Peak Hours -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Jam Puncak Polusi</h5>
            </div>
            <div class="card-body">
                <canvas id="peakHoursChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Pollutant Statistics Table -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Statistik Pollutant</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Pollutant</th>
                                <th>Average</th>
                                <th>Minimum</th>
                                <th>Maximum</th>
                                <th>Std. Deviation</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pollutantCorrelation)): ?>
                                <?php foreach ($pollutantCorrelation as $pollutant): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($pollutant['pollutant']) ?></strong></td>
                                        <td><?= number_format($pollutant['avg_value'] ?? 0, 2) ?></td>
                                        <td><?= number_format($pollutant['min_value'] ?? 0, 2) ?></td>
                                        <td><?= number_format($pollutant['max_value'] ?? 0, 2) ?></td>
                                        <td><?= number_format($pollutant['std_dev'] ?? 0, 2) ?></td>
                                        <td>
                                            <?php
                                            $status = 'success';
                                            $text = 'Normal';
                                            if ($pollutant['pollutant'] == 'PM2.5' && $pollutant['avg_value'] > 35.4) {
                                                $status = 'danger';
                                                $text = 'Tinggi';
                                            } elseif ($pollutant['pollutant'] == 'PM10' && $pollutant['avg_value'] > 150) {
                                                $status = 'danger';
                                                $text = 'Tinggi';
                                            } elseif ($pollutant['avg_value'] > ($pollutant['max_value'] * 0.7)) {
                                                $status = 'warning';
                                                $text = 'Sedang';
                                            }
                                            ?>
                                            <span class="badge bg-<?= $status ?>"><?= $text ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No pollutant data available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Location Details Table -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Detail Analitik per Lokasi</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Lokasi</th>
                                <th>Building</th>
                                <th>Avg AQI</th>
                                <th>Max AQI</th>
                                <th>Min AQI</th>
                                <th>Avg PM2.5</th>
                                <th>Unhealthy Count</th>
                                <th>Total Records</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($locationAnalytics)): ?>
                                <?php foreach ($locationAnalytics as $loc): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($loc['name']) ?></strong></td>
                                        <td><?= htmlspecialchars($loc['building']) ?></td>
                                        <td>
                                            <span class="badge bg-<?= $loc['avg_aqi'] > 100 ? 'danger' : ($loc['avg_aqi'] > 50 ? 'warning' : 'success') ?>">
                                                <?= number_format($loc['avg_aqi'], 1) ?>
                                            </span>
                                        </td>
                                        <td><?= number_format($loc['max_aqi'], 0) ?></td>
                                        <td><?= number_format($loc['min_aqi'], 0) ?></td>
                                        <td><?= number_format($loc['avg_pm25'], 2) ?> μg/m³</td>
                                        <td>
                                            <?php if ($loc['unhealthy_count'] > 0): ?>
                                                <span class="badge bg-danger"><?= $loc['unhealthy_count'] ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-success">0</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $loc['total_records'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted">No location data available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
console.log('Analytics page loaded');

// Status Distribution Chart
const statusData = <?= json_encode($statusDistribution ?? []) ?>;
console.log('Status Data:', statusData);

if (statusData && statusData.length > 0) {
    const statusLabels = statusData.map(item => item.status.replace(/_/g, ' ').toUpperCase());
    const statusCounts = statusData.map(item => item.count);

    new Chart(document.getElementById('statusChart'), {
        type: 'pie',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusCounts,
                backgroundColor: [
                    '#28a745', // good
                    '#ffc107', // moderate
                    '#ff9800', // unhealthy_sensitive
                    '#ff5722', // unhealthy
                    '#9c27b0', // very_unhealthy
                    '#b71c1c'  // hazardous
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
} else {
    document.getElementById('statusChart').parentElement.innerHTML = '<p class="text-center text-muted">No data available</p>';
}

// Trend Chart
const trendData = <?= json_encode($trendAnalysis ?? []) ?>;

if (trendData && trendData.length > 0) {
    const trendLabels = trendData.map(item => item.date);
    const trendAQI = trendData.map(item => parseFloat(item.avg_aqi) || 0);
    const trendPM25 = trendData.map(item => parseFloat(item.avg_pm25) || 0);

    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'AQI',
                data: trendAQI,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                tension: 0.4
            }, {
                label: 'PM2.5',
                data: trendPM25,
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
} else {
    document.getElementById('trendChart').parentElement.innerHTML = '<p class="text-center text-muted">No data available</p>';
}

// Location Chart
const locationData = <?= json_encode($locationAnalytics ?? []) ?>;

if (locationData && locationData.length > 0) {
    const locationLabels = locationData.map(item => item.name);
    const locationAQI = locationData.map(item => parseFloat(item.avg_aqi) || 0);

    new Chart(document.getElementById('locationChart'), {
        type: 'bar',
        data: {
            labels: locationLabels,
            datasets: [{
                label: 'Average AQI',
                data: locationAQI,
                backgroundColor: locationAQI.map(aqi => 
                    aqi > 100 ? '#dc3545' : (aqi > 50 ? '#ffc107' : '#28a745')
                )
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
                    beginAtZero: true
                }
            }
        }
    });
} else {
    document.getElementById('locationChart').parentElement.innerHTML = '<p class="text-center text-muted">No data available</p>';
}

// Peak Hours Chart
const peakData = <?= json_encode($peakHours ?? []) ?>;

if (peakData && peakData.length > 0) {
    const peakLabels = peakData.map(item => item.hour + ':00');
    const peakAQI = peakData.map(item => parseFloat(item.avg_aqi) || 0);

    new Chart(document.getElementById('peakHoursChart'), {
        type: 'bar',
        data: {
            labels: peakLabels,
            datasets: [{
                label: 'Average AQI by Hour',
                data: peakAQI,
                backgroundColor: '#17a2b8'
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
                    beginAtZero: true
                }
            }
        }
    });
} else {
    document.getElementById('peakHoursChart').parentElement.innerHTML = '<p class="text-center text-muted">No data available</p>';
}
</script>
