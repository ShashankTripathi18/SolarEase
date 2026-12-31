<?php // api/admin.php — queue oversight, inventory, dispatch (admin only)
require '../inc/db.php'; need('admin'); $a=$_GET['action']??$_POST['action']??''; if($_POST)chk();
if($a=='overview')json([
 'queue'=>$pdo->query("SELECT t.token_id,token_no,service_type,status,u.name,u.mobile FROM tokens t JOIN users u USING(user_id) WHERE status IN('waiting','in_progress') ORDER BY token_id")->fetchAll(),
 'inventory'=>$pdo->query('SELECT p.product_id,product_name,stock_qty,reorder_level FROM products p JOIN inventory i USING(product_id)')->fetchAll(),
 'orders'=>$pdo->query("SELECT o.order_id,u.name,total_amount,order_status,tracking_no,delivery_status FROM orders o JOIN users u USING(user_id) LEFT JOIN shipments s USING(order_id) ORDER BY o.order_id DESC LIMIT 50")->fetchAll()]);
if($a=='stock'){$pdo->prepare('UPDATE inventory SET stock_qty=?,reorder_level=? WHERE product_id=?')->execute([max(0,(int)$_POST['qty']),max(0,(int)$_POST['reorder']),(int)$_POST['id']]);json(['ok'=>1]);}
if($a=='call'){$r=$pdo->query("SELECT token_id FROM tokens WHERE status='waiting' ORDER BY token_id LIMIT 1")->fetchColumn();
 if(!$r)json(['error'=>'No tokens are waiting'],404);
 $pdo->prepare("UPDATE tokens SET status='in_progress' WHERE token_id=?")->execute([$r]);
 $pdo->prepare('UPDATE queues SET counter_id=? WHERE token_id=?')->execute([substr(trim($_POST['counter']??'C1'),0,10),$r]);json(['ok'=>1]);}
if($a=='token'&&in_array($_POST['status']??'',['completed','cancelled'],true)){$pdo->prepare('UPDATE tokens SET status=? WHERE token_id=?')->execute([$_POST['status'],(int)$_POST['id']]);json(['ok'=>1]);}
if($a=='order'&&in_array($_POST['status']??'',['dispatched','delivered'],true)){$id=(int)$_POST['id'];
 if($_POST['status']=='dispatched'){
  $s=$pdo->prepare("SELECT p.supplier_id FROM order_items oi JOIN products p USING(product_id) JOIN orders o USING(order_id) WHERE oi.order_id=? AND o.order_status='paid' LIMIT 1");$s->execute([$id]);$sup=$s->fetchColumn();
  if(!$sup)json(['error'=>'Only paid orders can be dispatched'],409);
  $pdo->prepare('INSERT INTO shipments(order_id,supplier_id,tracking_no) VALUES(?,?,?)')->execute([$id,$sup,'TRK'.time().$id]);
  $pdo->prepare("UPDATE orders SET order_status='dispatched' WHERE order_id=?")->execute([$id]);
 }else{$pdo->prepare("UPDATE orders SET order_status='delivered' WHERE order_id=? AND order_status='dispatched'")->execute([$id]);$pdo->prepare("UPDATE shipments SET delivery_status='Delivered' WHERE order_id=?")->execute([$id]);}
 json(['ok'=>1]);}
json(['error'=>'Unknown action'],400);
