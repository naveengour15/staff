<?php

namespace App\Models\restaurant;

use Illuminate\Database\Eloquent\Model;

class CrBdmActionType extends Model
{
     protected $connection = 'mysql_restaurant'; 
    protected $table = 'cr_bdm_action_types';

    protected $fillable = [
        'tenant_id',
        'bdm_id',
        'type',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id' ,
    ];

    
    public function actions()
    {
        return $this->hasMany(CrBdmAction::class, 'bdm_action_type_id');
    }
}