// assets/app.js — shared helpers
const $=s=>document.querySelector(s);
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';');
const inr=n=>'\u20B9'+Number(n).toLocaleString('en-IN');
async function api(url,data){
  const csrf=document.querySelector('meta[name=c]').content;
  const o=data?{method:'POST',body:new URLSearchParams({...data,c:csrf})}:{};
  // disable the clicked button while a save is in flight (prevents double orders/tokens)
  const b=data&&document.activeElement&&document.activeElement.tagName==='BUTTON'?document.activeElement:null;
  if(b)b.disabled=true;
  try{const r=await fetch(url,o);let j={};try{j=await r.json();}catch{}
   if(!r.ok)throw new Error(j.error||'Something went wrong. Please try again.');return j;}
  catch(e){if(e instanceof TypeError)throw new Error('No connection. Check your internet and try again.');throw e;}
  finally{if(b)b.disabled=false;}
}
document.addEventListener('DOMContentLoaded',()=>{
  // mobile menu
  const m=$('#menu'),n=$('nav');
  if(m)m.onclick=()=>{const o=n.classList.toggle('open');m.setAttribute('aria-expanded',o);};
  // auto-hide toast messages
  const msg=$('#msg');
  if(msg){msg.setAttribute('role','status');let t;
   new MutationObserver(()=>{clearTimeout(t);if(!msg.hidden)t=setTimeout(()=>msg.hidden=true,5000);}).observe(msg,{attributes:true,childList:true});}
});
