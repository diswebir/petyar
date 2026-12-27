<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\DashboardService;

final class CustomerPanelController extends Controller
{
    public function index(Request $request): Response
    {
        $customer = current_customer();

        return $this->view('customer/dashboard', [
            'customer' => $customer,
            'stats' => (new DashboardService($this->app))->customer((int) $customer['id']),
            'today' => local_today(),
        ]);
    }
}
