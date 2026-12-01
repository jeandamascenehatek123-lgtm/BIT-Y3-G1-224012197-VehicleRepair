<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\{RepairJob, User, Vehicle};
use App\Services\Validator;
use App\Support\{Auth, Csrf, Flash, View};

final class RepairJobController extends BaseController
{
    public function index(): void
    {
        Auth::need();
        $status = $_GET['status'] ?? '';
        View::render('jobs/index', ['title' => 'Repair jobs', 'jobs' => (new RepairJob())->all($status), 'status' => $status]);
    }

    public function form(): void
    {
        Auth::need();
        $id = $this->intParam($_GET, 'id');
        $input = ['job_id' => 0, 'vehicle_id' => '', 'mechanic_id' => '', 'description' => '', 'cost' => '0', 'status' => 'pending'];
        if ($id) {
            Auth::need('admin', 'mechanic');
            $input = (new RepairJob())->find($id) ?? $this->notFound();
            $input['mechanic_id'] = (string)($input['mechanic_id'] ?? '');
        }
        $this->show($id, $input, []);
    }

    public function save(): void
    {
        Auth::need();
        Csrf::guard();
        $id = $this->intParam($_POST, 'job_id');
        if ($id) Auth::need('admin', 'mechanic');
        $privileged = Auth::is('admin', 'mechanic');
        $input = [
            'job_id' => $id,
            'vehicle_id' => trim($_POST['vehicle_id'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'mechanic_id' => $privileged ? trim($_POST['mechanic_id'] ?? '') : '',
            'cost' => $privileged ? trim($_POST['cost'] ?? '0') : '0',
            'status' => $privileged ? ($_POST['status'] ?? '') : 'pending',   // customers can only book
        ];
        $errors = Validator::job($input, $privileged);
        if ($errors) { $this->show($id, $input, $errors); return; }
        $data = $input;
        $data['mechanic_id'] = $input['mechanic_id'] === '' ? null : (int)$input['mechanic_id'];
        $data['cost'] = number_format((float)$input['cost'], 2, '.', '');
        $model = new RepairJob();
        if ($id) {
            if (!$model->find($id)) { Flash::error('Repair job not found.'); redirect('jobs'); }
            $model->update($id, $data);
            Flash::success('Repair job updated.');
        } else {
            $model->create($data);
            Flash::success($privileged ? 'Repair job logged.' : 'Repair booked. A mechanic will pick it up soon.');
        }
        redirect('jobs');
    }

    public function delete(): void
    {
        Auth::need('admin');
        Csrf::guard();
        $id = $this->intParam($_POST, 'id');
        Flash::set(...((new RepairJob())->delete($id) ? ['success', 'Repair job deleted.'] : ['error', 'Repair job not found.']));
        redirect('jobs');
    }

    private function show(int $id, array $input, array $errors): void
    {
        View::render('jobs/form', [
            'title' => $id ? 'Edit repair job' : (Auth::is('customer') ? 'Book a repair' : 'Log a repair job'),
            'input' => $input, 'errors' => $errors,
            'vehicles' => (new Vehicle())->options(), 'mechanics' => (new User())->mechanics(),
            'statuses' => RepairJob::STATUSES,
        ]);
    }
}
