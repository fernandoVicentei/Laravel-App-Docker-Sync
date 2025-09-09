<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellido',
        'codigoIdentificador',
        'telefono',
    ];

    public function cuotas(): HasMany
    {
        return $this->hasMany(Cuota::class);
    }
}