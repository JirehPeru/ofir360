<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Modelo del rol; sus permisos se guardan como una lista JSON. */
class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = ['nombre', 'descripcion', 'permisos', 'activo'];

    protected $casts = [
        // La columna JSON permisos se convierte en un arreglo de PHP
        'permisos' => 'array',
        'activo' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
