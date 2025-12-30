<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    /**
     * Campos que podem ser preenchidos (Mass Assignment).
     * Devem bater com as colunas da sua tabela SQL.
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'category',
        'icon',
        'is_active',
    ];

    /**
     * Relacionamento: Um serviço pode ter muitos agendamentos.
     * Isso permite que você veja todos os pedidos de "Elétrica", por exemplo.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}