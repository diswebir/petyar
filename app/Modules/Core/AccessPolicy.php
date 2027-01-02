<?php
declare(strict_types=1);

namespace App\Modules\Core;

use App\Core\Auth;
use PDO;

/** Ownership/assignment access rules (Backend-enforced, Default-Deny). */
final class AccessPolicy
{
    public function __construct(private PDO $pdo) {}

    public function isAdmin(Auth $auth): bool
    {
        return $auth->hasRole('admin');
    }

    public function isAssignedDoctorToCustomer(int $doctorId, int $customerId): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM doctor_customer_assignments WHERE customer_id = ? AND doctor_id = ? AND is_active = 1'
        );
        $stmt->execute([$customerId, $doctorId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /** Doctor who ever was assigned (for SELF_VIS read of own visits after reassignment). */
    public function wasAssignedDoctorToCustomer(int $doctorId, int $customerId): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM doctor_customer_assignments WHERE customer_id = ? AND doctor_id = ?'
        );
        $stmt->execute([$customerId, $doctorId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function hasAppointmentWithCustomer(int $doctorId, int $customerId): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM appointments WHERE customer_id = ? AND doctor_id = ?');
        $stmt->execute([$customerId, $doctorId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function canViewCustomer(Auth $auth, int $customerId): bool
    {
        if ($this->isAdmin($auth)) {
            return true;
        }
        if ($auth->hasRole('customer')) {
            return $auth->customerId() === $customerId;
        }
        if ($auth->hasRole('doctor')) {
            $doctorId = $auth->doctorId();
            if ($doctorId === null) {
                return false;
            }
            return $this->isAssignedDoctorToCustomer($doctorId, $customerId)
                || $this->hasAppointmentWithCustomer($doctorId, $customerId);
        }
        return false;
    }

    public function customerIdOfPet(int $petId): ?int
    {
        $stmt = $this->pdo->prepare('SELECT customer_id FROM pets WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$petId]);
        $v = $stmt->fetchColumn();
        return $v === false ? null : (int)$v;
    }

    public function canViewPet(Auth $auth, int $petId): bool
    {
        $customerId = $this->customerIdOfPet($petId);
        if ($customerId === null) {
            return false;
        }
        return $this->canViewCustomer($auth, $customerId);
    }

    /**
     * Medical visibility for a doctor:
     * - assigned doctor: all visits
     * - former assigned doctor / doctor with own visits: only visits recorded by self (filtered by caller)
     */
    public function doctorMedicalScope(Auth $auth, int $petId): string
    {
        // returns 'all' | 'own_visits' | 'none'
        if ($this->isAdmin($auth)) {
            return 'all';
        }
        if (!$auth->hasRole('doctor')) {
            return 'none';
        }
        $doctorId = $auth->doctorId();
        $customerId = $this->customerIdOfPet($petId);
        if ($doctorId === null || $customerId === null) {
            return 'none';
        }
        if ($this->isAssignedDoctorToCustomer($doctorId, $customerId)) {
            return 'all';
        }
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM visits WHERE pet_id = ? AND doctor_id = ?');
        $stmt->execute([$petId, $doctorId]);
        if ((int)$stmt->fetchColumn() > 0) {
            return 'own_visits';
        }
        if ($this->wasAssignedDoctorToCustomer($doctorId, $customerId)) {
            return 'own_visits';
        }
        // Temporary access via active appointment
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM appointments WHERE pet_id = ? AND doctor_id = ? AND status IN ('pending','confirmed','in_progress')"
        );
        $stmt->execute([$petId, $doctorId]);
        return (int)$stmt->fetchColumn() > 0 ? 'all' : 'none';
    }
}
