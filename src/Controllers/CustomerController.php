<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Customer;
use App\Services\Validator;
use App\Support\{Auth, Csrf, Flash, View};

final class CustomerController extends BaseController
{
    public function index(): void
    {
        Auth::need('admin', 'mechanic');
        View::render('customers/index', ['title' => 'Customers', 'customers' => (new Customer())->all()]);
    }

    public function form(): void
    {
        Auth::need();
        $id = $this->intParam($_GET, 'id');
        $input = ['customer_id' => 0, 'full_name' => '', 'phone' => '', 'email' => ''];
        if ($id) {
            Auth::need('admin', 'mechanic');
            $input = (new Customer())->find($id) ?? $this->notFound();
        }
        View::render('customers/form', ['title' => $id ? 'Edit customer' : 'New customer', 'input' => $input, 'errors' => []]);
    }

    public function save(): void
    {
        Auth::need();
        Csrf::guard();
        $id = $this->intParam($_POST, 'customer_id');
        if ($id) Auth::need('admin', 'mechanic');
        $input = [
            'customer_id' => $id,
            'full_name' => trim($_POST['full_name'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
        ];
        $errors = Validator::customer($input, $id);
        if ($errors) {
            View::render('customers/form', ['title' => $id ? 'Edit customer' : 'New customer', 'input' => $input, 'errors' => $errors]);
            return;
        }
        $model = new Customer();
        if ($id) {
            if (!$model->find($id)) { Flash::error('Customer not found.'); redirect('customers'); }
            $model->update($id, $input);
            Flash::success('Customer updated.');
        } else {
            $model->create($input);
            Flash::success('Customer created.');
        }
        redirect(Auth::is('customer') ? 'dashboard' : 'customers');
    }

    public function delete(): void
    {
        Auth::need('admin');
        Csrf::guard();
        $id = $this->intParam($_POST, 'id');
        try {
            Flash::set(...((new Customer())->delete($id) ? ['success', 'Customer deleted.'] : ['error', 'Customer not found.']));
        } catch (\PDOException $e) {
            Flash::error('This customer still has vehicles, so it cannot be deleted.');
        }
        redirect('customers');
    }
}
