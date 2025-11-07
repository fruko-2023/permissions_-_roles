<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';
    protected $fillable = ['name'];

    static public function getMoja($id)
    {
        return Role::find($id);
    }

    static public function getRecord()
    {
        return Role::get();
    }
}
