<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserRessource;
use App\Mail\welcomMail;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Auth\Events\Registered;
class UserController extends Controller
{

public function register(Request $request){

     $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email',
        'password' => 'required|string|min:6|confirmed'
     ]);

     $user = User::create([
        'name'=> $request->name,
        'email'=> $request->email,
        'password'=> Hash::make($request->password)

     ]);


     Mail::to($user->email)->send(new welcomMail($user));

     return response()->json([
        'message' => 'user created successfully',
        'User'=> $user,
      ], 201
     );



}

public function login(Request $request){

  $request ->validate([
    'email' =>'required|string|email',
    'password' => 'required|string'
  ]);


  if(!Auth::attempt($request->only('email','password')))
    return response()->json([
      'message' => 'invalid login details'
    ], 401);

  $user = User::where('email',$request->email)->firstOrFail();
  $token = $user->createToken('auth_token')->plainTextToken;

  return response()->json([
    'message' => 'login successfully',
    'user' => $user,
    'token' => $token
  ], 200);



}

public function logout(Request $request){

  $request->user()->currentAccessToken()->delete();
  return response()->json([
    'message' => 'logout successfully'
  ],200);

}
  public function getUser(){

  $user_id = Auth::user()->id;

  $userdata = User::with('profile')->find($user_id);
  return new UserRessource($userdata);
  }

public function getUsers(){


  $userdata = User::with('profile')->get();
  return  UserRessource::collection($userdata);
  }





























public function getProfile($id){

    $profile = User::find($id)->profile;
    return response()->json($profile,200);


}

public function getTasks($id){
    $tasks = User::find($id)->tasks;
    return response()->json($tasks,200);
}


function index()
{
    $users = User::all();
    return response()->json($users,200);
}
 /*   function index()
    {
        $users = [
            [
                'id' => 1,
                'name' => 'John '
            ],
            [
                'id' => 2,
                'name' => ' Doe'
            ],
            [
                'id' => 3,
                'name' => 'mark'
            ]
            ];

           // foreach ($users as $user){
              //  echo $user['id'] . ',' . $user['name'] . "\n";
            //}
            return response()->json($users);
    }

    public function CheckUser($id){
    if($id<10){
        return response()->json(['id'=>$id,"your ID valid"]);
    }else
    {
        return response()->json(['id'=>$id,"your ID not valid"],403);
    }
}
*/




}
