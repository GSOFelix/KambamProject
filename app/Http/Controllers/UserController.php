<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    
    public function index()
    {
        return User::all();
    }

   
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|'
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password'=>  Hash::make($data['password'])
        ]);

        return request()->json($user,201);
    }

    
    public function show($id)
    {
        $user = User::findOrFail($id);

        return response()->json($user, 200);

    }

    
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

       
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $id,
            'password' => 'sometimes|required|string|min:8',
        ]);

    
        if (isset($data['name'])) {
            $user->name = $data['name'];
        }

        if (isset($data['email'])) {
            $user->email = $data['email'];
        }

        if (isset($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return response()->json($user,200);

    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return response()->json(['message'=> "Excluido com sucesso"], 204);
    }
}
