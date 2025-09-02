<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    public function blogs()
    {
      return $this->belongsToMany(Blogs::class);
    }
    public function categories()
    {
      return $this->BelongsToMany(Category::class);
    }
}
