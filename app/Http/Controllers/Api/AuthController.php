<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{

    // LOGIN API

    public function login(Request $request)
    {

        $request->validate([

            'email' => 'required|email',

            'password' => 'required'

        ]);

        // CHECK LOGIN

        if(!Auth::attempt($request->only('email','password')))
        {

            return response()->json([

                'status' => false,

                'message' => 'Invalid Email or Password'

            ],401);

        }

        // FIND USER

        $user = User::where('email',$request->email)->first();

        // ROLE CHECK

        if($user->role != 'school_admin')
        {

            return response()->json([

                'status' => false,

                'message' => 'Only School Admin Can Login'

            ],403);

        }

        // TOKEN CREATE

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([

            'status' => true,

            'message' => 'Login Successfully',

            'token' => $token,

            'user' => $user

        ]);

    }


    // LOGOUT API

    public function logout(Request $request)
    {

        $request->user()
                ->currentAccessToken()
                ->delete();

        return response()->json([

            'status' => true,

            'message' => 'Logout Successfully'

        ]);

    }

}