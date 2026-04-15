<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Exception;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
            $users = User::all();
            return response()->json([
                'status' => 'success',
                'message' => 'Users list get successfully',
                'data' => $users,
                'total'=>$users->count()
            ],200);

        } catch(\Exception $e){
            return response()->json([
                'status' => 'error',
                'message'=> $e->getMessage()
            ],500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $request->validate([
                "first_name" => 'required|string|min:3',
                "last_name"=>'required|string|min:3',
                "email"=>'required|email|unique:users,email',
                "password"=>'required'
            ]);

            $data = [
                "first_name" => $request->first_name,
                "last_name" => $request->last_name,
                "email" => $request->email,
                "name" => $request->first_name,
                "password" => $request->password,
            ];

            $user = User::create($data);
            return response()->json([
                "status"=>"success",
                "message"=>"create user successfully",
                "data"=>$user
            ],201);
        } catch( \Exception $e){
            return response()->json([
                "status"=> "error",
                "message"=> $e->getMessage()
            ],500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try{
            $user = User::find($id);
            if(!$user){
                return response()->json([
                    "status"=>"error",
                    "message"=>"User not found"
                ],404);
            }

           $validate = $request->validate([
                "first_name"=>"required|string|max:25",
                "last_name"=>"required|string|max:25",
                "email"=>"required|email|unique:users,email,".$id
            ]);

            $user->update($validate);

            return response()->json([
                "status" => "success",
                "message"=> "update user",
                "data" => $user
            ],200);

        } catch(\Exception $e){
            return response()->json([
                "status"=>"error",
                "message"=>$e->getMessage()
            ],500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $user = User::find($id);
            if(!$user){
                return response()->json([
                    "status"=>"error",
                    "message"=> "user not found"
                ],404);
            }

            $user->delete();

            return response()->json([
                "status" => "success",
                "message"=>"user deleted successfully",
                "data"=>null
            ],200);

        } catch(\Exception $e){
            return response()->json([
                "status"=>"error",
                "message"=> $e->getMessage()
            ],500);
        }
    }
}
