<?php
use yii\helpers\Html;
$this->title = 'Company Dashboard';
?>

<style>
:root {
    --sidebar-blue: #0000fe;
    --deep-blue: #000066;
    --electric-blue: #1a1aff;
    --cyan-accent: #00d4ff;
    --purple-accent: #6600ff;
    --gradient-main: linear-gradient(135deg, #f0f2ff 0%, #e6ebff 50%, #dde4ff 100%);
    --gradient-card: linear-gradient(145deg, rgba(255,255,255,0.95), rgba(240,245,255,0.9));
    --gradient-blue: linear-gradient(135deg, var(--sidebar-blue), var(--electric-blue));
    --shadow-card: 0 8px 32px rgba(0, 0, 254, 0.1);
    --shadow-hover: 0 12px 48px rgba(0, 0, 254, 0.15);
    --border-radius: 20px;
    --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: var(--gradient-main);
    font-family: 'Inter', 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
    min-height: 100vh;
    color: #1a1a1a;
    line-height: 1.6;
}

.dashboard-wrapper {
    padding: 2rem;
    max-width: 1400px;
    margin: 0 auto;
    animation: fadeInUp 0.8s ease-out;
}

.dashboard-header {
    text-align: center;
    margin-bottom: 3rem;
    position: relative;
}

.dashboard-title {
    font-size: 3.5rem;
    font-weight: 800;
    background: var(--gradient-blue);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 1rem;
    position: relative;
    animation: slideInDown 1s ease-out;
}

.dashboard-title::after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 120px;
    height: 6px;
    background: var(--gradient-blue);
    border-radius: 3px;
    opacity: 0;
    animation: expandLine 1s ease-out 0.5s forwards;
}

.filters-section {
    background: var(--gradient-card);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(0, 0, 254, 0.1);
    border-radius: var(--border-radius);
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: var(--shadow-card);
    transition: var(--transition);
    animation: slideInLeft 0.8s ease-out 0.2s both;
}

.filters-section:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}

.filters-form {
    display: grid;
    grid-template-columns: auto 1fr auto 1fr auto;
    gap: 1.5rem;
    align-items: center;
    justify-content: center;
}

.filter-label {
    font-weight: 600;
    color: var(--deep-blue);
    font-size: 1.1rem;
    white-space: nowrap;
}

.filter-select {
    padding: 1rem 1.5rem;
    border: 2px solid rgba(0, 0, 254, 0.2);
    border-radius: 15px;
    background: rgba(255, 255, 255, 0.9);
    font-size: 1rem;
    font-weight: 500;
    color: var(--deep-blue);
    transition: var(--transition);
    min-width: 150px;
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%230000fe' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 1rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-right: 3rem;
}

.filter-select:focus {
    outline: none;
    border-color: var(--sidebar-blue);
    box-shadow: 0 0 0 4px rgba(0, 0, 254, 0.1);
    background-color: white;
}

.apply-btn {
    padding: 1rem 2.5rem;
    background: var(--gradient-blue);
    color: white;
    border: none;
    border-radius: 15px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    text-transform: uppercase;
    letter-spacing: 1px;
    position: relative;
    overflow: hidden;
}

.apply-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s ease-out;
}

.apply-btn:hover::before {
    left: 100%;
}

.apply-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0, 0, 254, 0.3);
}

.chart-section {
    background: var(--gradient-card);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(0, 0, 254, 0.1);
    border-radius: var(--border-radius);
    padding: 2.5rem;
    margin-bottom: 2rem;
    box-shadow: var(--shadow-card);
    position: relative;
    overflow: hidden;
    animation: slideInRight 0.8s ease-out 0.4s both;
}

.chart-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 6px;
    background: var(--gradient-blue);
    opacity: 0.8;
}

.chart-section:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}

.chart-container {
    position: relative;
    height: 500px;
    z-index: 1;
}

.status-section {
    animation: slideInUp 0.8s ease-out 0.6s both;
}

.status-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--deep-blue);
    margin-bottom: 2rem;
    text-align: center;
    position: relative;
}

.status-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
}

.status-card {
    background: var(--gradient-card);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(0, 0, 254, 0.1);
    border-radius: var(--border-radius);
    padding: 2rem;
    box-shadow: var(--shadow-card);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
    cursor: pointer;
}

.status-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--gradient-blue);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s ease-out;
}

.status-card:hover::before {
    transform: scaleX(1);
}

.status-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: var(--shadow-hover);
}

.status-card:nth-child(even) {
    background: linear-gradient(145deg, rgba(240,245,255,0.95), rgba(255,255,255,0.9));
}

.status-name {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--deep-blue);
    margin-bottom: 1rem;
    text-transform: capitalize;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.status-name::before {
    content: '';
    width: 12px;
    height: 12px;
    background: var(--sidebar-blue);
    border-radius: 50%;
    display: inline-block;
}

.status-count {
    font-size: 3rem;
    font-weight: 800;
    background: var(--gradient-blue);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1;
    animation: countUp 2s ease-out;
}

.data-visualization {
    position: absolute;
    top: 1rem;
    right: 1rem;
    width: 60px;
    height: 60px;
    opacity: 0.1;
    z-index: 0;
}

/* Dynamic animations based on data */
.high-volume {
    animation: pulse 2s ease-in-out infinite;
}

.medium-volume {
    animation: glow 3s ease-in-out infinite;
}

.low-volume {
    animation: subtle-float 4s ease-in-out infinite;
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-40px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(40px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes expandLine {
    from {
        width: 0;
        opacity: 0;
    }
    to {
        width: 120px;
        opacity: 1;
    }
}

@keyframes countUp {
    from {
        transform: scale(0.8);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

@keyframes pulse {
    0%, 100% {
        box-shadow: 0 8px 32px rgba(0, 0, 254, 0.1);
    }
    50% {
        box-shadow: 0 12px 48px rgba(0, 0, 254, 0.25);
    }
}

@keyframes glow {
    0%, 100% {
        border-color: rgba(0, 0, 254, 0.1);
    }
    50% {
        border-color: rgba(0, 0, 254, 0.3);
    }
}

@keyframes subtle-float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-5px);
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .dashboard-wrapper {
        padding: 1rem;
    }
    
    .dashboard-title {
        font-size: 2.5rem;
    }
    
    .filters-form {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .status-grid {
        grid-template-columns: 1fr;
    }
    
    .chart-container {
        height: 350px;
    }
}
</style>

<div class="dashboard-wrapper">
<div class="dashboard-header">
        <h1 class="dashboard-title"><?= Html::encode($this->title) ?></h1>
    </div>
	  <!-- Status Overview Section -->
   <?php
// Define models and their aliases
$models = [
    'BioethanolImports' => 'Bioethanol Imports',
    'GasolineImport' => 'Gasoline Import',
    'LmaPurchase' => 'LMA Purchase',
    'LmaFm' => 'LMA FM',
];

// Status fields
$statusFields = [20,21,0,9,10]; // adjust according to your database values
$statusRealName = ['Amended','Cancelled','Rejected','Pending','Approve'];

foreach ($models as $modelKey => $alias):
    // Compute status counts for this model
    $modelCounts = [];
    $totalCount = 0;
    foreach ($statusRealName as $status) {
        $count = $statusGrid[$modelKey][$status] ?? 0; // assuming $statusGrid[model][status] structure
        $modelCounts[$status] = $count;
        $totalCount += $count;
    }
?>
<section class="status-section" style="border:1px solid #ccc; padding:15px; margin-bottom:20px; border-radius:8px;">
    <h2 class="status-title" style="margin-bottom:10px; font-size:1.2rem; border-bottom:1px solid #ddd; padding-bottom:5px;">
        <?= Html::encode($alias) ?>
    </h2>

    <div class="status-grid" style="display:flex; gap:10px; flex-wrap:wrap;">
        <?php foreach ($modelCounts as $status => $count):
            $percentage = $totalCount > 0 ? ($count / $totalCount) * 100 : 0;
            $volumeClass = '';
            if ($percentage > 50) $volumeClass = 'high-volume';
            elseif ($percentage > 20) $volumeClass = 'medium-volume';
            else $volumeClass = 'low-volume';
        ?>
        <div class="status-card <?= $volumeClass ?>" style="flex:1 1 100px; border:1px solid #eee; border-radius:5px; padding:10px; text-align:center; position:relative;">
            <div class="status-name" style="font-weight:bold;"><?= ucfirst($status) ?></div>
            <div class="status-count" data-count="<?= $count ?>" style="font-size:1.2rem; margin:5px 0;"><?= $count ?></div>
            <svg class="data-visualization" viewBox="0 0 100 100" style="width:50px; height:50px; margin:auto; display:block;">
                <circle cx="50" cy="50" r="<?= max(10, min(45, $percentage)) ?>" fill="currentColor" opacity="0.3"/>
                <circle cx="50" cy="50" r="5" fill="var(--sidebar-blue)"/>
            </svg>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endforeach; ?>
    

    <!-- Dynamic Filters Section -->
    <section class="filters-section">
        <form method="get" class="filters-form">
         <label class="filter-label">Year:</label>
			<select name="year" class="filter-select form-select form-select-sm text-center" style="width:110px;">
				<?php 
					$currentYear = date('Y');
					$years = [$currentYear - 1, $currentYear, $currentYear + 1];
					foreach ($years as $y): 
				?>
					<option value="<?= $y ?>" <?= $y == $selectedYear ? 'selected' : '' ?>><?= $y ?></option>
				<?php endforeach; ?>
			</select>
            
            <label class="filter-label">Quarter:</label>
            <select name="quarter" class="filter-select">
                <option value="all" <?= $selectedQuarter === 'all' ? 'selected':'' ?>>All Quarters</option>
                <?php foreach($quarters as $q=>$label): ?>
                    <option value="<?= $q ?>" <?= $selectedQuarter == $q ? 'selected':'' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
            
            <button type="submit" class="apply-btn">Apply Filters</button>
        </form>
    </section>

    <!-- Data Visualization Section -->
    <section class="chart-section">
        <div class="chart-container">
            <canvas id="dashboardChart"></canvas>
        </div>
		<div class="d-flex justify-content-end mb-3" style="margin-top: 20px;">
			<a href="<?= \yii\helpers\Url::to([
					'site/export-csv',
					'year' => $selectedYear,
					'quarter' => $selectedQuarter
				]) ?>" 
				class="btn btn-sm btn-success">
				<i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Export CSV
			</a>
		</div>
    </section>

  
</div>

<?php
$this->registerJsFile('https://cdn.jsdelivr.net/npm/chart.js', ['position' => \yii\web\View::POS_HEAD]);

$labels = [];
$datasets = [];

if ($selectedQuarter === 'all') {
    $labels = array_keys(current($chartData)); // Q1-Q4
    
    // A more unique and contrasting color palette 🎨
    $colorPalette = [
        'rgba(255, 99, 132, 1)',  // Red
        'rgba(54, 162, 235, 1)',  // Blue
        'rgba(255, 206, 86, 1)',  // Yellow
        'rgba(75, 192, 192, 1)',  // Green
        'rgba(153, 102, 255, 1)', // Purple
        'rgba(255, 159, 64, 1)',  // Orange
        'rgba(201, 203, 207, 1)', // Grey
        'rgba(255, 0, 255, 1)',   // Magenta
        'rgba(0, 255, 255, 1)',   // Cyan
        'rgba(128, 0, 0, 1)',     // Maroon
    ];
    
    $colorIndex = 0;
    foreach ($chartData as $modelName => $data) {
        $color = $colorPalette[$colorIndex % count($colorPalette)];
        $datasets[] = [
            'label' => $modelName,
            'data' => array_values($data),
            'borderColor' => $color,
            'backgroundColor' => 'rgba(0,0,0,0)',
            'borderWidth' => 3,
            'pointRadius' => 6,
            'pointHoverRadius' => 8,
            'pointBackgroundColor' => $color,
            'pointBorderColor' => '#ffffff',
            'pointBorderWidth' => 2,
            'fill' => false,
            'tension' => 0.4
        ];
        $colorIndex++;
    }
    $chartType = 'line';
} else {
    $labels = array_keys($chartData);
    $dataValues = array_values($chartData);
    $maxValue = max($dataValues);
    
    // Dynamic colors based on data intensity, but using a more unique hue range
    $backgroundColors = [];
    $borderColors = [];
    
    foreach ($dataValues as $value) {
        $intensity = $maxValue > 0 ? $value / $maxValue : 0;
        // Adjusting the hue to a wider, more unique spectrum
        $hue = 240 + ($intensity * 120); // Blue to red gradient
        $alpha = 0.6 + ($intensity * 0.4);
        
        $backgroundColors[] = "hsla($hue, 80%, 60%, $alpha)";
        $borderColors[] = "hsla($hue, 80%, 50%, 1)";
    }
    
    $datasets[] = [
        'label' => 'Import Volume',
        'data' => $dataValues,
        'backgroundColor' => $backgroundColors,
        'borderColor' => $borderColors,
        'borderWidth' => 2,
        'borderRadius' => 12,
        'borderSkipped' => false,
    ];
    $chartType = 'bar';
}

$labelsJson = json_encode($labels);
$datasetsJson = json_encode($datasets);

$js = <<<JS
// Enhanced Chart Configuration
var ctx = document.getElementById('dashboardChart').getContext('2d');

var chart = new Chart(ctx, {
    type: '$chartType',
    data: {
        labels: $labelsJson,
        datasets: $datasetsJson
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: {
            duration: 2000,
            easing: 'easeInOutQuart',
        },
        plugins: {
            legend: { 
                position: 'top',
                labels: {
                    color: '#000066',
                    font: {
                        size: 14,
                        weight: 'bold'
                    },
                    padding: 20,
                    usePointStyle: true,
                    pointStyle: 'circle'
                }
            },
            title: { 
                display: true, 
                text: 'Import Volume Analysis - $selectedYear',
                color: '#000066',
                font: {
                    size: 18,
                    weight: 'bold'
                },
                padding: 30
            },
            tooltip: {
                backgroundColor: 'rgba(255, 255, 255, 0.95)',
                titleColor: '#000066',
                bodyColor: '#000066',
                borderColor: '#0000fe',
                borderWidth: 2,
                cornerRadius: 12,
                displayColors: true,
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': ' + context.parsed.y.toLocaleString() + ' units';
                    }
                }
            }
        },
        scales: {
            x: {
                grid: {
                    color: 'rgba(0, 0, 254, 0.1)'
                },
                ticks: {
                    color: '#000066',
                    font: {
                        weight: '600'
                    }
                }
            },
            y: { 
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 254, 0.1)'
                },
                ticks: {
                    color: '#000066',
                    callback: function(value) {
                        return value.toLocaleString();
                    }
                }
            }
        },
        onHover: function(event, elements) {
            event.native.target.style.cursor = elements.length > 0 ? 'pointer' : 'default';
        }
    }
});

// Animate status counts
function animateStatusCounts() {
    document.querySelectorAll('.status-count').forEach(function(element) {
        var target = parseInt(element.getAttribute('data-count'));
        var current = 0;
        var increment = Math.ceil(target / 50);
        var timer = setInterval(function() {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            element.textContent = current.toLocaleString();
        }, 30);
    });
}

// Start animations
setTimeout(animateStatusCounts, 1000);

// Add loading state management
document.querySelector('.filters-form').addEventListener('submit', function() {
    document.querySelector('.chart-section').style.opacity = '0.6';
    document.querySelector('.apply-btn').textContent = 'Loading...';
});
JS;

$this->registerJs($js);
?>