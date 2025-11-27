<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
        <div class="text-muted">
            <i class="fas fa-clock"></i> <?= date('l, d M Y H:i') ?>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row">
    <div class="col-md-3">
        <div class="stat-card primary">
            <h3><?= $stats['total_locations'] ?></h3>
            <p class="mb-0">Total Locations</p>
            <i class="fas fa-map-marker-alt icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <h3><?= $stats['good_quality'] ?></h3>
            <p class="mb-0">Good Quality</p>
            <i class="fas fa-smile icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <h3><?= $stats['moderate_quality'] ?></h3>
            <p class="mb-0">Moderate Quality</p>
            <i class="fas fa-meh icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card danger">
            <h3><?= $stats['unhealthy_quality'] ?></h3>
            <p class="mb-0">Unhealthy</p>
            <i class="fas fa-frown icon"></i>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mt-4">
    <div class="col-md-8">
        <div class="chart-container">
            <h5><i class="fas fa-chart-bar"></i> Location AQI Comparison (Last 7 Days)</h5>
            <div class="chart-wrapper">
                <canvas id="comparisonChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="chart-container">
            <h5><i class="fas fa-chart-pie"></i> Air Quality Distribution</h5>
            <div class="chart-wrapper">
                <canvas id="distributionChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Current Air Quality by Location -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-th"></i> Current Air Quality by Location
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if (empty($locations)): ?>
                        <div class="col-12">
                            <p class="text-muted text-center mb-0">No locations available</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($locations as $location): ?>
                            <div class="col-md-4 col-lg-3 mb-3">
                                <div class="aqi-card p-3">
                                    <h6 class="mb-2">
                                        <i class="fas fa-map-marker-alt text-primary"></i>
                                        <?= e($location['name']) ?>
                                    </h6>
                                    <?php if ($location['latest_aqi']): ?>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <h3 class="mb-0"><?= $location['latest_aqi'] ?></h3>
                                                <small class="text-muted">AQI</small>
                                            </div>
                                            <div>
                                                <span class="badge" style="background-color: <?= getAqiColor($location['latest_status']) ?>">
                                                    <?= getAqiLabel($location['latest_status']) ?>
                                                </span>
                                            </div>
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-clock"></i> 
                                            <?= formatDate($location['latest_recorded_at'], 'd M, H:i') ?>
                                        </small>
                                    <?php else: ?>
                                        <p class="text-muted mb-0">No data available</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Fetch and render comparison chart
    fetch('<?= base_url('api/charts/comparison') ?>')
        .then(res => res.json())
        .then(data => {
            if (data.success && data.data.length > 0) {
                const ctx = document.getElementById('comparisonChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.data.map(item => item.location_name),
                        datasets: [{
                            label: 'Average AQI',
                            data: data.data.map(item => Math.round(item.avg_aqi)),
                            backgroundColor: 'rgba(102, 126, 234, 0.8)',
                            borderColor: 'rgba(102, 126, 234, 1)',
                            borderWidth: 2,
                            borderRadius: 8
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
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }
        })
        .catch(err => console.error('Error loading comparison chart:', err));
    
    // Fetch and render distribution chart
    fetch('<?= base_url('api/charts/distribution') ?>')
        .then(res => res.json())
        .then(data => {
            if (data.success && data.data.length > 0) {
                const ctx = document.getElementById('distributionChart').getContext('2d');
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: data.data.map(item => item.status.replace('_', ' ').toUpperCase()),
                        datasets: [{
                            data: data.data.map(item => item.count),
                            backgroundColor: data.data.map(item => {
                                const colors = {
                                    'good': '#28a745',
                                    'moderate': '#ffc107',
                                    'unhealthy_sensitive': '#ff7e00',
                                    'unhealthy': '#dc3545',
                                    'very_unhealthy': '#8f3f97',
                                    'hazardous': '#7e0023'
                                };
                                return colors[item.status] || '#666666';
                            }),
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 15,
                                    font: {
                                        size: 11
                                    }
                                }
                            }
                        }
                    }
                });
            }
        })
        .catch(err => console.error('Error loading distribution chart:', err));
</script>
