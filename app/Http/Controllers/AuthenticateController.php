<?php

namespace App\Http\Controllers;

use App\Models\Authenticate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthenticateController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        $user = User::where('email', $request->email)->first();
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Credenciales inválidas.'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Authenticate $authenticate)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Authenticate $authenticate)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Authenticate $authenticate)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Authenticate $authenticate)
    {
        //
    }
}
