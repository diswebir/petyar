<?php
/** @var array<string,mixed> $appointment */
/** @var string $action */
?>
<form method="post" action="<?= e(url($action)) ?>" class="stack">
    <?= csrf_field() ?>
    <div class="form-grid">
        <div class="field field--full">
            <label for="chief_complaint">شرح شکایت / علت مراجعه</label>
            <textarea class="textarea" id="chief_complaint" name="chief_complaint" rows="2"></textarea>
        </div>
        <div class="field field--full">
            <label for="examination">معاینه بالینی</label>
            <textarea class="textarea" id="examination" name="examination" rows="2"></textarea>
        </div>
        <div class="field field--full">
            <label for="diagnosis">تشخیص اولیه <span class="text-danger">*</span></label>
            <textarea class="textarea" id="diagnosis" name="diagnosis" rows="2" required></textarea>
        </div>
        <div class="field">
            <label for="treatment">درمان</label>
            <textarea class="textarea" id="treatment" name="treatment" rows="2"></textarea>
        </div>
        <div class="field">
            <label for="prescription">نسخه دارویی</label>
            <textarea class="textarea" id="prescription" name="prescription" rows="2"></textarea>
        </div>
        <div class="field">
            <label for="visit_weight">وزن هنگام ویزیت (کیلوگرم)</label>
            <input class="input" id="visit_weight" name="weight" inputmode="decimal" dir="ltr">
        </div>
        <div class="field">
            <label for="outcome">نتیجه ویزیت</label>
            <select class="select" id="outcome" name="outcome">
                <option value="treated">درمان شد</option>
                <option value="follow_up">نیاز به پیگیری</option>
                <option value="referred">ارجاع</option>
            </select>
        </div>
        <div class="field field--full">
            <label for="visit_notes">یادداشت</label>
            <textarea class="textarea" id="visit_notes" name="notes" rows="2"></textarea>
        </div>
    </div>
    <div class="form-actions">
        <button class="btn btn--outline" type="submit" name="save" value="1"><?= icon('save') ?> ثبت ویزیت</button>
        <button class="btn" type="submit" name="complete" value="1"><?= icon('check-circle') ?> ثبت ویزیت و تکمیل نوبت</button>
    </div>
</form>
