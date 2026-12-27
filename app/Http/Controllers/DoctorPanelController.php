<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\DashboardService;

final class DoctorPanelController extends Controller
{
    public function index(Request $request): Response
    {
        $doctor = current_doctor();

        return $this->view('doctor/dashboard', [
            'doctor' => $doctor,
            'stats' => (new DashboardService($this->app))->doctor((int) $doctor['id']),
            'today' => local_today(),
        ]);
    }
}
