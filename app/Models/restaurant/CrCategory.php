<?php

namespace App\Models\restaurant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrCategory extends Model
{
     use SoftDeletes;
      protected $connection = 'mysql_restaurant'; 
    protected $table = 'cr_categories';
    protected $primaryKey = 'id';

      
    protected $fillable = [
        'category_name',
        'tenant_id',
        'status',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
        'image'
    ];

    public static function getData($id = '',$tenantId = null)
    {   
        if ($id == '') 
        {
            $result = CrCategory::select('cr_categories.*', 'tenants.name as tenant_name')
                ->join('tenants', 'tenants.id', '=', 'cr_categories.tenant_id')
                ->where('cr_categories.tenant_id', $tenantId)
                ->whereNull('cr_categories.deleted_at')
                ->orderBy('cr_categories.id', 'desc')
                ->select('cr_categories.*', 'tenants.name as tenant_name')
                ->get();
        } 
        else 
        {
            $result = CrCategory::select('cr_categories.*', 'tenants.name as tenant_name')
                ->join('tenants', 'tenants.id', '=', 'cr_categories.tenant_id')
                ->where('cr_categories.id', $id)
                ->where('cr_categories.tenant_id', $tenantId)
                ->select('cr_categories.*', 'tenants.name as tenant_name')
                ->first();
        }        

        return $result; 
    }
    
    public static function saveData($data)
    {
        $savedata = new CrCategory();
        $savedata->category_name = $data['category_name'];
        // $savedata->start_time = $data['start_time'];
        // $savedata->end_time = $data['end_time'];
        $savedata->tenant_id = $data['tenant_id'];
        if (!empty($data['image'])) {
            $savedata->image = $data['image'];
        }

        $savedata['updated_by_id'] = $data['updated_by_id'];
        $savedata['updated_by_name'] = $data['updated_by_name'];
        $savedata['updated_by_role_id'] = $data['updated_by_role_id'];

        $savedata->status   = 'Active';
        $savedata->save();
        return $savedata->id;
    }


    public static function updateData($id, $data)
    {
        $savedata = CrCategory::find($id);

        if(isset($data['category_name'])){
            $savedata->category_name = $data['category_name'];
        }

        // if(isset($data['start_time'])){
        //     $savedata->start_time = $data['start_time'];
        // }

        // if(isset($data['end_time'])){
        //     $savedata->end_time = $data['end_time'];
        // }

        if(isset($data['status'])){
            $savedata->status = $data['status'];
        }

        if(isset($data['tenant_id'])){
            $savedata->tenant_id = $data['tenant_id'];
        }

        if (!empty($data['image'])) {
            $savedata->image = $data['image'];
        }

        if(isset($data['updated_by_id'])){
            $savedata->updated_by_id = $data['updated_by_id'];
        }

        if(isset($data['updated_by_name'])){
            $savedata->updated_by_name = $data['updated_by_name'];
        }

        if(isset($data['updated_by_role_id'])){
            $savedata->updated_by_role_id = $data['updated_by_role_id'];
        }

        $savedata->save();

        return $savedata;
    }

   

    public static function deleteData($id)
    {	
        $result = CrCategory::find($id);

        if ($result) {

            $imagePath = public_path('categories/' . $result->image);

            if (!empty($result->image) && file_exists($imagePath)) {
                unlink($imagePath);
            }

            $result->deleted_at = date('Y-m-d H:i:s');
            $result->save();
        }

        return $result; 
    }


    public static function CategoryDataUpdate($id,$data)
    {
        $savedata = CrCategory::find($id);
        $savedata->save($data);
        return $savedata;  
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function items()
    {
        return $this->hasMany(CrItem::class, 'category_id');
    }  
    
    public function sub_category()
    {
        return $this->belongsTo(CrSubCategory::class, 'category_id');
    } 
   
}
