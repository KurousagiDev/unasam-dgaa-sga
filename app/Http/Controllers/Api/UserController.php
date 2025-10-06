<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Alumno;
use App\Trabajador;
use App\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Valid API token for authentication
     */
    private $validApiToken = 'sga_api_token_2025';

    /**
     * Validate API token
     *
     * @param Request $request
     * @return bool
     */
    private function validateApiToken(Request $request)
    {
        $this->validApiToken = env('API_TOKEN_USERS', $this->validApiToken);
        $token = $request->get('apitoken');
        return $token === $this->validApiToken;
    }

    /**
     * Get all alumnos (students)
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function alumnos(Request $request)
    {
        if (!$this->validateApiToken($request)) {
            return response()->json(['error' => 'Invalid or missing API token'], 401);
        }

        $query = Alumno::select('alumnos.alumno as username', 'alumnos.NombreCompleto as nombre_completo', 'alumnos.Activo', 'alumnos.correo_institucional', 'Facultad.Descripcion as facultad')
            ->join('Escuela', 'Escuela.Escuela', '=', 'alumnos.Escuela')
            ->join('Facultad', 'Facultad.Facultad', '=', 'Escuela.Facultad');
        
        // Filtrar por campo Activo si se especifica
        $activo = $request->get('activo');
        if ($activo !== null && $activo !== '') {
            $query->where('alumnos.Activo', (int)$activo);
        }

        // Filtrar por búsqueda (nombre, usuario o correo)
        $busqueda = $request->get('busqueda');
        if ($busqueda && trim($busqueda) !== '') {
            $busqueda = trim($busqueda);
            $query->where(function($q) use ($busqueda) {
                $q->where('alumnos.NombreCompleto', 'LIKE', "%{$busqueda}%")
                  ->orWhere('alumnos.alumno', 'LIKE', "%{$busqueda}%")
                  ->orWhere('alumnos.correo_institucional', 'LIKE', "%{$busqueda}%");
            });
        }

        $alumnos = $query->get()
            ->map(function ($alumno) {
                return [
                    'username' => trim($alumno->username),
                    'nombre_completo' => trim($alumno->nombre_completo),
                    'correo_institucional' => trim($alumno->correo_institucional),
                    'facultad' => trim($alumno->facultad),
                    'tipo' => 'Alumno',
                    'activo' => (bool)$alumno->Activo
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $alumnos,
            'total' => $alumnos->count(),
            'filtros' => [
                'activo' => $activo !== null ? (int)$activo : 'todos',
                'busqueda' => $busqueda ?: null
            ]
        ]);
    }

    /**
     * Get all trabajadores (teachers/workers)
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function docentes(Request $request)
    {
        if (!$this->validateApiToken($request)) {
            return response()->json(['error' => 'Invalid or missing API token'], 401);
        }

        $query = Trabajador::select('Trabajador.Trabajador as username', 'Trabajador.Dni as dni', 'Trabajador.NombreCompleto as nombre_completo', 'Trabajador.correo_institucional', 'Facultad.Descripcion as facultad')
            ->join('DepartamentoAcademico', 'DepartamentoAcademico.DepartamentoAcademico', '=', 'Trabajador.DepartamentoAcademico')
            ->join('Facultad', 'Facultad.Facultad', '=', 'DepartamentoAcademico.Facultad')
            ->where('Trabajador.Activo', 1);

        // Filtrar por búsqueda (nombre, usuario, DNI o correo)
        $busqueda = $request->get('busqueda');
        if ($busqueda && trim($busqueda) !== '') {
            $busqueda = trim($busqueda);
            $query->where(function($q) use ($busqueda) {
                $q->where('Trabajador.NombreCompleto', 'LIKE', "%{$busqueda}%")
                  ->orWhere('Trabajador.Trabajador', 'LIKE', "%{$busqueda}%")
                  ->orWhere('Trabajador.Dni', 'LIKE', "%{$busqueda}%")
                  ->orWhere('Trabajador.correo_institucional', 'LIKE', "%{$busqueda}%");
            });
        }

        $trabajadores = $query->get()
            ->map(function ($trabajador) {
                return [
                    'username' => trim($trabajador->dni),
                    'codigo' => trim($trabajador->username),
                    'nombre_completo' => trim($trabajador->nombre_completo),
                    'correo_institucional' => trim($trabajador->correo_institucional),
                    'facultad' => trim($trabajador->facultad),
                    'tipo' => 'Trabajador'
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $trabajadores,
            'total' => $trabajadores->count(),
            'filtros' => [
                'busqueda' => $busqueda ?: null
            ]
        ]);
    }

    /**
     * Get all administrativos (administrative users)
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function administrativos(Request $request)
    {
        if (!$this->validateApiToken($request)) {
            return response()->json(['error' => 'Invalid or missing API token'], 401);
        }

        $query = User::select('id as username', 'username as nombre_completo');

        // Filtrar por búsqueda (nombre de usuario o ID)
        $busqueda = $request->get('busqueda');
        if ($busqueda && trim($busqueda) !== '') {
            $busqueda = trim($busqueda);
            $query->where(function($q) use ($busqueda) {
                $q->where('username', 'LIKE', "%{$busqueda}%")
                  ->orWhere('id', 'LIKE', "%{$busqueda}%");
            });
        }

        $usuarios = $query->get()
            ->map(function ($usuario) {
                return [
                    'username' => trim($usuario->username),
                    'nombre_completo' => trim($usuario->nombre_completo),
                    'tipo' => 'User'
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $usuarios,
            'total' => $usuarios->count(),
            'filtros' => [
                'busqueda' => $busqueda ?: null
            ]
        ]);
    }
}
