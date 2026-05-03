<!doctype html><html lang="ar"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Three Layered Transfer</title><link rel="stylesheet" href="assets/style.css"></head><body><main class="wrap"><section class="hero"><div><span class="badge">طريقة 2 · Three Layered Architecture</span><h1 class="title">واجهة + منطق أعمال + طبقة بيانات</h1><p class="subtitle">هذه النسخة تفصل الكود إلى Presentation و Business و Data لسهولة الصيانة والتطوير.</p></div><div class="glass logo"><div class="coin"></div></div></section><?php if($message): ?><div class="alert"><?=htmlspecialchars($message)?></div><?php endif; ?><?php if($error): ?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif; ?><section class="grid"><form class="glass panel" method="post">
<h2>تنفيذ التحويل</h2>
<p class="hint">اختر الاتجاه بوضوح: من الحساب السعودي إلى الحساب اليمني أو العكس.</p>
<label>من أي حساب؟</label>
<select name="from_account" required>
<?php foreach($accounts as $a): ?>
    <option value="<?=htmlspecialchars($a['code'])?>" data-currency="<?=htmlspecialchars($a['currency'])?>" data-holder="<?=htmlspecialchars($a['holder'])?>">
        <?=htmlspecialchars($a['holder'])?> - <?=htmlspecialchars($a['currency'])?> - الرصيد: <?=number_format($a['balance'],2)?>
    </option>
<?php endforeach; ?>
</select>
<label>إلى أي حساب؟</label>
<select name="to_account" required>
<?php foreach($accounts as $a): ?>
    <option value="<?=htmlspecialchars($a['code'])?>" data-currency="<?=htmlspecialchars($a['currency'])?>" data-holder="<?=htmlspecialchars($a['holder'])?>">
        <?=htmlspecialchars($a['holder'])?> - <?=htmlspecialchars($a['currency'])?> - الرصيد: <?=number_format($a['balance'],2)?>
    </option>
<?php endforeach; ?>
</select>
<div id="directionInfo" class="direction-box"></div>
<label>المبلغ بعملة الحساب المرسل</label>
<input name="amount" type="number" step="0.01" min="0.01" placeholder="مثال: 100" required>
<button>حوّل الآن</button>
</form><div class="glass panel"><h2>الأرصدة</h2><div class="accounts"><?php foreach($accounts as $a): ?><div class="card"><b><?=$a['holder']?></b><div class="amount"><?=number_format($a['balance'],2)?></div><span class="currency"><?=$a['currency']?></span><p><?=$a['code']?></p></div><?php endforeach; ?></div></div></section><section class="glass panel" style="margin-top:20px"><h2>السجل</h2><table class="table"><tr><th>من</th><th>إلى</th><th>خصم</th><th>إضافة</th><th>التاريخ</th></tr><?php foreach($transfers as $t): ?><tr><td><?=$t['from_account']?></td><td><?=$t['to_account']?></td><td><?=number_format($t['amount'],2).' '.$t['from_currency']?></td><td><?=number_format($t['converted_amount'],2).' '.$t['to_currency']?></td><td><?=$t['created_at']?></td></tr><?php endforeach; ?></table></section><p class="footer">Presentation · Business · Data</p></main><script>
function syncAccounts(){
  const from=document.querySelector('select[name="from_account"]');
  const to=document.querySelector('select[name="to_account"]');
  const info=document.getElementById('directionInfo');
  if(!from || !to) return;
  [...to.options].forEach(o=>o.disabled = o.value === from.value);
  if(to.value === from.value){
    const alt=[...to.options].find(o=>!o.disabled);
    if(alt) to.value=alt.value;
  }
  [...from.options].forEach(o=>o.disabled = o.value === to.value);
  if(from.value === to.value){
    const alt=[...from.options].find(o=>!o.disabled);
    if(alt) from.value=alt.value;
  }
  const f=from.options[from.selectedIndex];
  const t=to.options[to.selectedIndex];
  if(info && f && t){
    info.textContent = 'اتجاه التحويل: من ' + f.dataset.holder + ' (' + f.dataset.currency + ') إلى ' + t.dataset.holder + ' (' + t.dataset.currency + ')';
  }
}
document.addEventListener('DOMContentLoaded',()=>{
  const from=document.querySelector('select[name="from_account"]');
  const to=document.querySelector('select[name="to_account"]');
  if(from && to){
    // البداية المطلوبة: من السعودي إلى اليمني، ويمكن عكسها بسهولة.
    const sau=[...from.options].find(o=>o.dataset.currency==='SAR');
    const yem=[...to.options].find(o=>o.dataset.currency==='YER');
    if(sau) from.value=sau.value;
    if(yem) to.value=yem.value;
    from.addEventListener('change', syncAccounts);
    to.addEventListener('change', syncAccounts);
    syncAccounts();
  }
});
</script></body></html>
