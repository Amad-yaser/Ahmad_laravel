<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\logoutUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
  
    public function index()
    {
        $users = User::all();

        return response()->json($users,200);
    }

    public function register(RegisterUserRequest $request)
    {
       $user=User::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'password'=>Hash::make($request->password),
        'role' => 'user'
       ]);
       if($user!=null)
       {
           return response()->json([ 
             'message'=>'User Registerd Successfuly',
             'User'=>$user
           ],201);
       }
       return response()->json([
        'message'=>'Error',
       ],401);
    }

    public function login(LoginUserRequest $request)
    {
      if (!Auth::attempt($request->only('email','password'))) {
         return response()->json([
            'message'=>'invalid email or password'
         ], 401);
      }
       
       $user=User::where('email',$request->email)->firstOrFail();
       $token=$user->createToken('auth_Token')->plainTextToken;
       
       return response()->json([ 
         'message'=>'Login Successfully',
         'User'=>$user,
         'Token'=>$token
        ],201);
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        if($user!=null){
            if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();

        return response()->json([
            'message' => 'User Updated Successfully',
            'User' => $user
        ]);
        }
        return response()->json([
            'message'=>'Error',
        ],401);
        
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if($user!=null)
        {
            $user->delete();
            return response()->json([
                'message' => 'User Deleted Successfully'
            ]); 
        }
          return response()->json([
            'message'=>'Error',
        ],401);
    }

    public function logout(logoutUserRequest $request)
    {
        $request->user()->currentAccessToken()->delete();
        if($request!=null)
        {
            return response()->json([ 
                 'message'=>'Logout Successfully']);
        }
          return response()->json([
            'message'=>'Error',
        ],401);
    }
    
}
