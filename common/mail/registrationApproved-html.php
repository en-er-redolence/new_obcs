<!-- registrationApproved-html.php -->
<?php
/** @var $user \common\models\User */
/** @var $loginUrl string */
?>
<p>Hi! <?= htmlspecialchars(Yii::$app->user->identity->username, ENT_QUOTES, 'UTF-8') ?>,</p>
<p>Your account registration for OBCS has been <strong>approved</strong>. You can now log in:</p>
<p><a href="<?= htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') ?></a></p>
<p>Welcome aboard!</p>