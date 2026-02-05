<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vacacion extends Model {

    protected $table = 'vacacion';

    protected $fillable = [
        'titulo',
        'descripcion',
        'precio',
        'pais',
        'idtipo',
    ];

    function tipo(): BelongsTo {
        return $this->belongsTo(Tipo::class, 'idtipo');
    }

    function fotos(): HasMany {
        return $this->hasMany(Foto::class, 'idvacacion');
    }

    function comentarios(): HasMany {
        return $this->hasMany(Comentario::class, 'idvacacion');
    }

    function reservas(): HasMany {
        return $this->hasMany(Reserva::class, 'idvacacion');
    }
}