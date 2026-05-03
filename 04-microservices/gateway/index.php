<?php
$message=$error='';
function getJson($url){
    $r=@file_get_contents($url);
    return $r ? json_decode($r,true) : [];
}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $from=$_POST['from_account'] ?? '';
    $to=$_POST['to_account'] ?? '';
    $amount=(float)($_POST['amount'] ?? 0);
    if($from==='' || $to==='' || $amount<=0){
        $error='اختر حساب الإرسال وحساب الاستلام واكتب مبلغاً صحيحاً.';
    } elseif($from===$to){
        $error='لا يمكن التحويل من الحساب إلى نفسه.';
    } else {
        $opts=['http'=>['method'=>'POST','header'=>'Content-Type: application/json','content'=>json_encode(['from'=>$from,'to'=>$to,'amount'=>$amount])]];
        $res=@file_get_contents('http://localhost:9002/transfers',false,stream_context_create($opts));
        $data=$res?json_decode($res,true):['error'=>'تأكد من تشغيل Account Service و Transfer Service.'];
        if($data['ok']??false)$message=$data['message']; else $error=$data['error']??'حدث خطأ غير معروف.';
    }
}
$accounts=getJson('http://localhost:9001/accounts');
$transfers=getJson('http://localhost:9002/transfers');
?>
<!doctype html><html lang="ar"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Microservices Transfer</title><link rel="stylesheet" href="../shared/style.css"></head><body><main class="wrap"><section class="hero"><div><span class="badge">طريقة 4 · Microservices</span><h1 class="title">Gateway + Account Service + Transfer Service</h1><p class="subtitle">الواجهة تعرض الحساب السعودي والحساب اليمني بوضوح، ثم ترسل الطلب إلى Transfer Service.</p></div><div class="glass logo"><div class="coin"></div></div></section><?php if($message): ?><div class="alert"><?=htmlspecialchars($message)?></div><?php endif; ?><?php if($error): ?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif; ?><?php if(empty($accounts)): ?><div class="alert error">لم يتم تحميل الحسابات. شغّل Account Service على المنفذ 9001 ثم أعد تحميل الصفحة.</div><?php endif; ?><section class="grid"><form class="glass panel" method="post"><h2>تحويل عبر الخدمات</h2><p class="hint">اختر الاتجاه: من الحساب السعودي إلى الحساب اليمني أو من الحساب اليمني إلى الحساب السعودي.</p><label>من أي حساب؟</label><select name="from_account" required><?php foreach($accounts as $a): ?><option value="<?=htmlspecialchars($a['code'])?>" data-currency="<?=htmlspecialchars($a['currency'])?>" data-holder="<?=htmlspecialchars($a['holder'])?>"><?=htmlspecialchars($a['holder'])?> - <?=htmlspecialchars($a['currency'])?> - الرصيد: <?=number_format($a['balance'],2)?></option><?php endforeach; ?></select><label>إلى أي حساب؟</label><select name="to_account" required><?php foreach($accounts as $a): ?><option value="<?=htmlspecialchars($a['code'])?>" data-currency="<?=htmlspecialchars($a['currency'])?>" data-holder="<?=htmlspecialchars($a['holder'])?>"><?=htmlspecialchars($a['holder'])?> - <?=htmlspecialchars($a['currency'])?> - الرصيد: <?=number_format($a['balance'],2)?></option><?php endforeach; ?></select><div id="directionInfo" class="direction-box"></div><label>المبلغ بعملة الحساب المرسل</label><input type="number" step="0.01" min="0.01" name="amount" placeholder="مثال: 100" required><button>إرسال إلى Transfer Service</button></form><div class="glass panel"><h2>Account Service</h2><div class="accounts"><?php foreach($accounts as $a): ?><div class="card"><b><?=$a['holder']?></b><div class="amount"><?=number_format($a['balance'],2)?></div><span class="currency"><?=$a['currency']?></span><p><?=$a['code']?></p></div><?php endforeach; ?></div></div></section><section class="glass panel" style="margin-top:20px"><h2>Transfer Service Log</h2><table class="table"><tr><th>من</th><th>إلى</th><th>خصم</th><th>إضافة</th><th>تاريخ</th></tr><?php foreach($transfers as $t): ?><tr><td><?=$t['from_account']?></td><td><?=$t['to_account']?></td><td><?=number_format($t['amount'],2).' '.$t['from_currency']?></td><td><?=number_format($t['converted_amount'],2).' '.$t['to_currency']?></td><td><?=$t['created_at']?></td></tr><?php endforeach; ?></table></section><p class="footer">Run ports: Gateway 9000 · Account 9001 · Transfer 9002</p></main><script>
function syncAccounts(){const from=document.querySelector('select[name="from_account"]');const to=document.querySelector('select[name="to_account"]');const info=document.getElementById('directionInfo');if(!from||!to)return;[...to.options].forEach(o=>o.disabled=o.value===from.value);if(to.value===from.value){const alt=[...to.options].find(o=>!o.disabled);if(alt)to.value=alt.value;}[...from.options].forEach(o=>o.disabled=o.value===to.value);if(from.value===to.value){const alt=[...from.options].find(o=>!o.disabled);if(alt)from.value=alt.value;}const f=from.options[from.selectedIndex];const t=to.options[to.selectedIndex];if(info&&f&&t){info.textContent='اتجاه التحويل: من '+f.dataset.holder+' ('+f.dataset.currency+') إلى '+t.dataset.holder+' ('+t.dataset.currency+')';}}
document.addEventListener('DOMContentLoaded',()=>{const from=document.querySelector('select[name="from_account"]');const to=document.querySelector('select[name="to_account"]');if(from&&to){const sau=[...from.options].find(o=>o.dataset.currency==='SAR');const yem=[...to.options].find(o=>o.dataset.currency==='YER');if(sau)from.value=sau.value;if(yem)to.value=yem.value;from.addEventListener('change',syncAccounts);to.addEventListener('change',syncAccounts);syncAccounts();}});
</script></body></html>
