<?php

namespace App\Models;

use Spatie\Permission\Models\Permission as SpatiePermissionModel;

class SpatiePermission extends SpatiePermissionModel
{
    protected $connection = 'mysql';
}
