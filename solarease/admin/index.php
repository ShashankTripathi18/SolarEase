<?php require '../inc/db.php'; need('admin'); $title='Admin dashboard'; require '../inc/header.php'; ?>
<h2>Admin dashboard</h2><p id="msg" class="ok" hidden></p>
<section class="card"><h3>Queue</h3><button id="next">Call next token</button><div id="queue" class="table"></div></section>
<section class="card"><h3>Inventory</h3><div id="inv" class="table"></div></section>
<section class="card"><h3>Orders</h3><div id="ord" class="table"></div></section>
<script>
const A='<?=BASE?>/api/admin.php';
const say=(t,bad)=>{const m=$('#msg');m.hidden=false;m.className=bad?'err':'ok';m.textContent=t;};
const act=async(d)=>{try{await api(A,d);load();}catch(e){say(e.message,1);}};
async function load(){const d=await api(A+'?action=overview');
 $('#queue').innerHTML=d.queue.length?d.queue.map(t=>`<div class="row"><span>${esc(t.token_no)}, ${esc(t.name)}<small>${esc(t.service_type)}, ${esc(t.mobile)}, ${t.status}</small></span><span><button onclick="act({action:'token',id:${t.token_id},status:'completed'})">Complete</button> <button class="alt" onclick="act({action:'token',id:${t.token_id},status:'cancelled'})">Cancel</button></span></div>`).join(''):'<p>The queue is empty.</p>';
 $('#inv').innerHTML=d.inventory.map(i=>`<div class="row"><span>${esc(i.product_name)}${i.stock_qty<=i.reorder_level?'<small class="err">Low stock</small>':''}</span><span><input type="number" id="q${i.product_id}" value="${i.stock_qty}" min="0" title="Stock"> <input type="number" id="r${i.product_id}" value="${i.reorder_level}" min="0" title="Reorder level"> <button onclick="act({action:'stock',id:${i.product_id},qty:$('#q${i.product_id}').value,reorder:$('#r${i.product_id}').value})">Save</button></span></div>`).join('');
 $('#ord').innerHTML=d.orders.map(o=>`<div class="row"><span>#${o.order_id}, ${esc(o.name)}<small>${esc(o.order_status)} ${o.tracking_no?esc(o.tracking_no):''}</small></span><span>${inr(o.total_amount)} ${o.order_status=='paid'?`<button onclick="act({action:'order',id:${o.order_id},status:'dispatched'})">Dispatch</button>`:''}${o.order_status=='dispatched'?`<button onclick="act({action:'order',id:${o.order_id},status:'delivered'})">Mark delivered</button>`:''}</span></div>`).join('')||'<p>No orders yet.</p>';}
$('#next').onclick=()=>act({action:'call',counter:'C1'});
load();setInterval(load,15000);
</script>
<?php require '../inc/footer.php'; ?>
