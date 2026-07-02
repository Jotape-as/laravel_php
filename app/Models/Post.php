<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // Define explicitamente o nome da tabela no banco de dados
    protected $table = 'posts';

    // Campos que podem ser preenchidos em massa
    protected $fillable = [
        'user_id',
        'conteudo',
    ];

    /**
     * Um post pertence a um usuário.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Um post possui vários comentários.
     */
    public function comentarios()
    {
        return $this->hasMany(Comentario::class);
    }
}