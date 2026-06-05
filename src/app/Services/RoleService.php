<?php

namespace App\Services;

use Spatie\Permission\Models\Role;
use Illuminate\Support\Collection;

class RoleService
{
    public function getAllRoles(): Collection
    {
        return Role::all();
    }

    public function getRoleById(int $id): Role
    {
        return Role::findOrFail($id);
    }

    public function createRole(array $data): Role
    {
        $role = Role::create(['name' => $data['name']]);
        if (isset($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }
        return $role;
    }

    public function updateRole(int $id, array $data): Role
    {
        $role = Role::findOrFail($id);
        $role->update(['name' => $data['name']]);
        if (isset($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }
        return $role;
    }

    public function deleteRole(int $id): bool
    {
        $role = Role::findOrFail($id);
        return $role->delete();
    }
}
