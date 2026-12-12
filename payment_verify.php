<?php
require 'config.php';
if(empty($_SESSION['customer_id']) || empty($_SESSION['pending_online'])) exit('Payment session expired.');
$orderId=(int)$_SESSION['pending_online'];
$stmt=db()->prepare("SELECT * FROM orders WHERE id=? AND customer_id=?");$stmt->execute([$orderId,$_SESSION['customer_id']]);$order=$stmt->fetch();
if(!$order) exit('Order not found.');
$paymentId=$_POST['razorpay_payment_id']??'';$razorpayOrder=$_POST['razorpay_order_id']??'';$signature=$_POST['razorpay_signature']??'';
$expected=hash_hmac('sha256',$razorpayOrder.'|'.$paymentId,RAZORPAY_KEY_SECRET);
if($paymentId && hash_equals($expected,$signature)) {
  db()->prepare("UPDATE orders SET payment_status='PAID' WHERE id=?")->execute([$orderId]);
  unset($_SESSION['pending_online']); header('Location: success.php?id='.$orderId.'&paid=1'); exit;
}
db()->prepare("UPDATE orders SET payment_status='FAILED' WHERE id=?")->execute([$orderId]);
exit('Payment signature verification failed. Contact the administrator with order #'.$orderId.'.');
