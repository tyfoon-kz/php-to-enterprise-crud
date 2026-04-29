<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Product extends Model { protected $fillable = ['category_id','unit_id','supplier_id','sku','name','price','stock','is_active']; protected function casts(): array { return ['price' => 'decimal:2', 'stock' => 'integer', 'is_active' => 'boolean']; } public function category(): BelongsTo { return $this->belongsTo(Category::class); } public function unit(): BelongsTo { return $this->belongsTo(Unit::class); } public function supplier(): BelongsTo { return $this->belongsTo(Supplier::class); } }
