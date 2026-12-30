<?php
namespace App\Modules\Core\Services;
use App\Modules\Core\Models\CodeSequence;
use App\Support\Jalali;
use Illuminate\Support\Facades\DB;
class SequenceCodeGenerator
{
    /** Atomic-ish unique code: {PREFIX}-{JalaliYear}-{00001} inside a transaction. */
    public function generate(string $prefix, int $pad = 5, bool $withYear = true): string
    {
        $prefix = strtoupper(preg_replace('/[^A-Za-z]/', '', $prefix) ?: 'CODE');
        $year = 0;
        if ($withYear) {
            $year = Jalali::fromGregorian((int) now()->format('Y'), (int) now()->format('n'), (int) now()->format('j'))[0];
        }
        return DB::transaction(function () use ($prefix, $pad, $withYear, $year) {
            $row = CodeSequence::firstOrCreate(['prefix' => $prefix, 'jalali_year' => $year], ['current_value' => 0]);
            $row = CodeSequence::whereKey($row->id)->lockForUpdate()->firstOrFail();
            $row->current_value++;
            $row->save();
            $seq = str_pad((string) $row->current_value, $pad, '0', STR_PAD_LEFT);
            return $withYear ? "{$prefix}-{$year}-{$seq}" : "{$prefix}-{$seq}";
        });
    }
}
