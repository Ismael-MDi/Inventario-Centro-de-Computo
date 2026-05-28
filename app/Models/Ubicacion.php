<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    // 1. Le decimos el nombre exacto de la tabla para que no invente "ubicacions"
    protected $table = 'ubicaciones'; 
    
    // 2. Las configuraciones que ya teníamos
    protected $primaryKey = 'id_ubicacion'; 
    protected $fillable = ['nombre_area', 'capacidad']; 

    public function equipos()
    {
        return $this->hasMany(Equipo::class, 'ubicacion_id', 'id_ubicacion'); 
    }
}