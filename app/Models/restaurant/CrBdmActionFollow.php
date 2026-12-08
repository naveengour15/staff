<?php

namespace App\Models\restaurant;

use Illuminate\Database\Eloquent\Model;

class CrBdmActionFollow extends Model
{
       protected $connection = 'mysql_restaurant'; 
    protected $table = 'cr_bdm_action_follows';

    protected $fillable = [
        'bdm_action_id',
        'status',
        'date',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id' ,
    ];

   
    public function action()
    {
        return $this->belongsTo(CrBdmAction::class, 'bdm_action_id');
    }
}
