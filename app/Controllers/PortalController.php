<?php

namespace App\Controllers;

use App\Models\Plan;
use App\Support\View;

class PortalController
{
    public function splash(): void
    {
        View::render('portal/splash', ['title' => 'Welcome']);
    }

    public function plans(): void
    {
        $plans = Plan::findAllActive();
        View::render('portal/plans', ['title' => 'Choose a Plan', 'plans' => $plans]);
    }

    public function status(): void
    {
        // Logic to get user's session status will be added later
        View::render('portal/status', ['title' => 'Your Status']);
    }

    public function success(): void
    {
        View::render('portal/success', ['title' => 'Payment Successful']);
    }

    public function login(): void
    {
        // This would typically have more logic, but for now, we'll just show a view
        View::render('portal/login', ['title' => 'Login']);
    }
}
