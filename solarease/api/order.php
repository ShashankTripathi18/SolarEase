<?php // api/order.php — catalog, order placement (stock-checked, transactional), my orders
require '../inc/db.php'; $u=need(); $a=$_GET['action']??$_POST['action']??''; if($_POST)chk();
if($a=='products')json($pdo->query('SELECT p.product_id,product_name,category,price,stock_qty FROM products p JOIN inventory i USING(product_id) ORDER BY category,product_name')->fetchAll());
if($a=='mine'){$s=$pdo->prepare('SELECT o.order_id,total_amount,order_status,tracking_no,delivery_status FROM orders o LEFT JOIN shipments s USING(order_id) WHERE o.user_id=? ORDER BY o.order_id DESC');$s->execute([$u['id']]);json($s->fetchAll());}
if($a=='place'){$items=json_decode($_POST['items']??'[]',true);$addr=trim($_POST['address']??'');$mode=in_array($_POST['mode']??'',['UPI','Card','COD'],true)?$_POST['mode']:'UPI';
 if(!is_array($items)||!$items||!$addr)json(['error'=>'Select at least one item and enter a delivery address'],422);
 try{$pdo->beginTransaction();$tot=0;$rows=[];
  foreach($items as $it){$pid=(int)($it['product_id']??0);$q=(int)($it['qty']??0);if($q<1)continue;
   $s=$pdo->prepare('SELECT p.price,i.stock_qty FROM products p JOIN inventory i USING(product_id) WHERE p.product_id=? FOR UPDATE');$s->execute([$pid]);$r=$s->fetch();
   if(!$r)throw new Exception('Product not found');
   if($r['stock_qty']<$q)throw new Exception('Not enough stock for one of the items');
   $pdo->prepare('UPDATE inventory SET stock_qty=stock_qty-? WHERE product_id=?')->execute([$q,$pid]);
   $tot+=$q*$r['price'];$rows[]=[$pid,$q,$r['price']];}
  if(!$rows)throw new Exception('Select at least one item');
  $paid=$mode!=='COD'; // Payment gateway stub: replace with Razorpay/PayU verification here
  $pdo->prepare('INSERT INTO orders(user_id,total_amount,delivery_address,order_status) VALUES(?,?,?,?)')->execute([$u['id'],$tot,$addr,$paid?'paid':'pending']);$oid=$pdo->lastInsertId();
  foreach($rows as $r)$pdo->prepare('INSERT INTO order_items(order_id,product_id,quantity,unit_price) VALUES(?,?,?,?)')->execute([$oid,...$r]);
  $pdo->prepare('INSERT INTO payments(order_id,amount,mode,payment_status) VALUES(?,?,?,?)')->execute([$oid,$tot,$mode,$paid?'success':'pending']);
  $pdo->commit();json(['order_id'=>$oid,'total'=>$tot]);
 }catch(Exception $x){$pdo->rollBack();json(['error'=>$x instanceof PDOException?'Server error':$x->getMessage()],409);}}
json(['error'=>'Unknown action'],400);
