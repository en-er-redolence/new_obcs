<?php
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use common\models\User;
use common\helpers\YearHelper;

$this->title = 'Online Bioethanol Calculation System';
$this->params['breadcrumbs'] = [['label' => $this->title]];

$clientType = Yii::$app->user->identity->companyAssigned->client_type_fkid;
?>

<?php
// External resources: Font Awesome (CDN) and Google Font (Inter)
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css', ['depends' => [\yii\web\YiiAsset::class]]);
$this->registerCssFile('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
?>

<?php
// Inline CSS for this page (you can move to frontend/web/css/custom.css and register it instead)
$this->registerCss(<<<'CSS'
:root{
  --card-radius: 12px;
  --muted: #6b7280;
  --accent: #0b5ed7; /* button primary tone */
  --save-btn: #d35400;
  --bio-ethanol: #3FA34D;
  --bio-imports: #A3E635;
  --gasoline: #EA580C;
}

body {
  font-family: 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
  color: #1f2937;
}

/* Page wrapper */
.obcs-form {
  padding: 28px;
}

/* Card */
.report-form {
  border-radius: var(--card-radius);
  overflow: hidden;
  background: linear-gradient(180deg, rgba(255,255,255,0.96), #ffffff);
  box-shadow: 0 10px 30px rgba(17,24,39,0.06);
  border: 0;
}

/* Header title */
.report-form .card-body h1 {
  font-size: 1.5rem;
  font-weight: 700;
  margin-bottom: 1rem;
  color: #0f172a;
}

/* Filters row (year / quarter) */
.filters {
  display:flex;
  gap: .75rem;
  align-items:center;
  justify-content:center;
  flex-wrap:wrap;
  margin-bottom:1rem;
}
.filters label { font-weight:600; color:var(--muted); font-size:.95rem; margin:0 .25rem 0 0; }

/* Info boxes (cards) */
.info-box {
  border-radius: .75rem;
  overflow: hidden;
  transition: transform .18s ease, box-shadow .18s ease;
  height: 100%;
  display:flex;
  flex-direction:column;
  background: #fff;
}
.info-box:hover { transform: translateY(-6px); box-shadow: 0 16px 40px rgba(2,6,23,0.06); }

/* Header banners for each info box */
.info-box .info-box-banner{
  display:flex;
  align-items:center;
  gap:.5rem;
  padding:.8rem 1rem;
  color:#fff;
  font-weight:700;
  font-size:0.95rem;
}
.info-box .info-box-banner i{ font-size:1rem; }

/* Content */
.info-box .info-box-content {
  padding: 1rem;
  display:flex;
  flex-direction:column;
  gap:.5rem;
  flex:1 1 auto;
}

/* Row for label+input */
.info-row { display:flex; align-items:center; justify-content:space-between; gap:1rem; }
.info-row label { font-size:.9rem; color: #374151; margin:0; width: 58%; }
.info-row .small-input { width: 110px; }

/* Buttons */
.btn-save {
  background: var(--save-btn);
  color: #fff;
  border-color: var(--save-btn);
  border-radius: .5rem;
  padding:.45rem .8rem;
}
.btn-save:disabled { opacity:.6; cursor:not-allowed; }

/* Controls area */
.controls { display:flex; gap:.5rem; justify-content:center; align-items:center; flex-wrap:wrap; margin-top:1rem; }

/* Status text blinking */
.status-positive { color: #059669; font-weight:700; }
.status-negative { color: #dc2626; font-weight:700; }

/* Loader */
.ajax-loader {
  position: fixed;
  inset: 0;
  display: none;
  align-items: center;
  justify-content: center;
  background: rgba(255,255,255,0.75);
  z-index: 99999;
}
.ajax-loader .spinner {
  width: 64px;
  height: 64px;
  border-radius: 50%;
  border: 6px solid rgba(15,23,42,0.08);
  border-top-color: var(--accent);
  animation: spin 0.85s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* Watermark (if you want to enable image, update URL) */
.watermark-div { position:relative; }
.watermark-div::before {
  content: '';
  position:absolute; inset:0;
  background-repeat:no-repeat;
  background-position:center;
  background-size:contain;
  opacity:0.05;
  pointer-events:none;
  z-index:0;
}

/* Responsiveness tweaks */
@media (max-width: 767px){
  .info-row label{ width: 55%; font-size:.88rem; }
  .info-row .small-input{ width: 95px; }
  .filters { justify-content:center; }
}
CSS
);
?>

<!-- Page body -->
<div id="error-message"></div>

<!-- Loader -->
<div id="ajax-loader" class="ajax-loader" aria-hidden="true">
  <div class="spinner" role="status" aria-hidden="true"></div>
</div>

<div class="container-fluid obcs-form">
  <div class="card report-form watermark-div">
    <div class="card-body">

      <!-- Title -->
      <h1 class="text-center"><?= Html::encode($this->title) ?></h1>

      <!-- Filters: Year / Quarter -->
      <div class="filters">
        <label for="year">Year:</label>
        <?= Html::dropDownList(
            'year',
            date('Y'),
            YearHelper::getYearOptions(),
            [
              'id' => 'year',
              'class' => 'form-select form-select-sm text-center',
              'style' => 'width:110px;'
            ]
        ) ?>

        <label for="quarter" class="ms-2">Quarter:</label>
        <select id="quarter" name="quarter" class="form-select form-select-sm text-center" style="width:100px;">
          <option value="1">1</option>
          <option value="2">2</option>
          <option value="3">3</option>
          <option value="4">4</option>
        </select>

        <div id="txtDate" class="text-muted small ms-3"></div>
      </div>

      <!-- Cards row -->
      <div id="whole-form" class="row gx-3 gy-3">

        <!-- Local Bioethanol -->
        <div  class="col-lg-4 col-md-6 col-12">
          <div class="info-box">
            <div class="info-box-banner" style="background: linear-gradient(90deg, var(--bio-ethanol), #2f8b3f);">
              <i class="fas fa-seedling"></i>
              <span>Local Bioethanol</span>
            </div>

            <div class="info-box-content">
              <form class="d-flex flex-column h-100" action="your-action-url" method="post">
                <div class="info-row mb-2">
                  <label for="txtLMA">Issued LMA (kL)</label>
                  <input type="text" id="txtLMA" class="form-control form-control-sm small-input" disabled>
                </div>

                <div class="info-row mb-2">
                  <label for="txtLMAFM">LMA-FM (kL)</label>
                  <input type="text" id="txtLMAFM" class="form-control form-control-sm small-input" disabled>
                </div>

                <div class="info-row mb-2">
                  <label for="txtLMAPur">Total LMA Purchased (kL)</label>
                  <input type="text" id="txtLMAPur" class="form-control form-control-sm small-input" disabled>
                </div>

                <div class="info-row mb-2">
                  <label for="txtLMABal">LMA Balance (kL)</label>
                  <input type="text" id="txtLMABal" class="form-control form-control-sm small-input" disabled>
                </div>

                <div class="info-row mb-2">
                  <label for="txtAddLMA">Add Local Purchase</label>
                  <input type="text" id="txtAddLMA" class="form-control form-control-sm small-input">
                </div>

                <div class="mt-auto d-flex justify-content-end">
                  <button type="button" id="btnSaveLMA" class="btn btn-save btn-sm">
                    <i class="fas fa-save me-1"></i> Save
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Bioethanol Imports -->
        <div class="col-lg-4 col-md-6 col-12">
          <div class="info-box">
            <div class="info-box-banner" style="background: linear-gradient(90deg, #86efac, #4ade80); color:#0b3f12;">
              <i class="fas fa-shipping-fast"></i>
              <span>Bioethanol Imports</span>
            </div>

            <div class="info-box-content" id="bio-import-form">
              <form action="your-action-url" method="post" class="d-flex flex-column h-100">
                <div class="info-row mb-2">
                  <label for="txtAllowBioImport">Allowable Import (kL)</label>
                  <input type="text" id="txtAllowBioImport" class="form-control form-control-sm small-input" disabled>
                </div>

                <div class="info-row mb-2">
                  <label for="txtBioImport">Total Import (kL)</label>
                  <input type="text" id="txtBioImport" class="form-control form-control-sm small-input" disabled>
                </div>

                <div class="info-row mb-2">
                  <label for="txtBioImportBal">Import Balance (kL)</label>
                  <input type="text" id="txtBioImportBal" class="form-control form-control-sm small-input" disabled>
                </div>

                <div class="info-row mb-2">
                  <label for="txtAddBioImport">Add Import (kL)</label>
                  <input type="text" id="txtAddBioImport" class="form-control form-control-sm small-input">
                </div>

                <div class="mt-auto d-flex justify-content-end">
                  <button type="button" id="btnSaveImport" class="btn btn-save btn-sm" disabled>
                    <i class="fas fa-save me-1"></i> Save
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Gasoline -->
        <div class="col-lg-4 col-md-6 col-12">
          <div class="info-box">
            <div class="info-box-banner" style="background: linear-gradient(90deg, var(--gasoline), #d35400);">
              <i class="fas fa-gas-pump"></i>
              <span>Gasoline</span>
            </div>

            <div class="info-box-content">
              <form action="your-action-url" method="post" class="d-flex flex-column h-100">
                <!--<div class="info-row mb-2">
                  <label for="txtProjSales">Projected E10 Sales</label>
                  <input type="text" id="txtProjSales" class="form-control form-control-sm small-input" disabled>
                </div>

                <div class="info-row">
                  <label for="txtInventory">Beginning Inventory</label>
                  <input type="text" id="txtInventory" class="form-control form-control-sm small-input" disabled>
                </div>
				-->
                <div class="info-row mb-2 ">
                  <label for="txtGasImport">Total Gasoline Imports (kL)</label>
                  <input type="text" id="txtGasImport" class="form-control form-control-sm small-input" disabled>
                </div>

                <?php if ($clientType === 2): ?>
                <div class="info-row mb-2">
                  <label for="txtRefinery">Refinery Product (kL)</label>
                  <input type="text" id="txtRefinery" class="form-control form-control-sm small-input" disabled>
                </div>
                <?php endif; ?>

                <div class="info-row mb-2">
                  <label for="txtAddGasoline">Add Import (kL)</label>
                  <input type="text" id="txtAddGasoline" class="form-control form-control-sm small-input">
                </div>

                <div class="mt-auto d-flex justify-content-end">
                  <button type="button" id="btnSaveGasoline" class="btn btn-save btn-sm">
                    <i class="fas fa-save me-1"></i> Save
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

      </div> <!-- /.row -->

      <!-- Status messages -->
      <div class="mt-4 text-center" >
        <div id="blinking-text-positive" class="status-positive" style="display:none;">IMPORTATION IS ACCEPTABLE!!!</div>
        <div id="blinking-text-negative" class="status-negative" style="display:none;">IMPORTATION IS NOT ALLOWED!!!</div>
      </div>

      

    </div> <!-- /.card-body -->
  </div> <!-- /.card -->
  <!-- Actions -->
      <div class="controls mt-3" >
        <button type="button" id="btn-calculate" class="btn btn-primary btn-sm">
          <i class="fas fa-calculator me-1"></i> Calculate
        </button>
        <button type="button" id="btn-restore" class="btn btn-outline-secondary btn-sm">
          <i class="fas fa-undo me-1"></i> Restore
        </button>
        <?= Html::resetButton('<i class="bi bi-arrow-counterclockwise"></i> Clear', [
            'type' => 'reset',
            'class' => 'btn btn-outline-secondary btn-sm',
            'id' => 'btnReset'
        ]) ?>
      </div>
</div> <!-- /.container-fluid -->

<?php
// JavaScript - I kept your logic intact and only left interactions as-is.
// I replaced loader .show()/.hide() usage with same selectors so it works with the CSS above.
$ajaxUrl = Url::to(['calculator/get-oil-data']);
$createLMAUrl = Url::to(['lma-purchase/create']);
$createGasolineUrl = Url::to(['gasoline-import/create']);
$createBioImportUrl = Url::to(['bioethanol-imports/create']);

$js = <<<JS
// ====================== GLOBAL VARIABLES ======================
var bgIntervalPositive = null, textIntervalPositive = null;
var bgIntervalNegative = null, textIntervalNegative = null;

var togglePositive = false, blinkTextPositive = false;
var toggleNegative = false, blinkTextNegative = false;

var color1 = 'rgba(255, 255, 0, 0.5)'; // yellow
var color2 = 'rgba(255, 255, 255, 0.5)'; // white
var color3 = 'rgba(255, 0, 0, 0.5)';   // red

var lastAjaxData = null; //default value from ajax

function showLoader(){ $('#ajax-loader').fadeIn(120); }
function hideLoader(){ $('#ajax-loader').fadeOut(120); }

// ====================== BLINKING FUNCTIONS ======================
function startBlinkingPositive() {
    stopBlinkingPositive();
    bgIntervalPositive = setInterval(function() {
        $('#bio-import-form').css('background-color', togglePositive ? color1 : color2);
        togglePositive = !togglePositive;
    }, 700);

    textIntervalPositive = setInterval(function() {
        $('#blinking-text-positive').toggle();
    }, 700);
}

function stopBlinkingPositive() {
    clearInterval(bgIntervalPositive);
    clearInterval(textIntervalPositive);
    bgIntervalPositive = textIntervalPositive = null;
    togglePositive = false;
    $('#blinking-text-positive').hide();
    $('#bio-import-form').css('background-color', '');
}

function startBlinkingNegative() {
    stopBlinkingNegative();
    bgIntervalNegative = setInterval(function() {
        $('#bio-import-form').css('background-color', toggleNegative ? color3 : color2);
        toggleNegative = !toggleNegative;
    }, 700);

    textIntervalNegative = setInterval(function() {
        $('#blinking-text-negative').toggle();
    }, 700);
}

function stopBlinkingNegative() {
    clearInterval(bgIntervalNegative);
    clearInterval(textIntervalNegative);
    bgIntervalNegative = textIntervalNegative = null;
    toggleNegative = false;
    $('#blinking-text-negative').hide();
    $('#bio-import-form').css('background-color', '');
}

function stopAllBlinking() {
    stopBlinkingPositive();
    stopBlinkingNegative();
}



// Restore default (AJAX) values
$('#btn-restore').click(function() {
    if (lastAjaxData) {
        $('#txtLMA').val(lastAjaxData.report_lma);
        $('#txtLMAFM').val(lastAjaxData.report_LmaFm);
        $('#txtLMABal').val(lastAjaxData.report_LmaBal);
        $('#txtBioImport').val(lastAjaxData.report_BioImport);
        $('#txtBioImportBal').val(lastAjaxData.report_BioImportBal);
        $('#txtProjSales').val(lastAjaxData.report_ProjSales);
        $('#txtInventory').val(lastAjaxData.report_Inventory);
        $('#txtAllowBioImport').val(lastAjaxData.report_aib);
        $('#txtGasImport').val(lastAjaxData.report_gas_import);
        $('#txtDate').html(lastAjaxData.report_date);
        $('#txtLMAPur').val(lastAjaxData.report_lma_purchase);

        stopAllBlinking();
        $('#bio-import-form').css('background-color', '');
        $('#btnSaveImport').attr('disabled', true);
    } else {
        alert('No default data available. Please fetch data first.');
    }
});

// Reset form
$('#btnReset').click(function(e){
    e.preventDefault();
    $('.report-form input,#whole-form input, #bio-import-form input').val(0);
    stopAllBlinking();
    $('#bio-import-form').css('background-color', '');
    $('#btnSaveImport').attr('disabled', true);
    $('#btnSaveLMA').attr('disabled', true);
});

// Fetch report data via AJAX
function fetchReportData() {
    var year = $('#year').val();
    var quarter = $('#quarter').val();

    if (year && quarter) {
        $.ajax({
            url: '{$ajaxUrl}',
            type: 'POST',
            data: {year: year, quarter: quarter},
            beforeSend: function() { showLoader(); },
            success: function(response) {
                if (response.success) {
                    $('#txtLMA').val(response.data.report_lma);
                    $('#txtLMAFM').val(response.data.report_LmaFm);
                    $('#txtLMABal').val(response.data.report_LmaBal);
                    $('#txtBioImport').val(response.data.report_BioImport);
                    $('#txtBioImportBal').val(response.data.report_BioImportBal);
                    //$('#txtProjSales').val(response.data.report_ProjSales);
                    //$('#txtInventory').val(response.data.report_Inventory);
                    $('#txtAllowBioImport').val(response.data.report_aib);
                    $('#txtGasImport').val(response.data.report_gas_import);
                    $('#txtDate').html(response.data.report_date);
                    $('#txtLMAPur').val(response.data.report_lma_purchase);
                    $('#txtRefinery').val(response.data.report_refinery);

                    lastAjaxData = response.data;
                    stopAllBlinking();
                } else {
                    $('#txtLMA, #txtLMAFM, #txtLMABal').val('');
                    alert('No data found for this period.');
                }

                var lmaBal = parseFloat(response.data.report_LmaBal.replace(/,/g, ''));
                if(lmaBal <= 0) {
                    
                        $('#btnSaveImport').attr('disabled', true);
                   
                } else {
                    $('#btnSaveImport').attr('disabled', true);
                }
            },
            error: function(xhr, status, error) {
                $('#error-message').html('Error fetching data: ' + status + ' - ' + error + '\\n' + xhr.responseText);
            },
            complete: function() { hideLoader(); }
        });
    }
}

$('#year, #quarter').change(fetchReportData);

// Save buttons (redirects)
$('#btnSaveLMA').click(function() {
    var year = $('#year').val();
    var quarter = $('#quarter').val();
    var lma_purchase_volume = $('#txtAddLMA').val();
    if(lma_purchase_volume > 0) {
        var url = "{$createLMAUrl}?" + $.param({ year: year, quarter: quarter, lma_purchase_volume: lma_purchase_volume });
        window.location.href = url;
    } else alert('LMA Purchase volume should be greater than zero!');
});

$('#btnSaveImport').click(function() {
    var year = $('#year').val();
    var quarter = $('#quarter').val();
    var import_volume = $('#txtAddBioImport').val();
    if(import_volume > 0) {
        var url = "{$createBioImportUrl}?" + $.param({ year: year, quarter: quarter, import_volume: import_volume });
        window.location.href = url;
    } else alert('Bioethanol Import volume should be greater than zero!');
});

$('#btnSaveGasoline').click(function() {
    var year = $('#year').val();
    var quarter = $('#quarter').val();
    var gasoline_volume = $('#txtAddGasoline').val();
    if(gasoline_volume > 0) {
        var url = "{$createGasolineUrl}?" + $.param({ year: year, quarter: quarter, gasoline_volume: gasoline_volume });
        window.location.href = url;
    } else alert('Gasoline Import Volume should be greater than zero!');
});

// Calculation logic (preserved)
$('#btn-calculate').click(function() {
    let inputs = ['#txtAddLMA', '#txtLMAPur', '#txtAddBioImport'];
    inputs.forEach(id => {
        let val = parseFloat($(id).val().replace(/,/g,'')) || 0;
        $(id).val(val);
    });
	
	if (lastAjaxData) {
        $('#txtLMA').val(lastAjaxData.report_lma);
        $('#txtLMAFM').val(lastAjaxData.report_LmaFm);
        $('#txtLMABal').val(lastAjaxData.report_LmaBal);
        $('#txtBioImport').val(lastAjaxData.report_BioImport);
        $('#txtBioImportBal').val(lastAjaxData.report_BioImportBal);
        //$('#txtProjSales').val(lastAjaxData.report_ProjSales);
        //$('#txtInventory').val(lastAjaxData.report_Inventory);
        $('#txtAllowBioImport').val(lastAjaxData.report_aib);
        $('#txtGasImport').val(lastAjaxData.report_gas_import);
        $('#txtDate').html(lastAjaxData.report_date);
        $('#txtLMAPur').val(lastAjaxData.report_lma_purchase);
    }

    var year = parseFloat($('#year').val().replace(/,/g, ''));
    var quarter = parseFloat($('#quarter').val().replace(/,/g, ''));
	var assignedLMA = parseFloat($('#txtLMA').val().replace(/,/g, ''));
    var asLMA = parseFloat($('#txtAddLMA').val().replace(/,/g, ''));
    var lma_bal = parseFloat($('#txtLMABal').val().replace(/,/g, ''));
    var asBioImport = parseFloat($('#txtAddBioImport').val().replace(/,/g, ''));
    var bio_import_bal = parseFloat($('#txtBioImportBal').val().replace(/,/g, ''));
    var lma_purchased = parseFloat($('#txtLMAPur').val().replace(/,/g, ''));
    var import_purchased = parseFloat($('#txtBioImport').val().replace(/,/g, ''));
    var rep_date = new Date($('#txtDate').text().trim());
    var first_qtr_date = new Date('2025-02-21');
    var second_qtr_date = new Date('2025-05-21');
    var third_qtr_date = new Date('2025-08-21');
    var fourth_qtr_date = new Date('2025-11-21');

    if (isNaN(year) || isNaN(quarter) || isNaN(asLMA) || isNaN(lma_bal) || isNaN(bio_import_bal)) {
        alert('Please avoid missing values 1');
        return;
    }
	
	if(assignedLMA === 0 || bio_import_bal === 0 || $('#txtGasImport').val() === 0)
	{
		alert('607');
		$('#btnSaveImport').attr('disabled', true);
            stopAllBlinking();
            startBlinkingNegative();
		return;
	}
	
    var new_lma_bal = lma_bal - asLMA;
    lma_purchased = lma_purchased + asLMA;
    new_bio_import_bal = bio_import_bal - asBioImport;
    import_purchased = import_purchased + asBioImport;

    if (new_lma_bal <= 0) new_lma_bal = 0;

    $('#txtLMABal').val(new_lma_bal);
    $('#txtLMAPur').val(lma_purchased);
    $('#txtBioImportBal').val(new_bio_import_bal);
    $('#txtBioImport').val(import_purchased);
/* 
    if ((quarter === 1 && rep_date >= first_qtr_date) ||
        (quarter === 2 && rep_date >= second_qtr_date) ||
        (quarter === 3 && rep_date >= third_qtr_date) ||
        (quarter === 4 && rep_date >= fourth_qtr_date)) {

        if ((new_bio_import_bal >= 0) && (new_lma_bal <= 0)) {
			if(lma_bal >`0)
			{
				
			}
			else
			{
				
				$('#btnSaveImport').removeAttr('disabled');
				stopAllBlinking();
				startBlinkingPositive();
			}
            
        } else {
            $('#btnSaveImport').attr('disabled', true);
            stopAllBlinking();
            startBlinkingNegative();
        }

    } else {
        if ((lma_purchased >= import_purchased) && (asBioImport <= bio_import_bal)) {
            $('#btnSaveImport').removeAttr('disabled');
            stopAllBlinking();
            startBlinkingPositive();
        } else {
            if (asBioImport <= bio_import_bal) {
                $('#btnSaveImport').removeAttr('disabled');
                stopAllBlinking();
                startBlinkingPositive();
            } else {
                $('#btnSaveImport').attr('disabled', true);
                stopAllBlinking();
                startBlinkingNegative();
            }
        }
    } */
	
	if ((quarter === 1 && rep_date >= first_qtr_date) ||
		(quarter === 2 && rep_date >= second_qtr_date) ||
		(quarter === 3 && rep_date >= third_qtr_date) ||
		(quarter === 4 && rep_date >= fourth_qtr_date)) {

		if ((new_bio_import_bal >= 0) && (new_lma_bal <= 0)) {
			if (parseFloat(lma_bal) > 0) {
				$('#btnSaveImport').attr('disabled', true);
				stopAllBlinking();
				startBlinkingPositive();
				
			} else {
				$('#btnSaveImport').removeAttr('disabled');
				stopAllBlinking();
				startBlinkingPositive();
			}
		} else {
			$('#btnSaveImport').attr('disabled', true);
			stopAllBlinking();
			startBlinkingNegative();
			alert('688');
		}

	} else {
		if ((lma_purchased >= import_purchased) && (asBioImport <= bio_import_bal)) {
			$('#btnSaveImport').removeAttr('disabled');
			stopAllBlinking();
			startBlinkingPositive();
		} else {
			if (asBioImport <= bio_import_bal) {
				$('#btnSaveImport').removeAttr('disabled');
				stopAllBlinking();
				startBlinkingPositive();
			} else {
				$('#btnSaveImport').attr('disabled', true);
				stopAllBlinking();
				startBlinkingNegative();
				
				alert('706');
			}
		}
	}
});
JS;

$this->registerJs($js);
?>