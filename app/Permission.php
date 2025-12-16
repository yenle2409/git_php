<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends \Spatie\Permission\Models\Permission
{

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'guard_name',
        'parent_id',
        'level',
        'display_name'
    ];

    public function childs()
    {
        return $this->hasMany('App\Permission', 'parent_id', 'id');
    }
}
