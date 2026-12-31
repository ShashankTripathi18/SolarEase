<?php require 'inc/db.php'; $u=need('customer'); $title='My dashboard'; require 'inc/header.php'; ?>
<h2>Welcome, <?=e($u['name'])?></h2><p id="msg" class="ok" hidden></p>
<section class="card"><h3>Your digital token</h3><select id="svc"><?php foreach(SERVICES as $s)echo '<option>'.e($s).'</option>'; ?></select> <button id="getTok">Get token</button><div id="tok" class="big"></div></section>
<section class="card"><h3>Solar equipment</h3><div id="prods" class="table"></div><label>Delivery address<input id="addr"></label><label>Payment mode<select id="mode"><option>UPI</option><option>Card</option><option>COD</option></select></label><button id="buy">Place order</button></section>
<section class="card"><h3>My orders</h3><div id="orders" class="table"></div></section>
<script>
const say=(t,bad)=>{const m=$('#msg');m.hidden=false;m.className=bad?'err':'ok';m.textContent=t;};
let products=[];
async function loadTok(){try{const t=(await api('<?=BASE?>/api/token.php?action=status')).token;
 $('#tok').innerHTML=t?`<b>${esc(t.token_no)}</b> for ${esc(t.service_type)}<br>${t.status=='waiting'?`Position <b>${t.position}</b>, about ${t.wait} min`:`Please go to counter <b>${esc(t.counter_id||'')}</b>`}`:'No active token.';}catch(e){}}
async function loadProds(){products=await api('<?=BASE?>/api/order.php?action=products');
 $('#prods').innerHTML=products.map(p=>`<div class="row"><span>${esc(p.product_name)}<small>${esc(p.category)}, ${p.stock_qty>0?p.stock_qty+' in stock':'Out of stock'}</small></span><b>${inr(p.price)}</b><input type="number" min="0" max="${p.stock_qty}" value="0" data-id="${p.product_id}" ${p.stock_qty?'':'disabled'}></div>`).join('');}
async function loadOrders(){const o=await api('<?=BASE?>/api/order.php?action=mine');
 $('#orders').innerHTML=o.length?o.map(r=>`<div class="row"><span>Order #${r.order_id}<small>${esc(r.order_status)}${r.tracking_no?', '+esc(r.tracking_no)+' ('+esc(r.delivery_status)+')':''}</small></span><b>${inr(r.total_amount)}</b></div>`).join(''):'<p>No orders yet. Pick equipment above to place one.</p>';}
$('#getTok').onclick=async()=>{try{const r=await api('<?=BASE?>/api/token.php',{action:'generate',service:$('#svc').value});say(`Token ${r.token_no} issued. Position ${r.position}.`);loadTok();}catch(e){say(e.message,1);}};
$('#buy').onclick=async()=>{const items=[...document.querySelectorAll('#prods input')].map(i=>({product_id:i.dataset.id,qty:+i.value})).filter(i=>i.qty>0);
 try{const r=await api('<?=BASE?>/api/order.php',{action:'place',items:JSON.stringify(items),address:$('#addr').value,mode:$('#mode').value});say(`Order #${r.order_id} placed for ${inr(r.total)}.`);loadProds();loadOrders();}catch(e){say(e.message,1);}};
loadTok();loadProds();loadOrders();setInterval(loadTok,10000); // live queue polling (works on slow connections)
</script>
<?php require 'inc/footer.php'; ?>
