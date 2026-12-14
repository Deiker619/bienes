<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Devolucion extends Model
{
    use HasFactory;

    protected $table = 'devoluciones';

    protected $fillable = ['artificio_id', 'retiro_id', 'cantidad', 'fecha', 'causa'];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function artificio()
    {
        return $this->belongsTo(Artificio::class, 'artificio_id');
    }

    public function retiro()
    {
        return $this->belongsTo(retiro::class, 'retiro_id');
    }
}
