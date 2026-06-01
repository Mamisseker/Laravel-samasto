<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
   public function signIn(Request $request)
   {
        $data = $request->validate([
            'email'=>'required',
            'password'=>'required'
        ]);
        $user = User::where('email',$data['email'])->first();

        if (!$user) {
            return response()->json([
                'success'=> false,
                'message'=>'Неверные данные'
                
            ],401);
        }
        if (!Hash::check($data['password'],$user->password)) {
            return response()->json([
                'success'=> false,
                'message'=>'Неверный пароль'
                
            ],401);
        }
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success'=> true,
            'token'=> $token,
            'user'=> $user,
        ]);
   }


   public function signUp   (Request $request)
   {
        $data = $request->validate([
            'name'=>'required',
            'email'=>'required|unique:users,email',
            'password'=>'required'
        ]);

        $user = User::create([
            'name'=> $data['name'],
            'email'=> $data['email'],
            'password'=> bcrypt( $data['password']),
        ]);

        return response()->json([
            'success'=> true,
            'user'=> $user,
        ],201);


        // echo '<pre>' . htmlentities(print_r($data,true)) . '</pre>';exit();
   }
   public function signOut(Request $request)
   {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success'=> true,
            'message'=>'Вы успешно вышли из системы',
        ],200);
   }
    

}
