<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TwoFactorAuthenticationController extends Controller
{
    //
    public function index()
    {
        $user = Auth::guard('teacher')->user();
        return view('teacher.dashboard.two-factor-auth', [
            'user' => $user,
        ]);
    }
}
