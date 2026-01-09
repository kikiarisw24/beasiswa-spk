<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class RedirectAfterLoginController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        if ($user->role->name === 'admin') {
            return redirect('/admin');
        }

        if ($user->role->name === 'mahasiswa') {
            return redirect('/mahasiswa');
        }

        if ($user->role->name === 'pimpinan') {
            return redirect('/pimpinan');
        }

        if ($user->role->name === 'staf') {
            return redirect('/staf');
        }

        abort(403, 'Role tidak dikenali');
    }
}
