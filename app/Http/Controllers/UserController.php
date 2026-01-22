<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\SaveUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // =========================
    // PERFIL DEL USUARIO LOGUEADO
    // =========================
    public function updateProfile(UpdateUserRequest $request)
    {
        $user = auth()->user(); // 🔐 CLAVE

        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return response()->json([
            'message' => 'Perfil actualizado correctamente',
            'user' => $user
        ]);
    }

    // =========================
    // ADMIN
    // =========================
    public function index()
    {
        return response()->json(
            User::where('status', 1)->get()
        );
    }

    public function store(SaveUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        return response()->json(
            User::create($data),
            201
        );
    }

    public function show(User $user)
    {
        return response()->json($user);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        if ($request->has('role') && auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $validated = $request->validated();

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json($user->fresh());
    }


    public function destroy(User $user)
    {
        $user->update(['status' => 0]);

        return response()->json(['message' => 'Usuario eliminado']);
    }
}
