<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function firebaseLogin(Request $request)
    {
            $request->validate([

            'name' => 'required',
            'email' => 'required|email',
            'google_id' => 'nullable',

        ]);

        $user=User::updateOrCreate(
            [
                'email'=>$request->email 
            ],
            [
                'name'=>$request->name,
                'google_id'=>$request->google_id,
                'password'=>Hash::make('12345678')
            ]
        );
        Auth::login($user);
        return response()->json([
            'success'=>true
        ]);
    }
}
