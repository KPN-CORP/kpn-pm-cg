<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRoleModel;

class SpatieRole extends SpatieRoleModel
{
    protected $connection = 'mysql';
}
