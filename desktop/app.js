let supabaseClient=null, currentUser=null;
const $=id=>document.getElementById(id);
function status(s){$('connection').textContent='● '+s;}
function show(id){['setup','auth','app'].forEach(x=>$(x).classList.toggle('hidden',x!==id));}
function config(){return {url:localStorage.getItem('vihan_supabase_url'),key:localStorage.getItem('vihan_supabase_key')};}
async function connect(url,key){
 if(!window.supabase?.createClient) throw new Error('Could not load Supabase library. Check your internet connection.');
 supabaseClient=window.supabase.createClient(url,key);
 const {data:{session},error}=await supabaseClient.auth.getSession();
 if(error) throw error;
 status('Database connected');
 if(session){currentUser=session.user;show('app');dashboard();}else show('auth');
}
$('connect').addEventListener('click',async()=>{
 const url=$('supabase-url').value.trim(),key=$('supabase-key').value.trim();
 if(!/^https:\/\/[\w.-]+\.supabase\.co$/.test(url)||!key){alert('Enter a valid Supabase project URL and publishable/anon key.');return;}
 localStorage.setItem('vihan_supabase_url',url);localStorage.setItem('vihan_supabase_key',key);
 try{await connect(url,key);}catch(e){status('Connection failed');alert(e.message);}
});
$('signin').addEventListener('click',async()=>{
 $('auth-message').textContent='Signing in…';
 const {data,error}=await supabaseClient.auth.signInWithPassword({email:$('email').value.trim(),password:$('password').value});
 if(error){$('auth-message').textContent=error.message;return;}
 currentUser=data.user;show('app');dashboard();
});
document.querySelectorAll('.nav').forEach(b=>b.addEventListener('click',()=>{document.querySelectorAll('.nav').forEach(n=>n.classList.remove('active'));b.classList.add('active');({dashboard,products,customers,sales,settings}[b.dataset.view]||dashboard)();}));
function heading(t){$('page-title').textContent=t;}
function dashboard(){heading('Dashboard');$('view').innerHTML='<div class="grid"><div class="stat"><span>Today\'s sales</span><strong id="today-sales">—</strong></div><div class="stat"><span>Products</span><strong id="product-count">—</strong></div><div class="stat"><span>Customers</span><strong id="customer-count">—</strong></div></div><div class="panel" style="margin-top:20px"><h2>Welcome to VIHAN POS</h2><p class="muted">Your online store workspace is ready. Add products and customers to get started.</p></div>';
 loadCounts();}
async function loadCounts(){
 for(const [table,el] of [['sales','today-sales'],['products','product-count'],['customers','customer-count']]){
 const q=supabaseClient.from(table).select('*',{count:'exact',head:true});
 if(table==='sales')q.gte('created_at',new Date(new Date().setHours(0,0,0,0)).toISOString());
 const {count,error}=await q;if(!error&&$(el))$(el).textContent=table==='sales'?'Rs. —':String(count??0);
 }}
async function listPage(table,title,cols){heading(title);$('view').innerHTML='<div class="panel"><h2>'+title+'</h2><p class="muted">Records stored in your online database.</p><div class="toolbar"><input id="new-name" placeholder="New '+title.toLowerCase().replace(/s$/,'')+' name"><button class="primary" id="add-record">Add</button></div><div id="records" class="muted">Loading…</div></div>';
 $('add-record').onclick=async()=>{const name=$('new-name').value.trim();if(!name)return;const {error}=await supabaseClient.from(table).insert({name});if(error)alert(error.message);else listPage(table,title,cols);};
 const {data,error}=await supabaseClient.from(table).select(cols.join(',')).order('created_at',{ascending:false}).limit(100);
 if(error){$('records').textContent=error.message;return;}
 $('records').innerHTML='<table><thead><tr>'+cols.map(c=>'<th>'+c+'</th>').join('')+'</tr></thead><tbody>'+(data||[]).map(row=>'<tr>'+cols.map(c=>'<td>'+String(row[c]??'')+'</td>').join('')+'</tr>').join('')+'</tbody></table>';
}
function products(){listPage('products','Products',['name','price','stock']);}
function customers(){listPage('customers','Customers',['name','phone','email']);}
function sales(){listPage('sales','Sales',['invoice_no','total','created_at']);}
function settings(){heading('Settings');$('view').innerHTML='<div class="panel"><h2>Account</h2><p class="muted">'+(currentUser?.email||'')+'</p><button class="primary" id="signout">Sign out</button></div>';$('signout').onclick=async()=>{await supabaseClient.auth.signOut();currentUser=null;show('auth');};}
(async()=>{const c=config();if(c.url&&c.key){$('supabase-url').value=c.url;$('supabase-key').value=c.key;try{await connect(c.url,c.key);}catch(e){status('Connection failed');show('setup');}}})();
