<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = []; // <-- Permite asignación masiva flexible

    protected $fillable = [
        'url',
        'imageable_id',
        'imageable_type',
        'created_at',
        'updated_at',
    ];
    /**
     * Obtener el modelo padre (User, Product, etc.) al que pertenece la imagen.
     */
    public function imageable()
    {
        return $this->morphTo();
    }
}