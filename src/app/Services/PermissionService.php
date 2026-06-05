<?php

namespace App\Services;

use Spatie\Permission\Models\Permission;
use Illuminate\Support\Collection;

class PermissionService
{
    public function getAllPermissions(): Collection
    {
        return Permission::all();
    }

    public function getPermissionById(int $id): Permission
    {
        return Permission::findOrFail($id);
    }

    public function createPermission(array $data): Permission
    {
        return Permission::create(['name' => $data['name']]);
    }

    public function updatePermission(int $id, array $data): Permission
    {
        $permission = Permission::findOrFail($id);
        $permission->update(['name' => $data['name']]);
        return $permission;
    }

    public function deletePermission(int $id): bool
    {
        $permission = Permission::findOrFail($id);
        return $permission->delete();
    }
}
