<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\DashboardService;

final class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $service = new DashboardService($this->app);

        return $this->view('admin/dashboard', [
            'stats' => $service->admin(),
            'today' => local_today(),
        ]);
    }
}
