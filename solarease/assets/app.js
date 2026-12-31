// assets/app.js — shared helpers
const $=s=>document.querySelector(s);
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';');
const inr=n=>'\u20B9'+Number(n).toLocaleString('en-IN');
async function api(url,data){
  const csrf=document.querySelector('meta[name=c]').content;
  const o=data?{method:'POST',body:new URLSearchParams({...data,c:csrf})}:{};
  const r=await fetch(url,o);let j={};try{j=await r.json();}catch{}
  if(!r.ok)throw new Error(j.error||'Something went wrong');return j;
}
