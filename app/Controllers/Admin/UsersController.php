<?php

namespace App\Controllers\Admin;

use App\Models\User;
use App\Support\View;
use App\Support\Validator;

class UsersController
{
    public function index(): void
    {
        $users = User::findAll();
        View::render('admin/users/index', [
            'title' => 'Manage Users',
            'users' => $users
        ], 'admin/layout');
    }

    public function create(): void
    {
        View::render('admin/users/create', [
            'title' => 'Add New User',
        ], 'admin/layout');
    }

    public function store(): void
    {
        $validator = new Validator($_POST);
        $validator->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'email',
            'password' => 'required',
            'role' => 'required',
        ]);

        if ($validator->getErrors()) {
            // In a real app, you'd redirect back with errors and old input
            die('Validation failed.');
        }

        $user = new User();
        $user->name = $_POST['name'];
        $user->phone = $_POST['phone'];
        $user->email = $_POST['email'];
        $user->password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $user->role = $_POST['role'];
        $user->status = $_POST['status'] ?? 1;
        $user->save();

        header('Location: /admin/users');
        exit();
    }

    public function edit(int $id): void
    {
        $user = User::find($id);
        if (!$user) {
            http_response_code(404);
            die('User not found.');
        }
        View::render('admin/users/edit', [
            'title' => 'Edit User',
            'user' => $user,
        ], 'admin/layout');
    }

    public function update(int $id): void
    {
        $user = User::find($id);
        if (!$user) {
            http_response_code(404);
            die('User not found.');
        }

        $validator = new Validator($_POST);
        $validator->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'email',
            'role' => 'required',
        ]);

        if ($validator->getErrors()) {
            die('Validation failed.');
        }

        $user->name = $_POST['name'];
        $user->phone = $_POST['phone'];
        $user->email = $_POST['email'];
        $user->role = $_POST['role'];
        $user->status = $_POST['status'] ?? 1;

        if (!empty($_POST['password'])) {
            $user->password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }

        $user->save();

        header('Location: /admin/users');
        exit();
    }

    public function destroy(int $id): void
    {
        $user = User::find($id);
        if ($user) {
            // Add a delete method to the User model
            $user->delete();
        }
        header('Location: /admin/users');
        exit();
    }
}
