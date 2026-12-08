<?php

namespace App\Models\restaurant;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CrItem extends Model
{
    use HasFactory;
    use SoftDeletes;
 protected $connection = 'mysql_restaurant'; 
    protected $table = 'cr_items';

    protected $fillable = [
        'tenant_id',
        'item_name',
        'image',
        'description',
        'price',
        'offer_price',
        'food_type',
        'category_id',
        'sub_category_id',
        'tax_id',
        'status',
        'chief_special',
        'today_special',
        'upcomeing',
        'home_section_id',
        'updated_by_id',
        'updated_by_name',
        'cooking_time',
        'updated_by_role_id',
    ];

    public function category()
    {
        return $this->belongsTo(CrCategory::class, 'category_id');
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class, 'tax_id');
    }

    public function variations(): HasMany
    {
        return $this->hasMany(CrItemVariation::class, 'item_id');
    }

    public function addons(): HasMany
    {
        return $this->hasMany(CrItemAddon::class, 'item_id');
    }

    public function cartItems()
    {
        return $this->hasMany(PosCartItemsDetail::class, 'item_id');
    }

    public function orderItems()
    {
        return $this->hasMany(PosOrderItemDetail::class, 'item_id');
    }

    public function subCategory()
    {
        return $this->belongsTo(CrSubCategory::class, 'sub_category_id');
    }

     public function homeSection()
    {
        return $this->belongsTo(CrHomeSection::class, 'home_section_id');
    }
    
    public function happyHourOffers(): HasMany
    {
        return $this->hasMany(CrHappyHourOffer::class, 'item_id');
    }
    

    public function suggestItems()
    {
        return $this->hasMany(CrSuggestItem::class, 'item_id');
    }
    public static function getCrItemData($id = '', $tenantId = null)
    {   
        if ($id == '') 
        {
            $result = CrItem::select('cr_items.*', 'tenants.name as tenant_name')
                ->join('tenants', 'tenants.id', '=', 'cr_items.tenant_id')
                ->leftjoin('cr_categories', 'cr_categories.id', '=', 'cr_items.category_id')
                ->leftjoin('cr_sub_categories', 'cr_sub_categories.id', '=', 'cr_items.sub_category_id')
                ->where('cr_items.tenant_id', $tenantId)
                ->whereNull('cr_items.deleted_at')
                ->orderBy('cr_items.id', 'desc')
                ->select('cr_items.*', 'tenants.name as tenant_name','cr_categories.category_name','cr_sub_categories.sub_category_name')
                ->get();
        } 
        else 
        {
            $result = CrItem::select('cr_items.*', 'tenants.name as tenant_name')
                ->join('tenants', 'tenants.id', '=', 'cr_items.tenant_id')
                ->leftjoin('cr_categories', 'cr_categories.id', '=', 'cr_items.category_id')
                ->leftjoin('cr_sub_categories', 'cr_sub_categories.id', '=', 'cr_items.sub_category_id')
                ->where('cr_items.id', $id)
                ->where('cr_items.tenant_id', $tenantId)
                ->select('cr_items.*', 'tenants.name as tenant_name','cr_categories.category_name','cr_sub_categories.sub_category_name')
                ->first();
        }        

        return $result; 
    }

    public static function getItemEmoji(?string $categoryName = null, ?string $itemName = null): string
{
    // Default fallback emoji
    $defaultEmoji = '🍽️';
    
    // ✅ Emoji Map: Category/Item keyword → Emoji
    $emojiMap = [
        // 🍕 Fast Food
        'pizza' => '🍕',
        'burger' => '🍔',
        'sandwich' => '🥪',
        'wrap' => '🌯',
        'taco' => '🌮',
        
        // 🍝 Italian
        'pasta' => '🍝',
        'noodles' => '🍜',
        'lasagna' => '🧀',
        
        // 🍛 Indian
        'biriyani' => '🍛',
        'biryani' => '🍛',
        'curry' => '🍛',
        'dal' => '🥣',
        'roti' => '🫓',
        'naan' => '🫓',
        'paratha' => '🥞',
        
        // ☕ Beverages
        'chai' => '☕',
        'tea' => '☕',
        'coffee' => '☕',
        'juice' => '🧃',
        'shake' => '🥤',
        'smoothie' => '🥤',
        'lassi' => '🥛',
        'cold drink' => '🥤',
        'soda' => '🥤',
        
        // 🍰 Desserts
        'dessert' => '🍰',
        'cake' => '🎂',
        'ice cream' => '🍦',
        'ice-cream' => '🍦',
        'pastry' => '🧁',
        'brownie' => '🍫',
        'cookie' => '🍪',
        
        // 🥗 Starters & Salads
        'starter' => '🥗',
        'salad' => '🥗',
        'soup' => '🍲',
        'appetizer' => '🥟',
        
        // 🍚 Rice & Bread
        'rice' => '🍚',
        'bread' => '🥖',
        'roll' => '🥐',
        
        // 🍗 Non-Veg
        'chicken' => '🍗',
        'mutton' => '🍖',
        'lamb' => '🍖',
        'fish' => '🐟',
        'prawn' => '🦐',
        'shrimp' => '🦐',
        'egg' => '🥚',
        
        // 🥦 Veg
        'veg' => '🥦',
        'vegetable' => '🥦',
        'paneer' => '🧀',
        'mushroom' => '🍄',
        
        // 🍤 Seafood & Others
        'seafood' => '🦞',
        'kebab' => '🍢',
        'tikka' => '🍢',
        'tandoori' => '🔥',
    ];

    // ✅ Check in category name first
    if (!empty($categoryName)) {
        $catLower = strtolower(trim($categoryName));
        foreach ($emojiMap as $keyword => $emoji) {
            if (str_contains($catLower, $keyword)) {
                return $emoji;
            }
        }
    }

    // ✅ Check in item name as fallback
    if (!empty($itemName)) {
        $itemLower = strtolower(trim($itemName));
        foreach ($emojiMap as $keyword => $emoji) {
            if (str_contains($itemLower, $keyword)) {
                return $emoji;
            }
        }
    }

    // ✅ Return default if no match found
    return $defaultEmoji;
}

    
    
}
