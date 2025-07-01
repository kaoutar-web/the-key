<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class VerifyController extends Controller
{
    public function showVerificationForm()
    {
        return view('auth.register.registerVerify');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:4',
        ]);

        $userId = session('verify_user_id');
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('user.login')->with('error', 'Utilisateur non trouvé.');
        }

        if ($user->verification_code == $request->code) {
            $user->verification_code = null;
            $user->save();

            return redirect()->route('user.login')->with('success', 'Email vérifié. Vous pouvez vous connecter.');
        }

        return back()->withErrors(['code' => 'Code incorrect.']);
    }
}
