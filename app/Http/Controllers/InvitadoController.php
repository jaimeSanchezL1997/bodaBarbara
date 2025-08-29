<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invitado;
use Barryvdh\DomPDF\Facade\Pdf;

class InvitadoController extends Controller
{
    public function ajax(Request $request)
    {
        $invitados = Invitado::buscar($request); // devuelve colección (puede ser vacía, 1 o varios)

        if ($invitados == false) {
            return response()->json([
                'existe' => false,
                'message' => 'No se encontró el invitado. Verifica tu número.'
            ]);
        }

        return response()->json([
            'existe' => true,
            'invitados' => $invitados->map(function ($i) {
                return [
                    'id' => $i->id,
                    'nombre' => $i->nombre,
                    'telefono' => $i->telefono,
                    'confirmado' => $i->confirmacion, // 0 = no, 1 = sí, null = no ha respondido
                ];
            }),

        ]);
    }
    public function guardar(Request $request)
    {

        $invitado = Invitado::cambiarnombre($request);
        return response()->json(['message' => 'Invitado guardado', 'invitado' => $invitado]);
    }

    public function confirmar(Request $request)
    {
        $invitado = Invitado::confirmar($request);

        if ($invitado) {
            return response()->json([
                'message' => $request->confirmado ? 'Confirmación guardada' : 'Cancelación guardada'
            ]);
        } else {
            return response()->json(['message' => 'error'], 404);
        }
    }


    public function boleto($id)
    {

        $guest = Invitado::buscar_uno($id);

        if (!$guest) {
            return response()->json(['error' => 'Guest not found'], 404);
        }


        $pdf = Pdf::loadView('boleto', compact('guest'));
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);

        // Eliminar los márgenes
        $fileName = 'boletos_' . $guest->nombre . '.pdf';
        //return $pdf->stream($fileName);
        return $pdf->download($fileName);
    }

    public function boletos(Request $request)
    {
        // Soporta ids como string separado por comas o como array
        $ids = $request->input('ids');
        if (is_array($ids)) {
            $idsArray = $ids;
        } else {
            $idsArray = explode(',', (string)$ids);
        }

        // Solo invitados confirmados

        $invitados = Invitado::boletos($ids);


        if ($invitados->isEmpty()) {
            return response()->json(['error' => 'No hay invitados confirmados'], 404);
        }
        

        $html = '';
        foreach ($invitados as $guest) {
            $nombre = $guest->nombre;
            $folio = $guest->id;
            $html .= view('boleto', compact('nombre', 'folio'))->render();
           
        }

        $pdf = PDF::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);

        $fileName = 'boletos_confirmados.pdf';
        return $pdf->download($fileName);
    }
}
