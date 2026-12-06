<?php
/**
 * @var array $settings
 * @var Order $order
 */
?>
<?= CHtml::form(Yii::app()->createUrl('/tinkoffpay/payment/init', ['orderId' => $order->url]), 'get') ?>
<?= CHtml::endForm() ?>
