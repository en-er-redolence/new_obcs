<?php
use hail812\adminlte\widgets\Menu;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */

$user = Yii::$app->user->identity;
$isAdmin = !Yii::$app->user->isGuest && $user->role === 'admin';
?>

<?php if ($isAdmin): ?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Brand Logo -->
    <a href="<?= Yii::$app->homeUrl ?>" class="brand-link" style="text-decoration:none; color:#c2c7d0;">
        <img src="<?= Url::to('@web/img/oimb-logo.jpg') ?>" 
             class="brand-image img-circle elevation-3"
             style="width:35px; height:35px; opacity:.8;" 
             alt="OIMB Logo">
        <span class="brand-text font-weight-light">AdminOBCS</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= Url::to('@web/img/doe-logo.jpg') ?>" 
                     class="img-circle elevation-2" 
                     alt="DOE Logo">
            </div>
            <div class="info">
                <a href="#" class="d-block">
                    <?= Html::encode($user->username) ?>
                </a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <?= Menu::widget([
                'options' => [
                    'class' => 'nav nav-pills nav-sidebar flex-column',
                    'data-widget' => 'treeview',
                    'role' => 'menu',
                    'data-accordion' => 'false',
                ],
                'items' => [
                    ['label' => 'Dashboard', 'icon' => 'tachometer-alt', 'url' => ['/site/index']],
					['label' => 'Amendments', 'icon' => 'fas fa-edit', 'url' => ['/amendments/index']],
					['label' => 'Bioethanol Imports', 'icon' => 'fas fa-ship', 'url' => ['/bioethanol-imports/index']],
                    [
                        'label' => 'Admin',
                        'icon' => 'user-shield',
                        'url' => '#',
                        'items' => [
                            ['label' => 'Users', 'icon' => 'fas fa-users', 'url' => ['/user/index']],
                            ['label' => 'Roles', 'icon' => 'key', 'url' => ['/auth-item/index']],
                            ['label' => 'Company', 'icon' => 'building', 'url' => ['/company/index']],
                        ],
                    ],
                    [
                        'label' => 'Gasoline',
                        'icon' => 'gas-pump',
                        'url' => '#',
                        'items' => [
                            ['label' => 'Gasoline Imports', 'icon' => 'fas fa-ship', 'url' => ['/gasoline-import/index']],
                            ['label' => 'Refinery Production', 'icon' => 'fas fa-industry', 'url' => ['/refinery/index']],
                        ],
                    ],
                    [
                        'label' => 'LMA',
                        'icon' => 'gas-pump',
                        'url' => '#',
                        'items' => [
                            ['label' => 'LMA Assigned', 'icon' => 'gas-pump', 'url' => ['/lma/index']],
                            ['label' => 'LMA Force Majeure', 'icon' => 'exclamation-triangle', 'url' => ['/lma-fm/index']],
                            ['label' => 'LMA Purchases', 'icon' => 'fas fa-cart-plus', 'url' => ['/lma-purchase/index']],
                        ],
                    ],
                    ['label' => 'Settings', 'icon' => 'cogs', 'url' => ['/settings/index']],
                ],
            ]) ?>
        </nav>
    </div>
    <!-- /.sidebar -->
</aside>
<?php endif; ?>