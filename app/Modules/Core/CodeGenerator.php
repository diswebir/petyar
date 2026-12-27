<?php
declare(strict_types=1);

namespace App\Modules\Core;

use App\Core\Jalali;
use PDO;

/** Human codes: CUS-{jy}-00001, PET-{jy}-00001, APT-{jy}-000001, DOC-0001. Call inside a transaction when race matters. */
final class CodeGenerator
{
    public function __construct(private PDO $pdo) {}

    public function customerCode(): string
    {
        return $this->prefixed('customers', 'customer_code', 'CUS', 5, true);
    }

    public function petCode(): string
    {
        return $this->prefixed('pets', 'pet_code', 'PET', 5, true);
    }

    public function appointmentCode(): string
    {
        return $this->prefixed('appointments', 'appointment_code', 'APT', 6, true);
    }

    public function doctorCode(): string
    {
        return $this->prefixed('doctors', 'doctor_code', 'DOC', 4, false);
    }

    private function prefixed(string $table, string $column, string $prefix, int $width, bool $withYear): string
    {
        $jy = Jalali::currentYear();
        $pattern = $withYear ? ($prefix . '-' . $jy . '-%') : ($prefix . '-%');
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM ' . $table . ' WHERE ' . $column . ' LIKE ?');
        $stmt->execute([$pattern]);
        $seq = (int)$stmt->fetchColumn() + 1;
        $code = $withYear
            ? sprintf('%s-%d-%0' . $width . 'd', $prefix, $jy, $seq)
            : sprintf('%s-%0' . $width . 'd', $prefix, $seq);
        // Extremely defensive: bump until free (unique index is the real guard).
        $check = $this->pdo->prepare('SELECT COUNT(*) FROM ' . $table . ' WHERE ' . $column . ' = ?');
        for ($i = 0; $i < 50; $i++) {
            $check->execute([$code]);
            if ((int)$check->fetchColumn() === 0) {
                break;
            }
            $seq++;
            $code = $withYear
                ? sprintf('%s-%d-%0' . $width . 'd', $prefix, $jy, $seq)
                : sprintf('%s-%0' . $width . 'd', $prefix, $seq);
        }
        return $code;
    }
}
