const token=document.querySelector('meta[name="csrf-token"]')?.content||'';
async function request(action,values={}){
 const form=new FormData();form.append('csrf',token);form.append('action',action);
 for(const [key,value] of Object.entries(values)){
  if(Array.isArray(value))value.forEach(v=>form.append(`${key}[]`,String(v)));
  else form.append(key,String(value??''));
 }
 let response;
 try{response=await fetch('api.php',{method:'POST',body:form,credentials:'same-origin'});}catch{throw Error('Connection failed. Check your server and try again.');}
 const result=await response.json();if(!response.ok||!result.ok)throw Error(result.message||'The request failed.');return result;
}
function tell(message,icon='success'){
 if(window.Swal)return Swal.fire({icon,title:icon==='success'?'Done':'Notice',text:message,confirmButtonColor:'#d72b2d'});
 alert(message);
}
async function confirmAction(title,text,action,values={},after=()=>location.reload()){
 const approved=window.Swal?await Swal.fire({title,text,icon:'question',showCancelButton:true,confirmButtonColor:'#d72b2d',cancelButtonColor:'#688391',confirmButtonText:'Confirm'}):{isConfirmed:confirm(`${title}\n${text}`)};
 if(!approved.isConfirmed)return;
 try{const result=await request(action,values);await tell(result.message||'Saved.');after(result);}catch(e){tell(e.message,'error')}
}
async function submitAction(form,action,after=()=>location.reload()){
 const button=form.querySelector('button[type="submit"]');if(button)button.disabled=true;
 try{
  const values={};for(const [key,value] of new FormData(form)){if(key==='action'||key==='csrf')continue;if(key.endsWith('[]')){const plain=key.slice(0,-2);(values[plain]??=[]).push(value)}else values[key]=value}
  const r=await request(action,values);await tell(r.message||'Saved.');after(r);
 }catch(e){tell(e.message,'error')}finally{if(button)button.disabled=false}
}
function confirmLogout(){confirmAction('Log out?','Your session will end.','logout',{},r=>location.href=r.redirect||'login.php')}
function esc(value){return String(value??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}
function modal(html){document.querySelector('.modal-shade')?.remove();let box=document.createElement('div');box.className='modal-shade';box.innerHTML=`<div class="modal" role="dialog" aria-modal="true">${html}</div>`;box.addEventListener('click',e=>{if(e.target===box)box.remove()});document.body.append(box);box.querySelector('input,select,button')?.focus();return box}
function closeModal(){document.querySelector('.modal-shade')?.remove()}
const dateTime=v=>v?new Date(v.replace(' ','T')).toLocaleString('en-PH',{dateStyle:'medium',timeStyle:'short'}):'—';
