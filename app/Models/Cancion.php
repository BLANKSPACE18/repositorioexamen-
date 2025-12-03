<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;

class Cancion extends Model
{
    use HasFactory;
    public $table = 'canciones';
    protected $fillable = ['cantantes_id','duracion','activo'];
    public function cantantes()
    {
        return $this->belongsto(Cantante::class,'cantantes_id');
    }
    public $timestamps = true;
}
