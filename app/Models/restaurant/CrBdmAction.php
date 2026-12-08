<?php

namespace App\Models\restaurant;


use Illuminate\Database\Eloquent\Model;

class CrBdmAction extends Model
{
      protected $connection = 'mysql_restaurant'; 

    protected $table = 'cr_bdm_actions';

    protected $fillable = [
        'bdm_action_type_id',
         'title',
        'action',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id' ,
    ];

  
    public function type()
    {
        return $this->belongsTo(CrBdmActionType::class, 'bdm_action_type_id');
    }

    
    public function follows()
    {
        return $this->hasMany(CrBdmActionFollow::class, 'bdm_action_id');
    }
}
