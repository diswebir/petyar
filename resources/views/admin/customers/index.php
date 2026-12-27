<?php page_title('مشتریان'); ?>
<div class="page-head">
    <div>
        <h1 class="page-head__title">مشتریان</h1>
        <p class="page-head__desc"><?= fa_num($customers['total']) ?> مشتری ثبت شده است.</p>
    </div>
    <div class="page-actions">
        <a class="btn" href="<?= e(url('/admin/customers/create')) ?>"><?= icon('user-plus') ?> مشتری جدید</a>
    </div>
</div>

<div class="card">
    <form class="search-form mb-2" method="get" action="<?= e(url('/admin/customers')) ?>">
        <input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="جستجو با نام، موبایل یا کد ملی">
        <button class="btn btn--outline" type="submit"><?= icon('search', 'icon icon--sm') ?> جستجو</button>
        <?php if ($search !== ''): ?>
            <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/customers')) ?>">حذف فیلتر</a>
        <?php endif; ?>
    </form>

    <?php if ($customers['items'] === []): ?>
        <div class="empty"><?= icon('users') ?><div>مشتری‌ای یافت نشد.</div></div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>نام</th>
                    <th>موبایل</th>
                    <th>حیوانات</th>
                    <th>پزشک</th>
                    <th>ورود مشتری</th>
                    <th>تاریخ ثبت</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($customers['items'] as $customer): ?>
                    <tr>
                        <td><a href="<?= e(url('/admin/customers/' . $customer['id'])) ?>"><?= e($customer['full_name']) ?></a></td>
                        <td dir="ltr"><?= fa_num($customer['mobile']) ?></td>
                        <td><?= fa_num($customer['pets_count']) ?></td>
                        <td><?= e($customer['doctor_name'] ?? '—') ?></td>
                        <td>
                            <?php if ($customer['user_id'] !== null): ?>
                                <span class="badge badge--success">فعال</span>
                            <?php else: ?>
                                <span class="badge badge--muted">ندارد</span>
                            <?php endif; ?>
                        </td>
                        <td class="nowrap"><?= e(jdate($customer['created_at'])) ?></td>
                        <td class="actions">
                            <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/customers/' . $customer['id'] . '/edit')) ?>">ویرایش</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
        $page = $customers['page'];
        $pages = $customers['pages'];
        include app()->path('resources/views/partials/pagination.php');
        ?>
    <?php endif; ?>
</div>
