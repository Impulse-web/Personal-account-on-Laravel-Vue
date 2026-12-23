<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

class AuthController extends Controller{
    
    public function Login(Request $request) {
        
        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];    

        if (Auth::attempt($credentials)) {
            $user = User::where('email', $credentials['email'])->first();
            $token = $user->createToken("authToken")->plainTextToken;

            return response()->json([
                'user' => $user,
                'success' => true,
                'token' => $token,
            ]);             
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Неверный E-mail или пароль!',
            ], 422);     
        }     
    }

    public function updateProfile(Request $request){

        $token = $request->bearerToken();
        $accessToken = PersonalAccessToken::findToken($token);

        if ($accessToken) {

            User::where('id', $accessToken->tokenable_id)->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'date' => $request->date,
                'about' => $request->about
            ]);

            if($request->hasFile('photo')){
                $photo = $request->file('photo');
                $path = $photo->store('uploads', 'public');

                User::where('id', $accessToken->tokenable_id)->update([
                    'photo' => $path
                ]);
            }          

            return response()->json([
                'success' => true,
                'classes' => 'complete',
                'message' => 'Профиль успешно сохранен!',
            ]);  

        } else {
            return response()->json([
                'success' => false,
                'classes' => 'error',
                'message' => 'Неверный токен!',
            ], 422);             
        }
    }

    public function logout(Request $request){
        $request->user()->tokens()->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Вы вышли из личного кабинета!']);
    }

}
