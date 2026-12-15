# Phase Checklist — P18: Backup & Integrations

## چک‌لیست تسک‌ها
- [ ] `P18-T001` — جداول backup_records و schedule_runs و مدل‌ها (`NOT_STARTED`)
- [ ] `P18-T002` — BackupService: Dump دیتابیس سازگار با هاست + آرشیو فایل‌ها + Manifest + Checksum (`NOT_STARTED`)
- [ ] `P18-T003` — رمزنگاری بکاپ (AES-256-GCM) با کلید خارج از بکاپ (`NOT_STARTED`)
- [ ] `P18-T004` — سیاست نگهداری: حذف نسخه‌های قدیمی طبق keep_copies (`NOT_STARTED`)
- [ ] `P18-T005` — BackupRestoreService و بازیابی امن با تأیید و مجوز (`NOT_STARTED`)
- [ ] `P18-T006` — تنظیمات بکاپ و UI مدیریت بکاپ (دستی/تاریخچه/سلامت) (`NOT_STARTED`)
- [ ] `P18-T007` — زمان‌بندی خودکار: Cron endpoint امن + Scheduler Tasks (انقضا، بکاپ، پاکسازی لاگ) (`NOT_STARTED`)
- [ ] `P18-T008` — RemoteSender: اتصال Telegram و Bale، تست اتصال و ارسال بکاپ رمزنگاری‌شده (`NOT_STARTED`)
- [ ] `P18-T009` — UI تنظیمات پیام‌رسان با تست اتصال و نمایش وضعیت آخرین ارسال + ماسک (`NOT_STARTED`)
- [ ] `P18-T010` — مستندسازی Cron cPanel و تست‌های جامع بکاپ/بازیابی (`NOT_STARTED`)

## چک‌لیست کیفیت فاز
- [ ] همه وابستگی‌ها پیش از شروع تیک خورده‌اند
- [ ] تست‌های اجباری فاز PASS شده‌اند
- [ ] بازبینی کیفیت (Quality Gates) هر تسک ثبت شده است
- [ ] مستندات و Traceability به‌روز شده است
- [ ] PROJECT_STATE.md و HANDOFF.md به‌روز شده‌اند
- [ ] گزارش پایان فاز (`PHASE_COMPLETION_REPORT.md`) تکمیل شده است
