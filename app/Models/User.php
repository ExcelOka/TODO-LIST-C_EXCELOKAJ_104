<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // ditambahkan
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi: Tugas yang dibuat oleh user ini
    public function tasks()
    {
        return $this->hasMany(Task::class, 'user_id');
    }

    // Relasi: Tugas yang didelegasikan kepada user ini
    public function delegatedTasks()
    {
        return $this->hasMany(Task::class, 'delegated_to');
    }
}
