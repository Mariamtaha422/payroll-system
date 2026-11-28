<?php

namespace App\Http\Controllers;

use App\Models\systemUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class systemLogin extends Controller
{
    public function loginPage()
    {
        return view('systemLogin.loginPage');
    }

    public function checkLogin(Request $request)
    {
        $request->validate([
            'loginName' => 'required',
            'password' => 'required',
        ]);

        $checkedUser = systemUser::where(
            'loginName',
            $request->loginName
        )->first();

        if ($checkedUser && Hash::check($request->password, $checkedUser->password)) {

            $token = Hash::make(time() . $checkedUser->id);

            $checkedUser->token = $token;
            $checkedUser->save();

            Session::put('loginToken', $token);
            Session::put('loginRole', $checkedUser->role);
            Session::put('fullName', $checkedUser->fullName);

            // Admin Login
            if ($checkedUser->role == 'adminRole') {
                return redirect()->route('admin.index');
            }

            // Salary Editor Login
            if ($checkedUser->role == 'salaryEditorRole') {
                return redirect()->route('salaryEditor.months');
            }
        }

        return back()->with('error', 'Invalid Login Name or Password');
    }

    public function logout()
    {
        $checkedUser = systemUser::where(
            'token',
            Session::get('loginToken')
        )->first();

        if ($checkedUser) {
            $checkedUser->token = '0';
            $checkedUser->save();
        }

        Session::flush();

        return redirect()->route('signin');
    }
}
