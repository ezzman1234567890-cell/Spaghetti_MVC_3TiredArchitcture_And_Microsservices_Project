# برنامج تحويل مبلغ مالي - PHP + Database

هذه الحزمة تحتوي على 4 تطبيقات مستقلة لنفس فكرة تحويل مبلغ من حساب إلى حساب آخر بين الريال اليمني YER والريال السعودي SAR:

1. `01-spaghetti` — طريقة Spaghetti في ملف PHP واحد تقريباً.
2. `02-three-layered` — طريقة Three Layered Architecture: عرض + خدمة + بيانات.
3. `03-mvc` — طريقة MVC: Model + View + Controller.
4. `04-microservices` — طريقة Microservices مبسطة: Gateway + Account Service + Transfer Service.

## المتطلبات
- PHP 8 أو أحدث.
- إضافة SQLite مفعلة في PHP.

## بيانات افتراضية
- الحساب اليمني: `YEM-1001` برصيد `500000 YER`.
- الحساب السعودي: `SAU-2001` برصيد `10000 SAR`.
- سعر الصرف الافتراضي داخل الكود: `1 SAR = 140 YER`.

## تشغيل النسخ الثلاث الأولى
ادخل إلى مجلد النسخة ثم شغل:

```bash
php -S localhost:8000
```

ثم افتح المتصفح على:

```text
http://localhost:8000
```

مثال:

```bash
cd 01-spaghetti
php -S localhost:8000
```

## تشغيل نسخة Microservices
افتح 3 نوافذ Terminal:

```bash
cd 04-microservices/account-service
php -S localhost:9001
```

```bash
cd 04-microservices/transfer-service
php -S localhost:9002
```

```bash
cd 04-microservices/gateway
php -S localhost:9000
```

ثم افتح:

```text
http://localhost:9000
```

## ملاحظات تعليمية
- Spaghetti: سريع لكنه غير منظم وصعب الصيانة.
- Three Layered: يفصل الواجهة عن منطق العمل عن قاعدة البيانات.
- MVC: مناسب لتطبيقات الويب المنظمة.
- Microservices: كل خدمة مسؤولة عن جزء مستقل ويمكن تشغيلها بشكل منفصل.
