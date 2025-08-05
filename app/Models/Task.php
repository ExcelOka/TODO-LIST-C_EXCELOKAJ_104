<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'deadline',
        'status',
        'is_completed',
        'user_id',
        'delegated_to', // ditambahkan
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'is_completed' => 'boolean',
    ];

    // Relasi: Pembuat tugas
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi: Tugas didelegasikan ke user lain
    public function delegatedTo()
    {
        return $this->belongsTo(User::class, 'delegated_to');
    }
}
