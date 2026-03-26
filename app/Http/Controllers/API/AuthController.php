<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request){

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8'
        ]);

        try{

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password)
            ]);

            $token = $user->createToken('api-token')->accessToken;

            return response()->json([
                'success' => true,
                'message' => 'Registration Successfully',
                'access_token' => $token,
                'user' => $user
            ],201);

        }catch(\Exception $e){
            Log::error('Registration Error', [
                'data' => $request->all(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'errors' => 'Server Error'
            ],500);

        }
        
    }

    public function login(Request $request){

            $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ]);
        try{

            $credentials = $request->only(['email', 'password']);

            if(!Auth::attempt($credentials)){
                
                Log::error('Login Error');
                return response()->json([
                    'success' =>false,
                    'message' => 'Invalid credentials'
                ],401);
            }

            $user = Auth::user();

            $token = $user->createToken('api-token')->accessToken;

            return response()->json([
                'success' => True,
                'message' => 'Successfully Login',
                'access_token' => $token,
                'user' => $user,
            ],200);

        }catch(\Exception $e){
            Log::error('Login Error', [
                'data' => $request->all(),
                'error' => $e->getMessage()
            ]);
            return response()->json([
                'success' => false,
                'errors' => 'server error',
            ],500);
        }
        
    }

    public function logout(Request $request){

        try{
            $request->user()->token()->revoke();
            return response()->json([
                'success' => true,
                'message' => 'Logout Successfully'
            ]);
            
        }catch(\Exception $e){

            Log::error('Logout Error', [
                'user_id' => auth()->id(),
                'data' => $request->all(),
                'error' => $e->getMessage()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Successfully Logout'
            ],204);
        }
    }
}
