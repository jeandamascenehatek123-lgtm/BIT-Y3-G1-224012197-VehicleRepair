<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\{Customer, RepairJob, Vehicle};
use App\Support\{Auth, View};

final class DashboardController extends BaseController
{
    public function index(): void
    {
        Auth::need();
        View::render('dashboard/index', [
            'title' => 'Dashboard',
            'customers' => (new Customer())->count(),
            'vehicles' => (new Vehicle())->count(),
            'statuses' => (new RepairJob())->statusCounts(),
        ]);
    }
}
