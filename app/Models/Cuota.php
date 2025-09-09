<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cuota extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'user_id',
        'monto_pagar',
        'fecha_estimada_pago',
        'fecha_pago_real',
        'estado'
    ];

    protected $casts = [
        'fecha_estimada_pago' => 'date',
        'fecha_pago_real' => 'date',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}