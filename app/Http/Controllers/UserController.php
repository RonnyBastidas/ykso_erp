<?php

namespace App\Http\Controllers;

use App\Http\Requests\user\UserRequest;
use App\Http\Requests\user\UserUpdateRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function create()
    {
        try {
            $permisos = $this->userService->getAllPermisos();
            return view('user.create', [
                'permisos' => $permisos
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function store(UserRequest $request)
    {
        try {
            $usuario = $this->userService->store($request->validated());
            return redirect()
                ->route('user.edit', $usuario)
                ->with('success', 'Usuario creado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function edit(User $usuario)
    {
        try {
            $permisos = $this->userService->getAllPermisos();
            return view('user.edit', [
                'usuario' => $usuario,
                'permisos' => $permisos
            ]);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function update(UserUpdateRequest $request, User $usuario)
    {
        try {
            $usuario = $this->userService->update($request->validated(), $usuario);
            return redirect()
                ->route('user.edit', $usuario)
                ->with('success', 'Usuario actualizado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(User $usuario)
    {
        try {
            $this->userService->destroy($usuario);
            return redirect()
                ->route('empresa.index')
                ->with('success', 'Usuario borrado.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
