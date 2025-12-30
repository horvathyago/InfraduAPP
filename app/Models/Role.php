<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    /**
     * Define os campos que podem ser preenchidos em massa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * Relacionamento: Um Papel (Role) possui muitos Usuários.
     * Ex: O papel 'admin' pode estar vinculado a vários usuários.
     * * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}