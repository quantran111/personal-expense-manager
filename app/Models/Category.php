<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'color'];
    protected $casts = [
    'created_at' => 'datetime',
    'updated_at' => 'datetime'
];

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
}
