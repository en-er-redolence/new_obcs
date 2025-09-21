<?php

use hail812\adminlte\widgets\Menu;
use yii\helpers\Html;
use yii\helpers\Url;
use common\models\User;

$user = Yii::$app->user->identity;
$companyCode = $user->companyAssigned->company_code ?? '';
$clientType = $user->companyAssigned->client_type_fkid ?? null;

if (!Yii::$app->user->isGuest): ?>

<aside class="main-sidebar elevation-4">

    <!-- Brand Logo -->
	<div style="border-bottom: solid 1px; color: gray;">
    <a href="<?= Yii::$app->homeUrl ?>" class="brand-link text-decoration-none">
        <img src="<?= Url::to('@web/img/oimb-logo.jpg') ?>"
             class="brand-image img-circle elevation-3"
             style="width:35px;height:35px;opacity:.9;">
        <span class="brand-text font-weight-light">
            <?= Html::encode($companyCode) ?>
        </span>
    </a>
	</div>
    <div class="sidebar">

        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex" style="border-bottom: solid 1px gray;">
            <div class="image">
                <img src="<?= Url::to('@web/img/doe-logo.jpg') ?>"
                     class="img-circle elevation-2"
                     alt="DOE Logo">
            </div>
            <div class="info">
                <a href="#" class="d-block text-light text-decoration-none">
                    <?= Html::encode($user->fullname) ?>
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
                    ['label' => 'Dashboard', 'icon' => 'fas fa-tachometer-alt', 'url' => ['/site/index']],
                    ['label' => 'Calculator', 'icon' => 'fas fa-calculator', 'url' => ['/calculator/index']],
					['label' => 'Gasoline Imports', 'icon' => 'fas fa-ship', 'url' => ['/gasoline-import/index']],
                    /* [
                        'label' => 'Gasoline',
                        'icon' => 'fas fa-gas-pump',
                        'url' => '#',
                        'items' => [
                            ['label' => 'E10 Sales', 'icon' => 'fas fa-chart-line', 'url' => ['/projected-sales/index']],
                            ['label' => 'Inventory', 'icon' => 'fas fa-clipboard-list', 'url' => ['/inventory/index']],
                            ['label' => 'Gasoline Imports', 'icon' => 'fas fa-ship', 'url' => ['/gasoline-import/index']],
                        ],
                    ], */
                    [
                        'label' => 'LMA',
                        'icon' => 'fas fa-industry',
                        'url' => '#',
                        'items' => [
                            ['label' => 'LMA Force Majeure', 'icon' => 'fas fa-exclamation-triangle', 'url' => ['/lma-fm/index']],
                            ['label' => 'LMA Purchases', 'icon' => 'fas fa-cart-plus', 'url' => ['/lma-purchase/index']],
                        ],
                    ],
                    ['label' => 'Bioethanol Imports', 'icon' => 'fas fa-ship', 'url' => ['/bioethanol-imports/index']],
                ],
            ]) ?>

            <?php if ($clientType === 2): ?>
                <?= Menu::widget([
                    'options' => ['class' => 'nav nav-pills nav-sidebar flex-column mt-2'],
                    'items' => [
                        ['label' => 'Refinery Production', 'icon' => 'fas fa-industry', 'url' => ['/refinery/index']],
                    ],
                ]) ?>
            <?php endif; ?>
			
        </nav>
    </div>
</aside>

<style>
    /* Sidebar background blue */
    .main-sidebar {
        background-color: #0000fe !important; /* Bootstrap Primary Blue */
        color: #fff;
    }

    /* Brand text and user text */
    .brand-text,
    .user-panel .info a {
        color: #fff !important;
    }

    /* Active menu item */
    .nav-sidebar .nav-link.active {
        background-color: #1E90FF !important; /* Darker Blue */
        color: #fff !important;
    }

    /* Hover effect */
    .nav-sidebar .nav-link:hover {
        background-color: #3A57E8 !important; /* Medium Blue */
        color: #fff !important;
    }

    /* Submenu indentation */
    .nav-sidebar .nav-treeview {
        padding-left: 25px;
    }
    .nav-sidebar .nav-treeview .nav-treeview {
        padding-left: 40px;
    }
</style>

<?php endif; ?>