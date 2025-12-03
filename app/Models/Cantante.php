<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;

class Cantante extends Model
{
    use HasFactory;
    public $table = 'cantantes';
    protected $fillable = ['nombre_artistico','fecha_nacimiento','activo'];

    public function canciones()
    {
        return $this->hasmany(Cancion::class,'cantantes_id');
    }
    public $timestamps = true;
}
