<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PolicyTermsCondition extends Model
{
    protected $table = 'policy_terms_conditions';
    
    protected $fillable = [
        'tenant_id',
        'title',
        'slug',
        'type',
        'description',
        'status',
    ];
    
    // 🔹 Cast dates
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    // 🔹 Auto-generate slug if title exists and slug is null
    public static function boot()
    {
        parent::boot();
        
        static::saving(function ($model) {
            // Generate slug only if title exists and slug is empty/null
            if (!empty($model->title) && empty($model->slug)) {
                $model->slug = self::generateUniqueSlug($model->title);
            }
            
            // Set default status if null
            if (empty($model->status)) {
                $model->status = 'active';
            }
        });
    }
    
    // 🔹 Helper: Generate unique slug
    private static function generateUniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $count = 1;
        
        while (static::where('slug', $slug)
            ->when(request()->route('id'), fn($q, $id) => $q->where('id', '!=', $id))
            ->exists()
        ) {
            $slug = "{$baseSlug}-{$count}";
            $count++;
        }
        
        return $slug;
    }
    
   
    
    
}