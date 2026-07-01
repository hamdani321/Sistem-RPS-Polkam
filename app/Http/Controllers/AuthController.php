<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UsersRoleModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view("auth.login");
    }

    public function logout()
    {
        $user = User::find(session('id'));
        if ($user) {
            $user->status = "LOGOUT";
            $user->save();
        }
        session()->flush();
        return redirect('/login');
    }

    public function role(Request $request)
    {
        $role = $request->post('role');

        $path = match ($role) {
            "1" => "/admin/dashboard",
            "2" => "/kaprodi/dashboard",
            "3" => '/dosen/dashboard',
            default => "/"
        };

        session(['role' => $role]);
        return redirect($path);
    }

    public function role_akses()
    {
        $role = UsersRoleModel::with(['role'])->where('user_id', session('id'))->get();
        return view('auth.pilih-role', compact('role'));
    }

    public function auth(Request $request)
    {

        $credentials = $request->only(['email', 'password']);//$request->except('_token');
        // return response()->json($credentials);
        $result = Auth::attempt($credentials);

        if ($result) {
            
            $user = User::with(['dosen'])->where(['email' => $request->post('email')])->get(['id', "role_id", "username", 'email'])->first(); //Auth::user();
            // return response()->json($user);
            $user->status = "LOGIN";
            $user->save();

            if ($user->dosen != null) {
                session(['id' => $user->id, 'prodi_id' => $user->dosen->prodi_id, 'dosen_id' => $user->dosen->id, 'username' => $user->username, 'email' => $user->email]);
            } else {
                session([
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email
                ]);
            }

            return redirect('/role-akses');
            // if ($user->role_id == 1) {
            //     return redirect("/kaprodi/dashboard");
            // }
            // if ($user->role_id == 2) {
            //     // return redirect("/akademik/rps/prodi/$user->dosen->prodi_id");
            //     return redirect('/dosen/dashboard');
            // }
        }

        return back()->with("failed", "Username atau password salah!");
    }
}
