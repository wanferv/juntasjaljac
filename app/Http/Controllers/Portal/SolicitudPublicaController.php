<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Services\SolicitudPublicaService;
use App\Models\SolicitudComunitaria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SolicitudPublicaController extends Controller
{
    protected $solicitudService;

    public function __construct(SolicitudPublicaService $solicitudService)
    {
        $this->solicitudService = $solicitudService;
    }

    /**
     * Mostrar formulario de login con QR
     */
    public function login()
    {
        return view('portal.solicitudes.login');
    }

    /**
     * Procesar autenticación mediante cédula y QR
     */
    public function autenticar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'numero_identificacion' => 'required|string',
            'url_qr' => 'required|url'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $resultado = $this->solicitudService->autenticarCiudadano(
                $request->numero_identificacion,
                $request->url_qr
            );

            if (!$resultado['success']) {
                return redirect()->back()
                    ->with('error', $resultado['message'])
                    ->withInput();
            }

            // Guardar datos completos en sesión
            $data = $resultado['data'];
            session([
                'portal_authenticated' => true,
                'portal_miembro_id' => $data['miembro_id'],
                'portal_ciudadano_id' => $data['ciudadano_id'],
                'portal_nombre_completo' => $data['nombre_completo'],
                'portal_junta_principal' => $data['junta_principal']['nombre']
            ]);

            // Redirigir al dashboard
            return redirect()->route('portal.solicitudes.dashboard')
                ->with('success', '¡Bienvenido, ' . $data['nombre_completo'] . '!');

        } catch (\Exception $e) {
            \Log::error('Error en autenticación portal: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error en la autenticación. Por favor, intenta nuevamente.')
                ->withInput();
        }
    }

    /**
     * Dashboard del ciudadano
     */
    public function dashboard()
    {
        if (!session('portal_authenticated')) {
            return redirect()->route('portal.solicitudes.login');
        }

        $ciudadanoId = session('portal_ciudadano_id');
        $miembroId = session('portal_miembro_id');
        
        $estadisticas = $this->solicitudService->obtenerEstadisticasCiudadano($ciudadanoId);
        
        // Obtener IDs de las juntas donde el ciudadano es miembro activo
        $juntasIds = \App\Models\Miembro::where('id_ciudadano', $ciudadanoId)
            ->where('id_estado_miembro', 1)
            ->pluck('id_junta')
            ->toArray();
        
        // Obtener solicitudes recientes de todas las juntas donde es miembro (últimas 10)
        $solicitudesRecientes = SolicitudComunitaria::with(['junta', 'categoria', 'estado', 'ciudadano'])
            ->whereIn('junta_id', $juntasIds)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('portal.solicitudes.dashboard', [
            'estadisticas' => $estadisticas,
            'solicitudesRecientes' => $solicitudesRecientes
        ]);
    }

    /**
     * Listado de juntas del ciudadano
     */
    public function misJuntas()
    {
        if (!session('portal_authenticated')) {
            return redirect()->route('portal.solicitudes.login');
        }

        $miembroId = session('portal_miembro_id');
        $juntas = $this->solicitudService->obtenerJuntasCiudadano($miembroId);

        return view('portal.solicitudes.mis-juntas', compact('juntas'));
    }

    /**
     * Formulario de nueva solicitud
     */
    public function crearSolicitud()
    {
        if (!session('portal_authenticated')) {
            return redirect()->route('portal.solicitudes.login');
        }

        return view('portal.solicitudes.crear');
    }

    /**
     * Listado de solicitudes del ciudadano
     */
    public function misSolicitudes()
    {
        if (!session('portal_authenticated')) {
            return redirect()->route('portal.solicitudes.login');
        }

        return view('portal.solicitudes.mis-solicitudes');
    }

    /**
     * Cerrar sesión
     */
    public function logout()
    {
        session()->flush(); // Limpiar toda la sesión del portal
        return redirect()->route('portal.solicitudes.login')
            ->with('success', 'Sesión cerrada correctamente');
    }
}
