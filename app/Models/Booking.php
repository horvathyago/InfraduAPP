<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    /**
     * Define a tabela caso o Laravel não a encontre automaticamente (opcional).
     */
    protected $table = 'bookings';

    /**
     * Atributos que podem ser preenchidos em massa (Mass Assignment).
     * Devem ser exatamente os nomes das colunas que criamos no SQL.
     */
    protected $fillable = [
        'service_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'address_zip',
        'address_content',
        'scheduled_date',
        'period',
        'status',
        'description',
        'internal_notes',
    ];

    /**
     * Relacionamento: O agendamento pertence a um Serviço.
     * Permite usar: $booking->service->title
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Relacionamento: O agendamento pode estar ligado a um Usuário pelo e-mail.
     * Isso permite que, se um cliente se cadastrar, ele veja seu histórico.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_email', 'email');
    }
}