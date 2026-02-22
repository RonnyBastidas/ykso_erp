<?php

namespace App\Services;

use App\Models\Permiso;
use App\Models\RelacionPermisoUsuario;
use App\Models\User;

class UserService
{
    private $response;

    public function getAll()
    {
        $this->_getAll();
        return $this->response;
    }

    public function store(array $data)
    {
        $this->_exists($data['name']);
        $user = $this->_store($data['name'], $data['password']);
        $this->_createRelacionPermisos($user->id, $data['permisos']);
        return $user;
    }

    public function update(array $data, User $user)
    {
        $this->_updateExists($data['name'], $user->id);
        if ($data['password'] != null) {
            $user = $this->_changePassword($data['password'], $user);
        }
        $user = $this->_update($data, $user);
        $this->_deleteRelacionPerisos($user->id);
        $this->_createRelacionPermisos($user->id, $data['permisos']);
        return $user;
    }

    public function setPermisosSession($id)
    {
        $permisos = $this->_getPermisos($id);
        $this->_setPermisosSession($permisos);
    }

    public function getAllPermisos()
    {
        $this->_getAllPermisos();
        return $this->response;
    }

    public function destroy(User $user)
    {
        $this->_destroy($user);
    }

    //
    private function _getAll()
    {
        $this->response = User::where('id', '!=', 1)->get();
    }

    private function _exists($name)
    {
        if (User::where('name', $name)->exists()) {
            throw new \Exception("Ya existe un usuario con este nombre.");
        }
    }

    private function _updateExists($name, $id)
    {
        if (User::where('name', $name)->where('id', '!=', $id)->exists()) {
            throw new \Exception("Ya existe un usuario con este nombre.");
        }
    }

    private function _changePassword($password, $user)
    {
        $user->password = $password;
        $user->save();
        return $user;
    }

    private function _store($name, $password)
    {
        $user = User::create([
            'name' => $name,
            'password' => $password,
        ]);

        if (!$user) {
            throw new \Exception("Error al crear el usuario.");
        }

        return $user;
    }

    private function _update($data, $user)
    {
        $update = $user->update([
            'name' => $data['name'],
        ]);

        if (!$update) {
            throw new \Exception("Error al actualizar el usuario.");
        }
        return  $user->refresh();
    }

    private function _createRelacionPermisos($id, $permisos)
    {
        foreach ($permisos as $permiso_id) {
            $permiso = RelacionPermisoUsuario::create([
                'user_id' => $id,
                'permiso_id' => $permiso_id,
            ]);

            if (!$permiso) {
                throw new \Exception("Error al crear la relación permiso.");
            }
        }
    }

    private function _deleteRelacionPerisos($id)
    {
        RelacionPermisoUsuario::where('user_id', $id)->delete();
    }

    private function _getPermisos($id)
    {
        return RelacionPermisoUsuario::where('user_id', $id)->pluck('permiso_id')->toArray();
    }

    private function _setPermisosSession($permisos)
    {
        session(['permisos' => $permisos]);
    }

    private function _getAllPermisos()
    {
        $this->response = Permiso::all();
        if ($this->response->isEmpty()) {
            throw new \Exception("Error al cargar los permisos.");
        }
    }

    private function _destroy($user)
    {
        if (!$user->delete()) {
            throw new \Exception("Error al borrar el usuario.");
        }
    }
}
