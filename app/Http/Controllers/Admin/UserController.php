<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $text = $request->string('q')->trim()->toString();

        $users = User::where('email', 'like', '%'.$text.'%')
            ->limit(20)
            ->get();

        return view('admin.users.index', ['users' => $users]);
    }
}
