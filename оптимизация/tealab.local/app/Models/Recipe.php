<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
        protected $fillable = ['title', 'description', 'image_path', 'category_id', 'user_id', 'cooking_time'];

        public function category() {
                return $this->belongsTo(Category::class);
        }

        public function user() {
                return $this->belongsTo(User::class);
        }

        public function ingredients() {
            return $this->belongsToMany(Ingredient::class);
        }
}
