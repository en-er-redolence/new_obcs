{# registrationApproved-text.php #}
Hi <?= Yii::$app->user->identity->username ?>,

Your registration has been approved. Login here:
<?= $loginUrl ?>

Welcome aboard!