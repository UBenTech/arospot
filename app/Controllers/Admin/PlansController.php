<?php

namespace App\Controllers\Admin;

use App\Models\Plan;
use App\Support\View;
use App\Support\Validator;

class PlansController
{
    public function index(): void
    {
        $plans = Plan::findAll();
        View::render('admin/plans/index', [
            'title' => 'Manage Plans',
            'plans' => $plans
        ], 'admin/layout');
    }

    public function create(): void
    {
        View::render('admin/plans/create', [
            'title' => 'Add New Plan',
        ], 'admin/layout');
    }

    public function store(): void
    {
        $validator = new Validator($_POST);
        $validator->validate([
            'name' => 'required',
            'type' => 'required',
            'price_cents' => 'required|numeric',
        ]);

        if ($validator->getErrors()) {
            die('Validation failed.');
        }

        $plan = new Plan();
        $plan->name = $_POST['name'];
        $plan->type = $_POST['type'];
        $plan->duration_minutes = !empty($_POST['duration_minutes']) ? (int)$_POST['duration_minutes'] : null;
        $plan->data_mb = !empty($_POST['data_mb']) ? (int)$_POST['data_mb'] : null;
        $plan->price_cents = (int)$_POST['price_cents'];
        $plan->currency = $_POST['currency'] ?? 'UGX';
        $plan->is_active = $_POST['is_active'] ?? 1;
        $plan->save();

        header('Location: /admin/plans');
        exit();
    }

    public function edit(int $id): void
    {
        $plan = Plan::find($id);
        if (!$plan) {
            http_response_code(404);
            die('Plan not found.');
        }
        View::render('admin/plans/edit', [
            'title' => 'Edit Plan',
            'plan' => $plan,
        ], 'admin/layout');
    }

    public function update(int $id): void
    {
        $plan = Plan::find($id);
        if (!$plan) {
            http_response_code(404);
            die('Plan not found.');
        }

        $validator = new Validator($_POST);
        $validator->validate([
            'name' => 'required',
            'type' => 'required',
            'price_cents' => 'required|numeric',
        ]);

        if ($validator->getErrors()) {
            die('Validation failed.');
        }

        $plan->name = $_POST['name'];
        $plan->type = $_POST['type'];
        $plan->duration_minutes = !empty($_POST['duration_minutes']) ? (int)$_POST['duration_minutes'] : null;
        $plan->data_mb = !empty($_POST['data_mb']) ? (int)$_POST['data_mb'] : null;
        $plan->price_cents = (int)$_POST['price_cents'];
        $plan->currency = $_POST['currency'] ?? 'UGX';
        $plan->is_active = $_POST['is_active'] ?? 1;
        $plan->save();

        header('Location: /admin/plans');
        exit();
    }

    public function destroy(int $id): void
    {
        $plan = Plan::find($id);
        if ($plan) {
            $plan->delete();
        }
        header('Location: /admin/plans');
        exit();
    }
}
