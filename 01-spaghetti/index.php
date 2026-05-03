<?php
const RATE_SAR_TO_YER = 140;
$db = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec("CREATE TABLE IF NOT EXISTS accounts (id INTEGER PRIMARY KEY AUTOINCREMENT, code TEXT UNIQUE, holder TEXT, currency TEXT, balance REAL);");
$db->exec("CREATE TABLE IF NOT EXISTS transfers (id INTEGER PRIMARY KEY AUTOINCREMENT, from_account TEXT, to_account TEXT, amount REAL, from_currency TEXT, converted_amount REAL, to_currency TEXT, created_at TEXT);");
if ($db->query("SELECT COUNT(*) FROM accounts")->fetchColumn() == 0) {
    $stmt = $db->prepare("INSERT INTO accounts(code, holder, currency, balance) VALUES(?,?,?,?)");
    $stmt->execute(['YEM-1001','الحساب اليمني','YER',500000]);
    $stmt->execute(['SAU-2001','الحساب السعودي','SAR',10000]);
}
function convertAmount($amount,$from,$to){ if($from==$to) return $amount; return $from==='SAR'&&$to==='YER' ? $amount*RATE_SAR_TO_YER : $amount/RATE_SAR_TO_YER; }
$message=$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $from=$_POST['from_account']??''; $to=$_POST['to_account']??''; $amount=(float)($_POST['amount']??0);
    $db->beginTransaction();
    try{
        if($from===$to) throw new Exception('لا يمكن التحويل إلى نفس الحساب.');
        if($amount<=0) throw new Exception('أدخل مبلغاً صحيحاً أكبر من صفر.');
        $s=$db->prepare("SELECT * FROM accounts WHERE code=?"); $s->execute([$from]); $a=$s->fetch(PDO::FETCH_ASSOC);
        $s->execute([$to]); $b=$s->fetch(PDO::FETCH_ASSOC);
        if(!$a||!$b) throw new Exception('الحساب غير موجود.');
        if($a['balance']<$amount) throw new Exception('الرصيد غير كافٍ في الحساب المرسل.');
        $converted=convertAmount($amount,$a['currency'],$b['currency']);
        $db->prepare("UPDATE accounts SET balance=balance-? WHERE code=?")->execute([$amount,$from]);
        $db->prepare("UPDATE accounts SET balance=balance+? WHERE code=?")->execute([$converted,$to]);
        $db->prepare("INSERT INTO transfers(from_account,to_account,amount,from_currency,converted_amount,to_currency,created_at) VALUES(?,?,?,?,?,?,datetime('now'))")->execute([$from,$to,$amount,$a['currency'],$converted,$b['currency']]);
        $db->commit(); $message='تم التحويل بنجاح بطريقة Spaghetti.';
    }catch(Exception $e){ $db->rollBack(); $error=$e->getMessage(); }
}
$accounts=$db->query("SELECT * FROM accounts ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$transfers=$db->query("SELECT * FROM transfers ORDER BY id DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="ar"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Spaghetti Transfer</title><link rel="stylesheet" href="assets/style.css"></head><body><main class="wrap"><section class="hero"><div><span class="badge">طريقة 1 · Spaghetti</span><h1 class="title">تحويل مالي بين الحساب اليمني والسعودي</h1><p class="subtitle">كل شيء هنا داخل ملف واحد: الاتصال بقاعدة البيانات، منطق التحويل، والحفظ، والواجهة.</p></div><div class="glass logo"><div class="coin"></div></div></section><?php if($message): ?><div class="alert"><?=htmlspecialchars($message)?></div><?php endif; ?><?php if($error): ?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif; ?><section class="grid"><form class="glass panel" method="post">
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
</form><div class="glass panel"><h2>الأرصدة الحالية</h2><div class="accounts"><?php foreach($accounts as $a): ?><div class="card"><b><?=$a['holder']?></b><div class="amount"><?=number_format($a['balance'],2)?></div><span class="currency"><?=$a['currency']?></span><p><?=$a['code']?></p></div><?php endforeach; ?></div></div></section><section class="glass panel" style="margin-top:20px"><h2>آخر التحويلات</h2><table class="table"><tr><th>من</th><th>إلى</th><th>المبلغ</th><th>المبلغ المحول</th><th>الوقت</th></tr><?php foreach($transfers as $t): ?><tr><td><?=$t['from_account']?></td><td><?=$t['to_account']?></td><td><?=number_format($t['amount'],2).' '.$t['from_currency']?></td><td><?=number_format($t['converted_amount'],2).' '.$t['to_currency']?></td><td><?=$t['created_at']?></td></tr><?php endforeach; ?></table></section><p class="footer">Spaghetti PHP + SQLite</p></main><script>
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
