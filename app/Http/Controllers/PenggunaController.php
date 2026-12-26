<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;

class PenggunaController extends Controller
{
    public function index()
    {
        // password tidak pernah ikut: hanya kolom di bawah yang diambil
        return response()->json(['data' => User::orderBy('name')->get(['id', 'name', 'email', 'role'])]);
    }

    public function show(User $user)
    {
        return response()->json(['data' => $user->only('id', 'name', 'email', 'role')]);
    }
}
