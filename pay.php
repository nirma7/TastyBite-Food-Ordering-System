<?php
require 'config.php';
if(empty($_SESSION['customer_id']) || empty($_SESSION['pending_online'])) { header('Location: index.php'); exit; }
$orderId=(int)$_SESSION['pending_online'];
$stmt=db()->prepare("SELECT * FROM orders WHERE id=? AND customer_id=? AND payment_method='RAZORPAY'");
$stmt->execute([$orderId,$_SESSION['customer_id']]); $order=$stmt->fetch();
if(!$order) exit('Pending order not found.');
if(str_starts_with(RAZORPAY_KEY_ID,'YOUR_') || str_starts_with(RAZORPAY_KEY_SECRET,'YOUR_')) {
  exit('Razorpay test keys are not configured. Add your Test Key ID and Secret in config.php. Your order remains saved as pending. Cash on Delivery is available without keys.');
}
$payload=json_encode(['amount'=>(int)round($order['total']*100),'currency'=>'INR','receipt'=>'tb_order_'.$orderId]);
$ch=curl_init('https://api.razorpay.com/v1/orders');
curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,CURLOPT_USERPWD=>RAZORPAY_KEY_ID.':'.RAZORPAY_KEY_SECRET,CURLOPT_HTTPHEADER=>['Content-Type: application/json'],CURLOPT_POSTFIELDS=>$payload]);
$response=curl_exec($ch);$http=curl_getinfo($ch,CURLINFO_HTTP_CODE);$curlError=curl_error($ch);curl_close($ch);
$data=json_decode($response,true);
if($http>=300 || empty($data['id'])) exit('Razorpay order creation failed: '.h($data['error']['description']??$curlError??'Check your test keys and PHP cURL.'));
?>
<!doctype html><html><head><meta charset="utf-8"><title>Secure payment</title><link rel="stylesheet" href="assets/style.css"></head><body><main class="wrap panel"><h1>Complete your payment</h1><p>Order #<?=$orderId?> · <?=money($order['total'])?></p><button class="btn" id="pay">Pay securely with Razorpay (Test)</button></main>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script><script>
const options={key:<?=json_encode(RAZORPAY_KEY_ID)?>,amount:<?= (int)round($order['total']*100) ?>,currency:'INR',name:'TastyBite',description:'Food order #<?=$orderId?>',order_id:<?=json_encode($data['id'])?>,handler:function(r){const f=document.createElement('form');f.method='post';f.action='payment_verify.php';for(const [k,v] of Object.entries(r)){let i=document.createElement('input');i.type='hidden';i.name=k;i.value=v;f.appendChild(i)}document.body.appendChild(f);f.submit()},theme:{color:'#ed6935'}};
document.getElementById('pay').onclick=()=>new Razorpay(options).open();
</script></body></html>
