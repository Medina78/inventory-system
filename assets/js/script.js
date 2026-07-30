function confirmDelete(){
    return confirm("Are you sure you want to delete this item?");
}

setTimeout(function(){
    var error = document.querySelector("p[style*='red']");
    if(error) error.style.display = 'none';
},4000);

async function searchProducts(q,renderCallback){
    try{
        var url = new URL(window.location.origin + '/inventory-system/api/products.php');
        if(q) url.searchParams.set('q',q);
        var res = await fetch(url.toString());
        var data = await res.json();
        if(typeof renderCallback === 'function') renderCallback(data);
        return data;
    }catch(e){
        return [];
    }
}

document.addEventListener('DOMContentLoaded',function(){
    var search = document.querySelector('#product-search');
    if(search){
        var timeout;
        var resultsContainer = document.querySelector('#search-results');
        search.addEventListener('input',function(e){
            clearTimeout(timeout);
            timeout = setTimeout(async function(){
                var q = e.target.value.trim();
                await searchProducts(q,function(items){
                    if(!resultsContainer) return;
                    resultsContainer.innerHTML = '';
                    if(!items || items.length === 0){
                        resultsContainer.innerHTML = '<p class="muted">No products found</p>';
                        return;
                    }
                    var ul = document.createElement('ul');
                    items.slice(0,30).forEach(function(it){
                        var li = document.createElement('li');
                        li.className = 'text-sm';
                        li.textContent = (it.name || ('#'+it.id)) + (it.stock ? (' — stock: '+it.stock) : '');
                        ul.appendChild(li);
                    });
                    resultsContainer.appendChild(ul);
                });
            },300);
        });
    }

    if(document.querySelector('#dashboard-chart')){
        initDashboard();
    }

    var signupBackdrop = document.querySelector('#signup-backdrop');
    var signupOpen = document.querySelectorAll('[data-open-signup]');
    var signupClose = document.querySelectorAll('[data-close-signup]');
    var navLinks = document.querySelector('.nav-links');
    var brandEl = document.querySelector('.brand');
    signupOpen.forEach(function(b){b.addEventListener('click',function(){ if(signupBackdrop) signupBackdrop.style.display='flex'; if(navLinks) navLinks.style.display='none'; if(brandEl) brandEl.style.display='none'; });});
    signupClose.forEach(function(b){b.addEventListener('click',function(){ if(signupBackdrop) signupBackdrop.style.display='none'; if(navLinks) navLinks.style.display='flex'; if(brandEl) brandEl.style.display='block'; });});
    if(signupBackdrop) signupBackdrop.addEventListener('click',function(e){ if(e.target === signupBackdrop){ signupBackdrop.style.display='none'; if(navLinks) navLinks.style.display='flex'; if(brandEl) brandEl.style.display='block'; } });

    var signupForm = document.querySelector('#signup-form');
    if(signupForm){
        signupForm.addEventListener('submit',async function(ev){
            ev.preventDefault();
            var name = (signupForm.querySelector('[name="name"]')||{}).value || '';
            var email = (signupForm.querySelector('[name="email"]')||{}).value || '';
            var password = (signupForm.querySelector('[name="password"]')||{}).value || '';
            var nameRe = /^[A-Za-zÀ-ž0-9'\.\-\s]{2,60}$/;
            var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            var passRe = /^.{6,}$/;
            if(!nameRe.test(name)){ alert('Enter a valid name (2-60 letters, numbers, spaces allowed)'); return; }
            if(!emailRe.test(email)){ alert('Enter a valid email'); return; }
            if(!passRe.test(password)){ alert('Password must be at least 6 characters'); return; }
            var fd = new FormData(signupForm);
            var res = await fetch(BASE_URL + '/register.php',{ method:'POST', body: fd, credentials:'same-origin' });
            var json = await res.json();
            if(json.success){ if(signupBackdrop) signupBackdrop.style.display='none'; window.location.href = json.redirect || (BASE_URL + '/admin/dashboard.php'); }
            else alert(json.error || 'Signup failed');
        });
    }
});

async function initDashboard(){
    var products = await searchProducts('',null);
    var totalProducts = products.length;
    var totalStock = products.reduce(function(s,p){ return s + (Number(p.stock)||0); },0);
    var lowStock = products.filter(function(p){ return Number(p.stock) && Number(p.stock) <= 5; });
    var elProducts = document.querySelector('#card-products .value');
    var elStock = document.querySelector('#card-stock .value');
    var elLow = document.querySelector('#card-low .value');
    if(elProducts) elProducts.textContent = totalProducts;
    if(elStock) elStock.textContent = totalStock;
    if(elLow) elLow.textContent = lowStock.length;
    var lowList = document.querySelector('#low-stock-list');
    if(lowList){ lowList.innerHTML=''; if(lowStock.length===0) lowList.innerHTML = '<p class="muted">No low stock items</p>'; lowStock.slice(0,8).forEach(function(p){ var d = document.createElement('div'); d.className='text-sm'; d.textContent = (p.name||('#'+p.id)) + ' — ' + p.stock; lowList.appendChild(d); }); }
    try{
        var res = await fetch(window.location.origin + '/inventory-system/api/sales.php');
        var sales = await res.json();
        var map = {};
        (sales||[]).forEach(function(s){ var d = s.created_at ? s.created_at.split(' ')[0] : 'unknown'; map[d] = (map[d]||0) + (Number(s.total)||0); });
        var labels = Object.keys(map).sort();
        var data = labels.map(function(l){ return map[l]; });
        var ctx = document.querySelector('#dashboard-chart').getContext('2d');
        if(window.__dashboardChart) window.__dashboardChart.destroy();
        window.__dashboardChart = new Chart(ctx,{ type:'line', data:{ labels: labels, datasets:[{ label:'Sales', data: data, backgroundColor:'rgba(107,93,246,0.12)', borderColor:'rgba(107,93,246,1)', fill:true, tension:0.3 }] }, options:{ responsive:true, plugins:{ legend:{ display:false } } } });
    }catch(e){ }
}
