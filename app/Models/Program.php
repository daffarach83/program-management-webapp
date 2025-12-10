<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category_id',
        'due_date',
        'status'
    ];

    protected $casts = [
        'due_date' => 'datetime', // <- penting agar bisa dipanggil ->format()
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
