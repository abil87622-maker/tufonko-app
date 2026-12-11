(function(){
  var syncThemeIcon=function(){var isDark=document.documentElement.dataset.theme==='dark';document.querySelectorAll('[data-theme-toggle]').forEach(function(btn){btn.textContent=isDark?'☀':'☾';});};
  var t=localStorage.getItem('tufon-theme');if(t)document.documentElement.dataset.theme=t;syncThemeIcon();
  document.addEventListener('click',function(e){
    var b=e.target.closest('[data-theme-toggle]');
    if(b){var d=document.documentElement.dataset.theme==='dark'?'light':'dark';document.documentElement.dataset.theme=d;localStorage.setItem('tufon-theme',d);syncThemeIcon();}
    if(e.target.closest('[data-side]')){if(window.innerWidth>900){document.querySelector('.app').classList.toggle('collapsed');}else{document.querySelector('.side').classList.toggle('open');}}
    var p=e.target.closest('[data-pw]');if(p){var i=p.parentNode.querySelector('input');i.type=i.type==='password'?'text':'password';}
    document.querySelectorAll('.usermenu[open]').forEach(function(m){if(!m.contains(e.target))m.removeAttribute('open');});
    var c=e.target.closest('[data-confirm]');if(c&&!confirm(c.dataset.confirm))e.preventDefault();
  });
  document.addEventListener('keydown',function(e){if(e.key==='Escape')document.querySelectorAll('.usermenu[open]').forEach(function(m){m.removeAttribute('open');});});
  var f=document.getElementById('order-form');
  if(f){
    var calc=function(){
      var tipe=f.querySelector('[name=tipe]').value,s=f.querySelector('[name=plafon]'),o=s.options[s.selectedIndex];
      var selToko=f.querySelector('[name=toko_id]:checked');
      var tId=selToko?selToko.value:'';
      var modeKey=tipe==='Pemasangan'?'pasang':'renovasi';
      var customH=(window.TOKO_HARGA&&window.TOKO_HARGA[tId]&&window.TOKO_HARGA[tId][s.value])?window.TOKO_HARGA[tId][s.value][modeKey]:null;
      var h=(customH!==null?parseInt(customH,10):parseInt(o.dataset[modeKey],10))||0,l=parseFloat((f.querySelector('[name=luas]').value||'0').replace(',','.'))||0;
      var sub=Math.round(h*l);
      var ppn=Math.round(sub*0.12);
      var tot=sub+ppn;
      var met=(f.querySelector('[name=metode]:checked')||{}).value||'qris';
      var dpBox=document.getElementById('dp-box'),dpSel=document.getElementById('dp_persen'),dpInfo=document.getElementById('dp-info'),estPay=document.getElementById('est-pay');
      var pct=100;
      if(dpBox){
        dpBox.style.display=met==='qris'?'block':'none';
        if(met==='qris'&&dpSel)pct=parseInt(dpSel.value,10)||100;
      }
      var bayar=Math.round(tot*pct/100),sisa=Math.max(0,tot-bayar);
      var estSub=document.getElementById('est-sub');
      var estPpn=document.getElementById('est-ppn');
      if(estSub)estSub.textContent='Rp '+sub.toLocaleString('id-ID');
      if(estPpn)estPpn.textContent='Rp '+ppn.toLocaleString('id-ID');
      document.getElementById('est').textContent='Rp '+tot.toLocaleString('id-ID');
      document.getElementById('hpm').textContent='Rp '+h.toLocaleString('id-ID')+' / m²';
      if(estPay)estPay.textContent='Rp '+bayar.toLocaleString('id-ID');
      if(dpInfo){
        if(pct<100){
          dpInfo.textContent='Nominal DP ('+pct+'% dari total + PPN): Rp '+bayar.toLocaleString('id-ID')+' • Sisa pelunasan saat selesai: Rp '+sisa.toLocaleString('id-ID');
        }else{
          dpInfo.textContent='Pembayaran penuh 100% (termasuk PPN 12%) langsung lunas tanpa sisa tagihan.';
        }
      }
    };
    f.addEventListener('input',calc);f.addEventListener('change',calc);calc();
  }
  document.addEventListener('input',function(e){
    var el=e.target;
    if(el&&(el.name==='nama'||el.name==='nama_toko')){
      var clean=el.value
        .replace(/[^A-Za-z\s]/g,'')
        .replace(/\s{2,}/g,' ')
        .replace(/^\s+/,'')
        .replace(/\b([A-Za-z])([A-Za-z]*)/g,function(_,first,rest){return first.toUpperCase()+rest.toLowerCase();});
      if(el.value!==clean)el.value=clean;
    }
  });
})();
