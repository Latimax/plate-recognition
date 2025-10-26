<?php
$pageTitle = "Dashboard";
include "header.php";
include "sidebar.php";
?>
<!--  Header End -->

<div class="container-fluid">
  <!-- KPIs -->
  <div class="row gy-4">
    <div class="col-6 col-lg-3">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1">Total Plates</p>
              <h4 id="kpi-plates">—</h4>
            </div>
            <iconify-icon icon="solar:number-square-bold-duotone" class="fs-1 text-primary"></iconify-icon>
          </div>
          <small class="text-muted">All plate records</small>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1">Whitelist / Blacklist</p>
              <h4><span id="kpi-whitelist">—</span> / <span id="kpi-blacklist">—</span></h4>
            </div>
            <iconify-icon icon="solar:shield-check-bold-duotone" class="fs-1 text-success"></iconify-icon>
          </div>
          <small class="text-muted">Security lists</small>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1">Vehicles</p>
              <h4 id="kpi-vehicles">—</h4>
            </div>
            <iconify-icon icon="solar:car-bold-duotone" class="fs-1 text-info"></iconify-icon>
          </div>
          <small class="text-muted">Registered vehicles</small>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted mb-1">Users</p>
              <h4 id="kpi-users">—</h4>
            </div>
            <iconify-icon icon="solar:users-group-two-rounded-bold-duotone" class="fs-1 text-warning"></iconify-icon>
          </div>
          <small class="text-muted">Active accounts</small>
        </div>
      </div>
    </div>
  </div>

  <!-- Charts + Tips -->
  <div class="row mt-4">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title d-flex align-items-center gap-2 mb-4">
            Plate Status Breakdown
            <span><iconify-icon icon="solar:question-circle-bold" class="fs-6 text-muted"
              data-bs-toggle="tooltip" data-bs-title="Distribution of plate statuses"></iconify-icon></span>
          </h5>
          <div id="chart-plates-status"></div>
        </div>
      </div>

      <div class="card mt-4">
        <div class="card-body">
          <h5 class="card-title d-flex align-items-center gap-2 mb-4">
            Vehicles by Make (Top 8)
            <span><iconify-icon icon="solar:question-circle-bold" class="fs-6 text-muted"
              data-bs-toggle="tooltip" data-bs-title="Most common vehicle makes"></iconify-icon></span>
          </h5>
          <div id="chart-vehicles-make"></div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card">
        <div class="card-body text-center">
          <img src="assets/images/backgrounds/product-tip.png" alt="image" class="img-fluid" width="205">
          <h4 class="mt-4">Manage Your Registry</h4>
          <p class="card-subtitle mt-2 mb-3">
            Keep plates and vehicles up to date. Use <a href="plates.php">Plates</a> to set whitelist/blacklist and <a href="vehicles.php">Vehicles</a> to attach metadata.
          </p>
        </div>
      </div>

      <div class="card mt-4">
        <div class="card-body">
          <h5 class="card-title mb-4">Users by Role</h5>
          <div id="chart-users-role"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Items -->
  <div class="row mt-4">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title mb-0">Recent Plates</h5>
            <a href="plates.php" class="btn btn-sm btn-outline-primary rounded-pill">Manage Plates</a>
          </div>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead class="table-light">
                <tr>
                  <th>Plate</th>
                  <th>Status</th>
                  <th>Country/State</th>
                  <th>Created</th>
                </tr>
              </thead>
              <tbody id="recent-plates-body">
                <tr><td colspan="4" class="text-center text-muted py-4">Loading…</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>

<!-- Charts: ApexCharts CDN -->
<script src="assets/js/apexcharts.js"></script>
<script>
(() => {
  if (window.bootstrap) {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
  }

  // Charts
  const chartPlatesStatus = new ApexCharts(document.querySelector("#chart-plates-status"), {
    chart: { type: "donut", height: 260 },
    labels: [], series: [], legend: { position: "bottom" },
    noData: { text: "Loading..." }
  }); chartPlatesStatus.render();

  const chartVehiclesMake = new ApexCharts(document.querySelector("#chart-vehicles-make"), {
    chart: { type: "bar", height: 280, toolbar: { show: false }},
    series: [{ name: "Vehicles", data: [] }],
    xaxis: { categories: [] },
    plotOptions: { bar: { borderRadius: 4 } },
    noData: { text: "Loading..." }
  }); chartVehiclesMake.render();

  const chartUsersRole = new ApexCharts(document.querySelector("#chart-users-role"), {
    chart: { type: "pie", height: 260 },
    labels: [], series: [], legend: { position: "bottom" },
    noData: { text: "Loading..." }
  }); chartUsersRole.render();

  // Metrics
  fetch('api/dashboard_metrics_basic.php')
    .then(r => r.json())
    .then(d => {
      // KPIs
      document.getElementById('kpi-plates').textContent = d.kpis.total_plates ?? '0';
      document.getElementById('kpi-whitelist').textContent = d.kpis.whitelist ?? '0';
      document.getElementById('kpi-blacklist').textContent = d.kpis.blacklist ?? '0';
      document.getElementById('kpi-vehicles').textContent = d.kpis.vehicles ?? '0';
      document.getElementById('kpi-users').textContent = d.kpis.users ?? '0';

      // Charts
      chartPlatesStatus.updateOptions({ labels: d.series.plates_status.labels });
      chartPlatesStatus.updateSeries(d.series.plates_status.values);

      chartVehiclesMake.updateOptions({ xaxis: { categories: d.series.vehicles_make.labels }});
      chartVehiclesMake.updateSeries([{ name: "Vehicles", data: d.series.vehicles_make.values }]);

      chartUsersRole.updateOptions({ labels: d.series.users_role.labels });
      chartUsersRole.updateSeries(d.series.users_role.values);
    })
    .catch(console.error);

  // Recent plates
  fetch('api/recent_plates.php')
    .then(r => r.json())
    .then(d => {
      const tbody = document.getElementById('recent-plates-body');
      tbody.innerHTML = '';
      (d.results || []).forEach(row => {
        const badge =
          row.status === 'blacklist' ? 'danger' :
          row.status === 'watchlist' ? 'warning' :
          row.status === 'whitelist' ? 'success' : 'secondary';

        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td><strong>${row.plate_text}</strong></td>
          <td><span class="badge bg-${badge} text-uppercase">${row.status || 'unknown'}</span></td>
          <td>${row.country_code || '—'} ${row.state_code ? ('/ ' + row.state_code) : ''}</td>
          <td>${row.created_at}</td>
        `;
        tbody.appendChild(tr);
      });
      if (!d.results || !d.results.length) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">No plates yet.</td></tr>';
      }
    })
    .catch(console.error);
})();
</script>
