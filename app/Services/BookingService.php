<?php
namespace App\Services;
use App\Models\Appointment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class BookingService
{
    /**
     * Create an appointment with server-side conflict checks inside a
     * transaction. Overlapping active appointments for the same doctor
     * (or, when set, the same pet) are rejected. On MySQL/InnoDB the
     * SELECT ... FOR UPDATE serializes concurrent bookings.
     * Times are "HH:MM" local clinic times; date is Gregorian Y-m-d storage.
     */
    public function book(array $data, ?int $createdBy = null): Appointment
    {
        $start = $data['start_time']; $end = $data['end_time'];
        if ($end <= $start) throw ValidationException::withMessages(['end_time' => 'ساعت پایان باید بعد از ساعت شروع باشد.']);
        if (($data['appointment_date'] ?? null) && $data['appointment_date'] < now()->toDateString()) {
            throw ValidationException::withMessages(['appointment_date' => 'تاریخ نوبت نمی‌تواند در گذشته باشد.']);
        }
        return DB::transaction(function () use ($data, $createdBy, $start, $end) {
            $doctorConflict = Appointment::query()
                ->where('doctor_id', $data['doctor_id'])
                ->whereDate('appointment_date', $data['appointment_date'])
                ->whereIn('status', ['pending','confirmed'])
                ->where('start_time', '<', $end)
                ->where('end_time', '>', $start)
                ->lockForUpdate()->exists();
            if ($doctorConflict) {
                throw ValidationException::withMessages(['start_time' => 'در این ساعت برای پزشک انتخاب‌شده نوبت دیگری ثبت شده است. ساعت دیگری انتخاب کنید.']);
            }
            if (!empty($data['pet_id'])) {
                $petConflict = Appointment::query()
                    ->where('pet_id', $data['pet_id'])
                    ->whereDate('appointment_date', $data['appointment_date'])
                    ->whereIn('status', ['pending','confirmed'])
                    ->where('start_time', '<', $end)
                    ->where('end_time', '>', $start)
                    ->lockForUpdate()->exists();
                if ($petConflict) {
                    throw ValidationException::withMessages(['start_time' => 'این حیوان در این ساعت نوبت دیگری دارد.']);
                }
            }
            return Appointment::create([
                'customer_id' => $data['customer_id'],
                'pet_id' => $data['pet_id'] ?? null,
                'doctor_id' => $data['doctor_id'],
                'appointment_date' => $data['appointment_date'],
                'start_time' => $start,
                'end_time' => $end,
                'status' => $data['status'] ?? 'pending',
                'reason' => $data['reason'] ?? null,
                'notes' => $data['notes'] ?? null,
                'created_by' => $createdBy,
            ]);
        });
    }
    /** Busy HH:MM ranges for a doctor on a date (for the availability picker). */
    public function busyRanges(int $doctorId, string $date): array
    {
        return Appointment::query()->where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $date)
            ->whereIn('status', ['pending','confirmed'])
            ->orderBy('start_time')
            ->get(['start_time','end_time'])
            ->map(fn ($a) => ['start' => substr((string) $a->start_time, 0, 5), 'end' => substr((string) $a->end_time, 0, 5)])
            ->all();
    }
}
