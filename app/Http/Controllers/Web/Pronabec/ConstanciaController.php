<?php

namespace App\Http\Controllers\Web\Pronabec;

use App\Http\Controllers\Controller;
use App\Models\Sga\Constancia;
use App\Models\Pronabec\Semestre20252;
use App\Alumno;
use Carbon\Carbon;
use Faker\Provider\Uuid;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PDF;

class ConstanciaController extends Controller
{
   /**
    * Generar constancia PRONABEC 2025-2
    */
   public function constanciaPronabec20252(Alumno $alumno, Request $request)
   {
      $re_emitir = false;
      $uuid = (string) Uuid::uuid();


      $tipo = 'pronabec20252k';

      if (user()->administrador()) {
         $re_emitir = true;
         $uuid = $request->get('uuid', (string) Uuid::uuid());

         $tipo = 'pronabec20252k';
      }


      $constancia_generada = Constancia::where('tipo', 'LIKE', 'pronabec20252k%')
         ->where('receptor_id', $alumno->getId())
         ->where('receptor_type', get_class($alumno))
         ->orderBy('id', 'desc')
         ->first();

      if ($constancia_generada && !$re_emitir) {
         return redirect('/constancias/verificar/' . $constancia_generada->uuid);
      }

      // Buscar datos del alumno en la nueva tabla
      $resultado = Semestre20252::findByCodigo($alumno->codigo);

      if (!$resultado) {
         abort(404, 'No se encontraron datos del alumno para la constancia PRONABEC 2025-2');
      }

      $numero = Constancia::where('tipo', $tipo)->get()->count();
      $codigo_constancia = 'C' . config('settings.semestre') . '-' . $tipo . '-' . Carbon::now()->timestamp . '-' . $numero . '-' . rand(1, 10);

      // Crear directorio si no existe
      $directorio = storage_path('app/public/constancias/' . $tipo);
      if (!file_exists($directorio)) {
         mkdir($directorio, 0755, true);
      }

      // Generar PDF temporalmente para verificar que se crea correctamente
      $ruta_archivo = storage_path('app/public/constancias/' . $tipo . '/' . $codigo_constancia . '.pdf');

      try {
         $pdf = PDF::loadView('certificaciones.alumno.pronabec_20252', compact('resultado', 'alumno', 'codigo_constancia', 'numero', 'uuid'))
            ->setPaper('a4', 'portrait')
            ->save($ruta_archivo);

         // Verificar que el archivo se creó correctamente
         if (!file_exists($ruta_archivo) || filesize($ruta_archivo) == 0) {
            throw new \Exception('Error al generar el archivo PDF');
         }

         // Solo crear el registro en la BD si el archivo se guardó correctamente
         $constancia = Constancia::create([
            'uuid' => $uuid,
            'codigo' => $codigo_constancia,
            'numero' => $numero + 1,
            'tipo' => $tipo,
            'receptor_id' => $alumno->getId(),
            'receptor_type' => get_class($alumno),
            'emisor_id' => user()->getId(),
            'emisor_type' => get_class(user())
         ]);

         return redirect('/constancias/verificar/' . $constancia->uuid);
      } catch (\Exception $e) {
         // Si hay error, eliminar el archivo si se creó parcialmente
         if (file_exists($ruta_archivo)) {
            unlink($ruta_archivo);
         }

         abort(500, 'Error al generar la constancia: ' . $e->getMessage());
      }
   }

   /**
    * Verificar constancia por UUID
    */
   public function verificar($uuid)
   {
      $constancia = Constancia::where('uuid', $uuid)->firstOrFail();

      $archivo = storage_path('app/public/constancias/' . $constancia->tipo . '/' . $constancia->codigo . '.pdf');

      if (!file_exists($archivo)) {
         abort(404, 'Archivo de constancia no encontrado');
      }

      return response()->file($archivo);
   }
}
