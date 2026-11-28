<?php

namespace App\Http\Controllers;

use App\Models\systemUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SystemUserController extends Controller
{
    public function index()
    {
        $systemUsers = systemUser::latest()->paginate(10);

        return view('systemUsers.index', compact('systemUsers'));
    }

    public function create()
    {
        return view('systemUsers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullName' => ['required', 'string', 'max:45'],
            'loginName' => [
                'required',
                'string',
                'max:45',
                'unique:system_users,loginName',
            ],
            'password' => ['required', 'string', 'max:45'],
            'role' => ['required', 'string', 'max:45'],
        ]);

        $user = new systemUser();

        $user->fullName = $validated['fullName'];
        $user->loginName = $validated['loginName'];
        $user->password = Hash::make($validated['password']);
        $user->role = $validated['role'];
        $user->token = '';

        $user->save();

        return redirect()
            ->route('systemUsers.index')
            ->with('success', 'User created successfully.');
    }
}