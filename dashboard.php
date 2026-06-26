<?php
require_once 'includes/auth.php';
require_once 'includes/db_connect.php';
require_login();

$page_title = "Dashboard";

// ---- Stat counts ----
$total_criminals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM criminals"))['c'];
$total_guilty     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM criminals WHERE case_status='Guilty'"))['c'];
$total_bailed     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM criminals WHERE case_status='Bailed'"))['c'];
$total_notguilty  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM criminals WHERE case_status='Not Guilty'"))['c'];
$total_undertrial = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM criminals WHERE case_status='Under Trial'"))['c'];
$total_officers   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role='police'"))['c'];

// ---- Crime category breakdown (Pie chart data) ----
$cat_query = "SELECT cc.category_name, COUNT(c.criminal_id) AS total
              FROM crime_categories cc
              LEFT JOIN criminals c ON c.crime_category_id = cc.category_id
              GROUP BY cc.category_id, cc.category_name
              ORDER BY total DESC";
$cat_result = mysqli_query($conn, $cat_query);
$cat_labels = [];
$cat_values = [];
while ($row = mysqli_fetch_assoc($cat_result)) {
    $cat_labels[] = $row['category_name'];
    $cat_values[] = (int)$row['total'];
}

// ---- Monthly trend (increasing/decreasing) for last 6 months ----
$trend_query = "SELECT DATE_FORMAT(arrest_date, '%Y-%m') AS ym, COUNT(*) AS total
                 FROM criminals
                 WHERE arrest_date IS NOT NULL
                 GROUP BY ym
                 ORDER BY ym ASC";
$trend_result = mysqli_query($conn, $trend_query);
$trend_labels = [];
$trend_values = [];
while ($row = mysqli_fetch_assoc($trend_result)) {
    $trend_labels[] = $row['ym'];
    $trend_values[] = (int)$row['total'];
}

// ---- Case status breakdown (for second pie/donut) ----
$status_labels = ['Guilty', 'Not Guilty', 'Bailed', 'Under Trial'];
$status_values = [$total_guilty, $total_notguilty, $total_bailed, $total_undertrial];

include 'includes/header.php';
?>
<div class="page-wrap">
    <div class="page-header">
        <div>
            <h1>Dashboard Overview</h1>
            <p class="subtitle">Welcome back, <?php echo e($_SESSION['full_name']); ?>. Here's the current state of all case records.</p>
        </div>
        <a href="add_criminal.php" class="btn btn-gold">+ Add New Record</a>
    </div>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'access_denied'): ?>
        <div class="alert alert-error">You do not have permission to access that page.</div>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-num"><?php echo $total_criminals; ?></span>
            <span class="stat-label">Total Records</span>
        </div>
        <div class="stat-card danger">
            <span class="stat-num"><?php echo $total_guilty; ?></span>
            <span class="stat-label">Found Guilty</span>
        </div>
        <div class="stat-card success">
            <span class="stat-num"><?php echo $total_notguilty; ?></span>
            <span class="stat-label">Not Guilty</span>
        </div>
        <div class="stat-card gold">
            <span class="stat-num"><?php echo $total_bailed; ?></span>
            <span class="stat-label">Bailed</span>
        </div>
        <div class="stat-card">
            <span class="stat-num"><?php echo $total_officers; ?></span>
            <span class="stat-label">Police Officers</span>
        </div>
    </div>

    <div class="charts-grid">
        <div class="panel">
            <h3>Crime Type Distribution</h3>
            <canvas id="crimePieChart" height="260"></canvas>
        </div>
        <div class="panel">
            <h3>Case Status Breakdown</h3>
            <canvas id="statusPieChart" height="260"></canvas>
        </div>
    </div>

    <div class="panel">
        <h3>Crime Trend Over Time (Arrests per Month)</h3>
        <?php if (count($trend_labels) > 0): ?>
            <canvas id="trendChart" height="100"></canvas>
        <?php else: ?>
            <p style="color:var(--gray-500); font-size:13px;">Not enough date data yet to plot a trend line.</p>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.4/chart.umd.min.js"></script>
<script>
const navyPalette = ['#0a1a3c','#c9a227','#5b9bd5','#b3261e','#1e6b3f','#a86a00','#374151','#8e44ad','#16697a','#6b7280'];

// Crime category pie chart
new Chart(document.getElementById('crimePieChart'), {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($cat_labels); ?>,
        datasets: [{
            data: <?php echo json_encode($cat_values); ?>,
            backgroundColor: navyPalette,
            borderColor: '#ffffff',
            borderWidth: 2
        }]
    },
    options: {
        plugins: {
            legend: { position: 'right', labels: { font: { size: 11 } } }
        }
    }
});

// Case status donut chart
new Chart(document.getElementById('statusPieChart'), {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($status_labels); ?>,
        datasets: [{
            data: <?php echo json_encode($status_values); ?>,
            backgroundColor: ['#b3261e', '#1e6b3f', '#a86a00', '#0a1a3c'],
            borderColor: '#ffffff',
            borderWidth: 2
        }]
    },
    options: {
        plugins: {
            legend: { position: 'right', labels: { font: { size: 11 } } }
        }
    }
});

<?php if (count($trend_labels) > 0): ?>
// Monthly trend line chart
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($trend_labels); ?>,
        datasets: [{
            label: 'Arrests',
            data: <?php echo json_encode($trend_values); ?>,
            borderColor: '#0a1a3c',
            backgroundColor: 'rgba(10,26,60,0.08)',
            fill: true,
            tension: 0.3,
            pointBackgroundColor: '#c9a227',
            pointRadius: 5
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
<?php endif; ?>
</script>
<?php include 'includes/footer.php'; ?>
