<?php
$isLoginPage = Yii::$app->controller->id === 'site' && Yii::$app->controller->action->id === 'login';
/** @var \yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\helpers\Url;
use common\models\User;

\hail812\adminlte3\assets\FontAwesomeAsset::register($this);
\hail812\adminlte3\assets\AdminLteAsset::register($this);

$this->registerCssFile('https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback');
//$this->registerCssFile('@web/css/custom.css');
$this->registerCssFile('@web/css/custom.css', [
    'depends' => [\hail812\adminlte3\assets\AdminLteAsset::class]
]);

$assetDir = Yii::$app->assetManager->getPublishedUrl('@vendor/almasaeed2010/adminlte/dist');
$publishedRes = Yii::$app->assetManager->publish('@vendor/hail812/yii2-adminlte3/src/web/js');
$this->registerJsFile($publishedRes[1] . '/control_sidebar.js', ['depends' => '\hail812\adminlte3\assets\AdminLteAsset']);
$this->params['homeUrl'] = Url::to(['/site/index']);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="hold-transition sidebar-mini">
<?php $this->beginBody() ?>

<div class="wrapper">

    <!-- Navbar -->
    <?php if (!$isLoginPage): ?>
        <nav class="main-header navbar navbar-expand navbar-white bg-white">

            <?php
            // Left menu
            $leftMenuItems = [
                [
                    'label' => '<i class="fas fa-bars"></i>',
                    'url' => '#',
                    'linkOptions' => ['class' => 'nav-link', 'data-widget' => 'pushmenu'],
                    'encode' => false,
                ],
                ['label' => 'Home', 'url' => ['/site/index']],
                ['label' => 'Contact Us', 'url' => ['/site/index']],
            ];

            echo Nav::widget([
                'options' => ['class' => 'navbar-nav me-auto'],
                'items' => $leftMenuItems,
            ]);

            // Right menu
            if (Yii::$app->user->isGuest) {
                $rightMenuItems = [['label' => 'Login', 'url' => ['/site/login']]];
            } else {
                $rightMenuItems = [

					// Fullscreen Icon
					'<li class="nav-item">
						<a href="#" class="nav-link" title="Toggle Fullscreen" onclick="toggleFullscreen(); return false;">
							<i class="fas fa-expand"></i>
						</a>
					</li>',

					// Logout Icon Button
					'<li class="nav-item" style="margin-right: 20px;">
						' . Html::beginForm(['/site/logout'], 'post') . '
						<button type="submit" class="nav-link btn btn-link p-0" title="Sign Out" style="color: inherit;">
							<i class="fas fa-sign-out-alt"></i>
						</button>
						' . Html::endForm() . '
					</li>',

					// User Dropdown
					/* [
						'label' => Html::encode(Yii::$app->user->identity->username),
						'items' => [
							['label' => 'Profile', 'url' => ['/user/profile']],
							'<div class="dropdown-divider"></div>',
							[
								'label' => Html::beginForm(['/site/logout'], 'post', ['class' => 'd-inline']) .
									Html::submitButton('Logout', ['class' => 'dropdown-item logout-btn']) .
									Html::endForm(),
								'encode' => false,
							],
						],
						'encode' => false,
					], */
				];
			}

            echo Nav::widget([
                'options' => ['class' => 'navbar-nav ms-auto custom-right-margin'],
                'items' => $rightMenuItems,
            ]);
            ?>

        </nav>
    <?php endif; ?>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <?php if (!$isLoginPage && !Yii::$app->user->isGuest): ?>
        <?= $this->render('_sidebar', ['assetDir' => $assetDir]) ?>
    <?php endif; ?>

    <!-- Content Wrapper -->
    <div class="content-wrapper">

        <!-- Content Header (Breadcrumbs + Full Name) -->
        <div class="content-header py-3">
			<div class="container-fluid d-flex justify-content-between align-items-center flex-wrap">
				
				<!-- Left: Breadcrumbs -->
				<div>
					<?= Breadcrumbs::widget([
						'links' => $this->params['breadcrumbs'] ?? [],
						'options' => ['class' => 'breadcrumb mb-0 bg-light px-3 py-2 rounded shadow-sm'],
					]) ?>
				</div>

				<!-- Right: Company Name Card -->
				<?php if (!Yii::$app->user->isGuest): ?>
					<div class="card bg-primary text-white border-0 shadow-sm mb-2">
						<div class="card-body py-2 px-4 text-center">
							<span class="fw-bold text-uppercase">
								<?= Html::encode(
									Yii::$app->user->identity->companyAssigned
										? Yii::$app->user->identity->companyAssigned->company_name
										: '(No Company)'
								) ?>
							</span>
						</div>
					</div>
				<?php endif; ?>

			</div>
		</div>

        <!-- Main content -->
        <div class="content">
            <div class="container-fluid">
                <?= Alert::widget() ?>
                <?= $content ?>
            </div>
        </div>
    </div>
    <!-- /.content-wrapper -->

    <!-- Control Sidebar -->
    <?= $this->render('control-sidebar') ?>

    <!-- Footer -->
    <?php if (!$isLoginPage): ?>
        <?= $this->render('footer') ?>
    <?php endif; ?>

</div>
<?php
$js = <<<JS
function toggleFullscreen() {
    const doc = document.documentElement;
    if (!document.fullscreenElement) {
        if (doc.requestFullscreen) {
            doc.requestFullscreen();
        } else if (doc.webkitRequestFullscreen) {
            doc.webkitRequestFullscreen();
        } else if (doc.msRequestFullscreen) {
            doc.msRequestFullscreen();
        }
    } else {
        if (document.exitFullscreen) {
            document.exitFullscreen();
        } else if (document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
        } else if (document.msExitFullscreen) {
            document.msExitFullscreen();
        }
    }
}
JS;
$this->registerJs($js, \yii\web\View::POS_END);
?>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
