<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\{Customer, Vehicle};
use App\Services\Validator;
use App\Support\{Auth, Csrf, Flash, View};

final class VehicleController extends BaseController
{
    public function index(): void
    {
        Auth::need();
        $q = trim($_GET['q'] ?? '');
        View::render('vehicles/index', ['title' => 'Vehicles', 'vehicles' => (new Vehicle())->search($q), 'q' => $q]);
    }

    public function form(): void
    {
        Auth::need();
        $id = $this->intParam($_GET, 'id');
        $input = ['vehicle_id' => 0, 'customer_id' => '', 'plate_no' => '', 'model' => '', 'year' => ''];
        if ($id) {
            Auth::need('admin', 'mechanic');
            $input = (new Vehicle())->find($id) ?? $this->notFound();
        }
        $this->show($id, $input, []);
    }

    public function save(): void
    {
        Auth::need();
        Csrf::guard();
        $id = $this->intParam($_POST, 'vehicle_id');
        if ($id) Auth::need('admin', 'mechanic');
        $input = [
            'vehicle_id' => $id,
            'customer_id' => trim($_POST['customer_id'] ?? ''),
            'plate_no' => strtoupper(trim($_POST['plate_no'] ?? '')),
            'model' => trim($_POST['model'] ?? ''),
            'year' => trim($_POST['year'] ?? ''),
        ];
        $errors = Validator::vehicle($input, $id);
        if ($errors) { $this->show($id, $input, $errors); return; }
        $model = new Vehicle();
        if ($id) {
            if (!$model->find($id)) { Flash::error('Vehicle not found.'); redirect('vehicles'); }
            $model->update($id, $input);
            Flash::success('Vehicle updated.');
        } else {
            $model->create($input);
            Flash::success('Vehicle created.');
        }
        redirect('vehicles');
    }

    public function delete(): void
    {
        Auth::need('admin');
        Csrf::guard();
        $id = $this->intParam($_POST, 'id');
        try {
            Flash::set(...((new Vehicle())->delete($id) ? ['success', 'Vehicle deleted.'] : ['error', 'Vehicle not found.']));
        } catch (\PDOException $e) {
            Flash::error('This vehicle still has repair jobs, so it cannot be deleted.');
        }
        redirect('vehicles');
    }

    private function show(int $id, array $input, array $errors): void
    {
        View::render('vehicles/form', [
            'title' => $id ? 'Edit vehicle' : 'New vehicle',
            'input' => $input, 'errors' => $errors, 'customers' => (new Customer())->all(),
        ]);
    }
}
