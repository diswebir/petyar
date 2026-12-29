<?php
namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PetModel;
use App\Models\AppointmentModel;

class DashboardController
{
    public function landing(): void
    {
        $u = require_auth();
        match ($u['role_name'] ?? '') {
            'admin' => redirect('/admin'),
            'doctor' => redirect('/doctor'),
            'customer' => redirect('/customer'),
            default => redirect('/login'),
        };
    }

    public function admin(): void
    {
        require_role(['admin']);
        $pdo = db();
        $users = new UserModel($pdo);
        $pets = new PetModel($pdo);
        $today = today_local_date();
        $count = function (string $sql, array $args = []) use ($pdo) {
            $s = $pdo->prepare($sql); $s->execute($args);
            return (int)$s->fetch()['c'];
        };
        $stats = [
            'customers' => $users->countByRole('customer'),
            'doctors' => $users->countByRole('doctor'),
            'pets' => $pets->countAll(),
            'today_appointments' => $count("SELECT COUNT(*) c FROM appointments WHERE appointment_date=?", [$today]),
            'pending' => $count("SELECT COUNT(*) c FROM appointments WHERE status='pending' AND appointment_date>=?", [$today]),
            'unvisited_pets' => $count("SELECT COUNT(*) c FROM pets WHERE status='unvisited'"),
        ];
        $todayList = (new AppointmentModel($pdo))->listFiltered(['date' => $today]);
        $upcoming = (new AppointmentModel($pdo))->listFiltered(['upcoming' => 1, 'status' => 'pending']);
        view('dashboard/admin', [
            'title' => 'داشبورد مدیریت',
            'stats' => $stats,
            'todayList' => $todayList,
            'upcomingPending' => array_slice($upcoming, 0, 10),
            'expiringInsurance' => $pets->expiringInsurance(30, 10),
            'schemaOutdated' => setting('schema_version') !== \Config::version(),
            'schemaVersion' => setting('schema_version'),
        ]);
    }

    public function doctor(): void
    {
        $u = require_role(['doctor']);
        $pdo = db();
        $today = today_local_date();
        $model = new AppointmentModel($pdo);
        $todayList = $model->listFiltered(['doctor_id' => (int)$u['id'], 'date' => $today]);
        $upcoming = $model->listFiltered(['doctor_id' => (int)$u['id'], 'upcoming' => 1]);
        $custIds = (new UserModel($pdo))->customerIdsForDoctor((int)$u['id']);
        $pets = (new PetModel($pdo))->listForDoctor((int)$u['id']);
        view('dashboard/doctor', [
            'title' => 'داشبورد پزشک',
            'todayList' => $todayList,
            'upcoming' => array_slice($upcoming, 0, 15),
            'customersCount' => count($custIds),
            'petsCount' => count($pets),
        ]);
    }

    public function customer(): void
    {
        $u = require_role(['customer']);
        $pdo = db();
        $model = new AppointmentModel($pdo);
        $upcoming = $model->listFiltered(['customer_id' => (int)$u['id'], 'upcoming' => 1]);
        $pets = (new PetModel($pdo))->listForOwner((int)$u['id']);
        $unvisited = (new PetModel($pdo))->countUnvisitedByOwner((int)$u['id']);
        view('dashboard/customer', [
            'title' => 'داشبورد من',
            'upcoming' => $upcoming,
            'pets' => $pets,
            'unvisited' => $unvisited,
            'maxUnvisited' => (int)setting('max_unvisited_pets', 3),
        ]);
    }
}
