<?php
namespace App\Controllers;

use App\Models\ScheduleModel;
use App\Models\UserModel;

class ScheduleController
{
    private function schedules(): ScheduleModel { return new ScheduleModel(db()); }

    /** Resolve target doctor for the current user (doctor=self, admin=route id). */
    private function resolveDoctor(?string $idParam): array
    {
        $u = current_user();
        if (!$u) redirect('/login');
        if ($u['role_name'] === 'doctor') {
            $doc = (new UserModel(db()))->findById((int)$u['id']);
            if (!$doc) throw new \HttpNotFound('پزشک یافت نشد.');
            return $doc;
        }
        if ($u['role_name'] === 'admin' && $idParam !== null && $idParam !== '') {
            require_perm('schedule.view');
            $doc = (new UserModel(db()))->findById((int)$idParam);
            if (!$doc || $doc['role_name'] !== 'doctor') throw new \HttpNotFound('پزشک یافت نشد.');
            return $doc;
        }
        throw new \HttpForbidden('دسترسی ندارید.');
    }

    private function manageUrl(array $doctor): string
    {
        return current_role() === 'doctor' ? '/doctor/schedule' : '/admin/doctors/' . $doctor['id'] . '/schedule';
    }

    private function manage(?string $idParam): void
    {
        $this->requirePagePerm();
        $doctor = $this->resolveDoctor($idParam);
        $weekly = [];
        foreach ($this->schedules()->weeklyForDoctor((int)$doctor['id']) as $r) {
            $weekly[(int)$r['weekday']] = $r;
        }
        view('schedules/manage', [
            'title' => 'برنامه کاری پزشک',
            'doctor' => $doctor,
            'weekly' => $weekly,
            'weekdayNames' => ScheduleModel::weekdayNames(),
            'exceptions' => $this->schedules()->exceptionsForDoctor((int)$doctor['id'], true),
            'doctorsForException' => current_role() === 'admin' ? (new UserModel(db()))->listAllDoctors() : [],
            'manageUrl' => $this->manageUrl($doctor),
        ]);
    }

    private function requirePagePerm(): void
    {
        require_auth();
        if (current_role() === 'doctor') require_perm('schedule.view');
        elseif (current_role() === 'admin') require_perm('schedule.view');
        else throw new \HttpForbidden('دسترسی ندارید.');
    }

    public function doctorManage(): void { $this->manage(null); }
    public function adminManage(string $id): void { $this->manage($id); }

    public function saveWeekly(?string $idParam = null): void
    {
        require_auth();
        require_perm('schedule.edit');
        // Admin must explicitly target a doctor; doctor targets self.
        if (current_role() === 'admin' && ($idParam === null || $idParam === '')) {
            throw new \HttpForbidden('پزشک مشخص نیست.');
        }
        $doctor = $this->resolveDoctor($idParam);
        $rows = [];
        for ($wd = 0; $wd < 7; $wd++) {
            if (post('weekday_' . $wd . '_enabled') !== '1') continue;
            $start = normalize_digits(post('weekday_' . $wd . '_start'));
            $end = normalize_digits(post('weekday_' . $wd . '_end'));
            if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $start) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $end) || $start >= $end) {
                fail_with('ساعت شروع و پایان «' . ScheduleModel::weekdayNames()[$wd] . '» معتبر نیست.', $this->manageUrl($doctor));
            }
            $rows[] = ['weekday' => $wd, 'start_time' => $start, 'end_time' => $end];
        }
        try {
            $this->schedules()->replaceWeekly((int)$doctor['id'], $rows);
        } catch (\Throwable $e) {
            fail_with('خطا در ذخیره برنامه کاری: ' . $e->getMessage(), $this->manageUrl($doctor));
        }
        audit_log('doctor_schedule_updated', 'user', (int)$doctor['id'], 'به‌روزرسانی برنامه کاری هفتگی پزشک');
        success_with('برنامه کاری هفتگی ذخیره شد.', $this->manageUrl($doctor));
    }

    public function doctorSaveWeekly(): void { $this->saveWeekly(null); }
    public function adminSaveWeekly(string $id): void { $this->saveWeekly($id); }

    public function createException(): void
    {
        $u = require_auth();
        require_perm('schedule.edit');
        $role = current_role();

        $type = post('exception_type');
        if (!in_array($type, ['leave', 'holiday', 'extra_shift'], true)) {
            fail_with('نوع استثنا معتبر نیست.', '/doctor/schedule');
        }
        if ($role === 'doctor') {
            if ($type === 'holiday') fail_with('ثبت تعطیلی کلینیک فقط توسط مدیر انجام می‌شود.', '/doctor/schedule');
            $doctorId = (int)$u['id'];
        } elseif ($role === 'admin') {
            $raw = post('doctor_user_id');
            $doctorId = $raw === '' ? null : (int)$raw;
            if ($type === 'extra_shift' && !$doctorId) fail_with('برای شیفت اضافه، پزشک را انتخاب کنید.', '/admin/doctors');
        } else {
            throw new \HttpForbidden('دسترسی ندارید.');
        }

        $back = $role === 'doctor' ? '/doctor/schedule' : ($doctorId ? '/admin/doctors/' . $doctorId . '/schedule' : '/admin/doctors');
        $gregDate = \Jalali::parseInput(post('exception_date_jalali'));
        if ($gregDate === null) fail_with('تاریخ معتبر نیست. قالب درست: ۱۴۰۵/۱۰/۰۶', $back);

        $allDay = post('all_day') === '1';
        $start = null; $end = null;
        if ($type === 'extra_shift') {
            $start = normalize_digits(post('start_time'));
            $end = normalize_digits(post('end_time'));
            if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $start) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $end) || $start >= $end) {
                fail_with('برای شیفت اضافه ساعت شروع و پایان معتبر وارد کنید.', $back);
            }
        } elseif (!$allDay) {
            $start = normalize_digits(post('start_time'));
            $end = normalize_digits(post('end_time'));
            if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $start) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $end) || $start >= $end) {
                fail_with('ساعت شروع و پایان استثنا معتبر نیست (یا گزینه «تمام‌روز» را بزنید).', $back);
            }
        }

        $id = $this->schedules()->createException([
            'doctor_user_id' => $doctorId,
            'exception_type' => $type,
            'exception_date' => $gregDate,
            'start_time' => $start,
            'end_time' => $end,
            'title' => post('title') ?: null,
            'notes' => post('notes') ?: null,
            'created_by' => (int)$u['id'],
        ]);
        audit_log('schedule_exception_created', 'schedule_exception', $id, "ثبت استثنای برنامه کاری ($type) در $gregDate");
        success_with('استثنای برنامه کاری ثبت شد.', $back);
    }

    public function deleteException(string $id): void
    {
        $u = require_auth();
        require_perm('schedule.edit');
        $exc = $this->schedules()->findException((int)$id);
        if (!$exc) throw new \HttpNotFound('مورد یافت نشد.');
        if (current_role() === 'doctor' && (int)($exc['doctor_user_id'] ?? 0) !== (int)$u['id']) {
            throw new \HttpForbidden('دسترسی ندارید.');
        }
        $this->schedules()->deleteException((int)$id);
        audit_log('schedule_exception_deleted', 'schedule_exception', (int)$id, 'حذف استثنای برنامه کاری');
        $back = current_role() === 'doctor'
            ? '/doctor/schedule'
            : (!empty($exc['doctor_user_id']) ? '/admin/doctors/' . $exc['doctor_user_id'] . '/schedule' : '/admin/doctors');
        success_with('مورد برنامه کاری حذف شد.', $back);
    }
}
