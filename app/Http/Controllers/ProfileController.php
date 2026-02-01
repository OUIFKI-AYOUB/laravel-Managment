<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreProfileRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{


public function show($id){
    $profile = Profile::where('user_id',$id)->first();
    return response()->json($profile , 200);

}

   public function store(StoreProfileRequest $request){

     $user_id= Auth::user()->id;//
     $valData = $request->validated();
     $valData['user_id'] = $user_id;//

if($request->hasFile('image')){
            $path = $request->file('image')->store('myphotos','public');
            $valData['image'] = $path;
          }
     $profile = Profile::create($valData);

     return response()->json([
         'profile'=>$profile,
         'message'=>'profile created successfully'
     ],201);

   }


   public function update (UpdateProfileRequest $request, $id){
     $valdata = $request->validated();
     $profile = Profile::find($id);
     $profile->update($valdata);
     return response()->json([
         'profile'=>$profile,
         'message'=>'profile updated successfully'
     ],200);
   }
}
