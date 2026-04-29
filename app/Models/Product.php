<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model { protected $fillable = ['name','search_indexed_at']; protected function casts(): array { return ['search_indexed_at' => 'datetime']; } }
