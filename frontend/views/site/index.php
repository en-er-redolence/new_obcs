<?php
use yii\helpers\Url;
$chartDataUrl = Url::to(['site/chart-data']);

$this->title = 'Dashboard';
$this->params['breadcrumbs'] = [['label' => $this->title]];

$chartDataUrl = Url::to(['site/chart-data']);
$excelUrl = Url::to(['site/export-excel']);
?>
<head>
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>


<script>
</script>
<body>
</body>