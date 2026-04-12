<?php

namespace App\Http\Controllers;

use App\Models\GrantForm;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PageController extends Controller
{
    public function home()
    {
        return Inertia::render('Welcome');
    }

    public function form()
    {
        return Inertia::render('Form');
    }

    public function results()
    {
        $application = GrantForm::where('user_id', Auth::id())->latest()->first(); 

        return Inertia::render('Result', [
            'application' => $application,
        ]);
    }

    public function grantApplication() {}
}
