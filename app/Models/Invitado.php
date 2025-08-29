<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
class Invitado extends Model
{
    protected $fillable = ['nombre'];

    public static function buscar($data)
    {
 
            $idfamilia = DB::table('invitados2')->where('telefono',$data->name)->get()->first();
            if($idfamilia){
               
            
            }else{
                return false;  
            }
            $otra= DB::table('invitados2')->where('id_familia',$idfamilia->id_familia)->get();
            return $otra;

    }

    public static function confirmar($data)
    {
        
        return DB::table('invitados2')->where('id', $data->id)->update(['confirmacion' => $data->confirmado]);
    }

    public static function cambiarnombre($data)
    {
       
        return DB::table('invitados2')->where('id', $data->id)->update(['nombre' => $data->nombre]);
        
    }

    public static function buscar_uno($nombre)
    {
        return DB::table('invitados2')->where('id', $nombre)->get()->first();
    }

    public static function boletos($ids)
    {
        // IDs separados por coma
        $ids = explode(',', $ids);
        // Solo invitados confirmados
        return DB::table('invitados2')->whereIn('id', $ids)
            ->where('confirmacion', 1)
            ->get();

    }
}
