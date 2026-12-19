<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo,BelongsToMany};
class Product extends Model
{
    use HasFactory;
    protected $fillable=['category_id','seller_id','name','description','price','stock','image'];
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function seller(): BelongsTo { return $this->belongsTo(Seller::class); }
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class)->withPivot('quantity','unit_price')->withTimestamps();
    }
}
