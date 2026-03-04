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
        'role_id',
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

    /**
     * Relacionamento: Um utilizador tem muitas notas (tarefas)
     */
    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    /**
     * Relacionamento: Um utilizador tem muitas categorias
     */
    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    /**
     * Relacionamento: Um utilizador pertence a uma funcao (role)
     */
    public function role()
    {
        return $this->belongsTo(Role::class)->withDefault([
            'name' => 'user',
        ]);
    }
}
