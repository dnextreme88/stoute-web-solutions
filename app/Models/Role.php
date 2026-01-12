<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Role extends Pivot
{
    /**
     * Check if the member has permissions
     */
    public function hasPermission($roles)
    {
        return in_array($this->role, (array) $roles);
    }
}
