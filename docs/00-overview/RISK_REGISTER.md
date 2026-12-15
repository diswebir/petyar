# Risk Register

| ID | ریسک | اثر | کاهش/شرط بستن |
|---|---|---|---|
| R01 | PHP/DB/extensions نامتناسب cPanel | بحرانی | host inventory و clean-install proof قبل از stack freeze. |
| R02 | private storage زیر web root | بحرانی | document root به public؛ آزمون direct URL؛ deny rules fallback. |
| R03 | booking race | بحرانی | transaction/locking و parallel test روی DB واقعی منتخب. |
| R04 | tenancy نامشخص | بحرانی | تصمیم قبل از schema؛ tenant scope همه queryها اگر لازم. |
| R05 | SMS provider برای phone login نامشخص | متوسط/بالا | P05-T007 را BLOCKED نگه‌دار؛ provider sandbox/قیمت/OTP سیاست را قبل از تکمیل auth انتخاب کن؛ secrets خارج repository. |
| R06 | Jalali/timezone جابه‌جایی تاریخ | بالا | کتابخانه معتبر و boundary round-trip tests. |
| R07 | backup timeout/حجم | بالا | تست اندازه و محدودیت؛ restore drill. |
| R08 | backup message leak | بحرانی | رمزنگاری، کلید جدا، consent و redaction. |
| R09 | PHI/secrets در log | بحرانی | allowlist و redaction tests. |
| R10 | بدون cPanel staging | بالا | صراحت درباره سطح اطمینان؛ release VERIFIED متوقف. |
| R11 | پت‌شاپ به معنی POS/inventory باشد | بالا | scope owner sign-off. |
| R12 | گستردگی پروژه/بودجه/زمان | بالا | مالک MVP/release slicing را تأیید کند. |
| R13 | archive بدون بازیابی | بحرانی | restore drill مستقل. |
| R14 | upload مخرب یا public | بحرانی | validate MIME/size, opaque name, private path and policy download. |
| R15 | تغییر schedule نوبت قدیمی را تغییر دهد | بالا | appointment duration/break snapshot و regression test. |
