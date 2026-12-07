document.addEventListener('click',function(e){const el=e.target.closest('[data-confirm]');if(el&&!confirm(el.dataset.confirm)){e.preventDefault();}});
document.addEventListener('DOMContentLoaded',function(){
 const body=document.getElementById('cart-body'),add=document.getElementById('add-row');
 if(!body||!add)return;
 add.addEventListener('click',function(){const first=body.querySelector('tr');const row=first.cloneNode(true);row.querySelector('select').value='';row.querySelector('input').value='1';row.querySelector('.line-price').textContent='Rs. 0.00';row.querySelector('td:last-child').innerHTML='<button type="button" class="btn danger remove-row">×</button>';body.appendChild(row);});
 body.addEventListener('click',function(e){if(e.target.closest('.remove-row')){e.target.closest('tr').remove();}});
 body.addEventListener('change',function(e){if(e.target.matches('.product-select')){const opt=e.target.selectedOptions[0];const price=Number(opt?.dataset.price||0);e.target.closest('tr').querySelector('.line-price').textContent='Rs. '+price.toFixed(2);}});
});