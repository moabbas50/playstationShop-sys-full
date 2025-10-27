<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.user', compact('users'));
    }


    public function destroy($id)

    {
        $user = User::find($id);
        if ($user->is_admin == true) {
            return redirect()->route('get_users')->with('status', ' you can`t delete admin acount');
        } else {
            $user->delete();
            return redirect()->route('get_users')->with('status', ' user delete successfully');
        }
    }
}
