<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data=$request->validate(['name'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email','password'=>'required|string|min:8|confirmed|max:72']);
        $data['password']=Hash::make($data['password']);
        $user=User::create($data);
        return response()->json(['user'=>$user->fresh(),'token'=>$user->createToken('api')->plainTextToken],201);
    }
    public function login(Request $request)
    {
        $data=$request->validate(['email'=>'required|email','password'=>'required|string']);
        $user=User::where('email',$data['email'])->first();
        if (!$user || !Hash::check($data['password'],$user->password)) return response()->json(['message'=>'Identifiants incorrects.'],401);
        return response()->json(['user'=>$user,'token'=>$user->createToken('api')->plainTextToken]);
    }
    public function logout(Request $request)
    {
        $token=$request->user()->currentAccessToken();
        if ($token instanceof \Laravel\Sanctum\PersonalAccessToken) $token->delete();
        else return response()->json(['message'=>'Utilisez un token Bearer.'],400);
        return response()->json(['message'=>'Déconnexion réussie.']);
    }
}
