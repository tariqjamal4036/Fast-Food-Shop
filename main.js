/* FastBite — main.js */
// DARK MODE
const darkBtn=document.getElementById('darkToggle');
if(localStorage.getItem('fb_dark')==='1'){document.body.classList.add('dark');if(darkBtn)darkBtn.textContent='☀️ Light';}
if(darkBtn){darkBtn.addEventListener('click',()=>{document.body.classList.toggle('dark');const on=document.body.classList.contains('dark');localStorage.setItem('fb_dark',on?'1':'0');darkBtn.textContent=on?'☀️ Light':'🌙 Dark';});}

// CART
let cart=[];
try{cart=JSON.parse(localStorage.getItem('fb_cart'))||[];}catch(e){cart=[];}

function saveCart(){localStorage.setItem('fb_cart',JSON.stringify(cart));renderCart();}

function addToCart(id,name,price){
  id=+id;price=+price;
  const ex=cart.find(i=>i.id===id);
  ex?ex.qty++:cart.push({id,name,price,qty:1});
  saveCart();toast('🛒 '+name+' added to cart!');
}
function removeFromCart(id){cart=cart.filter(i=>i.id!==+id);saveCart();}
function changeQty(id,d){const it=cart.find(i=>i.id===+id);if(!it)return;it.qty+=d;if(it.qty<=0)removeFromCart(+id);else saveCart();}
function clearCart(){cart=[];saveCart();}

function renderCart(){
  const badge=document.getElementById('cartBadge');
  const body=document.getElementById('cartItems');
  const total=document.getElementById('cartTotal');
  const inp=document.getElementById('cartDataInput');
  const qty=cart.reduce((s,i)=>s+i.qty,0);
  const sum=cart.reduce((s,i)=>s+i.price*i.qty,0);
  
  if(badge) badge.textContent=qty;
  
  // Update the bottom Total to RS
  if(total) total.textContent='RS ' + sum.toLocaleString();
  
  if(inp) inp.value=JSON.stringify(cart);
  if(!body) return;
  
  if(!cart.length){
    body.innerHTML='<div class="cart-empty"><i class="bi bi-cart-x"></i><p>Your cart is empty</p></div>';
    return;
  }
  
  body.innerHTML=cart.map(it=>`
    <div class="cart-item">
      <div style="flex:1;min-width:0">
        <div class="cart-item-name">${esc(it.name)}</div>
        <!-- Changed individual price to RS -->
        <div class="cart-item-sub">RS ${it.price.toLocaleString()} each</div>
      </div>
      <div class="d-flex align-items-center gap-1 flex-shrink-0">
        <button class="cart-qty-btn" onclick="changeQty(${it.id},-1)">−</button>
        <span style="min-width:22px;text-align:center;font-weight:700;color:var(--txt)">${it.qty}</span>
        <button class="cart-qty-btn" onclick="changeQty(${it.id},+1)">+</button>
        <!-- Changed item subtotal to RS -->
        <span style="min-width:85px;text-align:right;font-weight:700;color:var(--red)">RS ${(it.price*it.qty).toLocaleString()}</span>
        <button class="cart-rm" onclick="removeFromCart(${it.id})" title="Remove">🗑</button>
      </div>
    </div>`).join('');
}

function esc(s){return String(s).replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));}
function openCart(){document.getElementById('cartSidebar').classList.add('open');document.getElementById('cartOverlay').classList.add('show');}
function closeCart(){document.getElementById('cartSidebar').classList.remove('open');document.getElementById('cartOverlay').classList.remove('show');}

// TOAST
function toast(msg){
  const box=document.getElementById('toast-box');if(!box)return;
  const el=document.createElement('div');el.className='toast-msg';el.textContent=msg;
  box.appendChild(el);setTimeout(()=>el.remove(),2700);
}

// SEARCH
document.addEventListener('DOMContentLoaded',()=>{
  renderCart();
  const si=document.getElementById('searchFood');
  if(si){si.addEventListener('input',function(){
    const q=this.value.toLowerCase();
    document.querySelectorAll('.food-wrap').forEach(w=>{
      w.style.display=(!q||w.dataset.name.toLowerCase().includes(q))?'':'none';
    });
  });}
  document.querySelectorAll('.cat-tab').forEach(btn=>{
    btn.addEventListener('click',e=>{
      e.preventDefault();
      const cat=btn.dataset.cat;
      document.querySelectorAll('.food-wrap').forEach(w=>{
        w.style.display=(cat==='all'||w.dataset.cat===cat)?'':'none';
      });
      document.querySelectorAll('.cat-tab').forEach(b=>b.classList.toggle('active',b===btn));
    });
  });
});

// ADMIN HELPERS
function confirmDelete(url){if(confirm('Delete this item? This cannot be undone.'))window.location.href=url;}
function previewImg(inp,id){
  if(inp.files&&inp.files[0]){
    const r=new FileReader();r.onload=e=>document.getElementById(id||'imgPrev').src=e.target.result;r.readAsDataURL(inp.files[0]);
  }
}
function printReceipt(){window.print();}