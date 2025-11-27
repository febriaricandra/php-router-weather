<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-chart-line"></i> Air Quality Records</h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#fetchModal">
            <i class="fas fa-cloud-download-alt"></i> Fetch from API
        </button>
    </div>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= base_url('air-quality') ?>" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">
                    <i class="fas fa-filter"></i> Filter by Location
                </label>
                <select name="location_id" class="form-select">
                    <option value="">All Locations</option>
                    <?php foreach ($locations as $loc): ?>
                        <option value="<?= $loc['id'] ?>" 
                                <?= (isset($_GET['location_id']) && $_GET['location_id'] == $loc['id']) ? 'selected' : '' ?>>
                            <?= e($loc['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="fas fa-search"></i> Filter
                </button>
            </div>
            <?php if (isset($_GET['location_id']) && $_GET['location_id']): ?>
                <div class="col-md-2">
                    <a href="<?= base_url('air-quality') ?>" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Records Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Location</th>
                        <th width="80">AQI</th>
                        <th>PM2.5</th>
                        <th>PM10</th>
                        <th>O3</th>
                        <th>NO2</th>
                        <th>SO2</th>
                        <th>CO</th>
                        <th>Status</th>
                        <th>Source</th>
                        <th>Recorded At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted py-5">
                                <i class="fas fa-chart-line fa-3x mb-3 d-block opacity-25"></i>
                                No air quality records found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $record): ?>
                            <tr>
                                <td>
                                    <strong><?= e($record['location_name']) ?></strong>
                                </td>
                                <td>
                                    <h5 class="mb-0 text-center"><?= $record['aqi'] ?></h5>
                                </td>
                                <td>
                                    <?php if (isset($record['pm25']) && $record['pm25'] !== null): ?>
                                        <strong><?= number_format($record['pm25'], 2) ?></strong> <small>µg/m³</small>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (isset($record['pm10']) && $record['pm10'] !== null): ?>
                                        <strong><?= number_format($record['pm10'], 2) ?></strong> <small>µg/m³</small>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (isset($record['o3']) && $record['o3'] !== null): ?>
                                        <strong><?= number_format($record['o3'], 2) ?></strong> <small>µg/m³</small>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (isset($record['no2']) && $record['no2'] !== null): ?>
                                        <strong><?= number_format($record['no2'], 2) ?></strong> <small>µg/m³</small>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (isset($record['so2']) && $record['so2'] !== null): ?>
                                        <strong><?= number_format($record['so2'], 2) ?></strong> <small>µg/m³</small>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (isset($record['co']) && $record['co'] !== null): ?>
                                        <strong><?= number_format($record['co'], 2) ?></strong> <small>µg/m³</small>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge" style="background-color: <?= getAqiColor($record['status']) ?>">
                                        <?= getAqiLabel($record['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= strtoupper($record['api_source']) ?>
                                    </span>
                                </td>
                                <td>
                                    <small>
                                        <i class="fas fa-clock"></i>
                                        <?= formatDate($record['recorded_at'], 'd M Y H:i') ?>
                                    </small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Fetch Modal -->
<div class="modal fade" id="fetchModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-cloud-download-alt"></i> Fetch Air Quality Data
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="fetchForm">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Location *</label>
                        <select name="location_id" class="form-select" required>
                            <option value="">Select Location</option>
                            <?php foreach ($locations as $loc): ?>
                                <option value="<?= $loc['id'] ?>">
                                    <?= e($loc['name']) ?>
                                    <?= $loc['building'] ? ' (' . e($loc['building']) . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> Data will be fetched from API Ninjas and cached for 30 minutes
                        </small>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-download"></i> Fetch Data
                    </button>
                </form>
                <div id="fetchResult" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('fetchForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const resultDiv = document.getElementById('fetchResult');
        const submitBtn = this.querySelector('button[type="submit"]');
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Fetching...';
        resultDiv.innerHTML = '<div class="alert alert-info"><i class="fas fa-info-circle"></i> Fetching data from API...</div>';
        
        try {
            const response = await fetch('<?= base_url('air-quality/fetch') ?>', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                resultDiv.innerHTML = `
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> ${data.message}
                        <br><small><strong>AQI:</strong> ${data.data.aqi} - ${data.data.status}</small>
                    </div>
                `;
                
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                resultDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> ${data.message}
                    </div>
                `;
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-download"></i> Fetch Data';
            }
        } catch (error) {
            resultDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> Error fetching data. Please try again.
                </div>
            `;
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-download"></i> Fetch Data';
        }
    });
</script>
