<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'user_id'];

    // Uma categoria pertence a um usuário
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Uma categoria tem muitas tarefas
    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}
