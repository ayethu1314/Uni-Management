<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class AuthApiController extends Controller
{

    public function register(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'password'=>'required'
        ]);

        $user = User::create([
            'name' =>$request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('myapptoken');

        return response()->json([
            'user'=>$user,
            'token'=>$token->plainTextToken
        ],201);


    }

    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required',
            'password'=>'required'
        ]);

        $user = User::where('email',$request->email)->first();

        if(Hash::check($request->password , $user->password)){

            $token = $user->createToken('myapptoken');

            return response()->json([
                'message'=>'Successful Login',
                'token'=>$token->plainTextToken
            ],201);

        } 
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
                'message'=>'Successful Logout'
            ],201);
    }

}
