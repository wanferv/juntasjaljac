<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Junta;
use App\Models\Miembro;
use App\Models\EstadoMiembro;
use App\Models\TipoIdentificacion;
use App\Models\TipoMiembroJunta;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\URL;

class MiembroWebController extends Controller
{
    public function index()
    {
        // Load catalogs for the view
        $juntas = Junta::select('id', 'name', 'id_tipo_junta')->get();
        $estados = EstadoMiembro::all();
        $tiposIdentificacion = TipoIdentificacion::orderBy('nombre')->get();
        $tiposMiembro = TipoMiembroJunta::orderBy('name')->get();
        
        // Calcular indicadores
        $activeJuntaId = session('active_junta_id');
        $query = Miembro::query();
        
        if ($activeJuntaId) {
            $activeJunta = $juntas->firstWhere('id', $activeJuntaId);
            if ($activeJunta) {
                $permission = 'menu_juntas_' . $activeJunta->id_tipo_junta . '.view_all';
                if (!Auth::user()->can($permission)) {
                    $query->where('id_junta', $activeJuntaId);
                }
            }
        }

        $stats = [
            'total' => (clone $query)->count(),
            'activos' => (clone $query)->where('id_estado_miembro', 1)->count(), // Asumiendo 1 = Activo
            'inactivos' => (clone $query)->where('id_estado_miembro', 2)->count(), // Asumiendo 2 = Inactivo
            'nuevos' => (clone $query)->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
        ];
        
        return view('miembros.index', compact('juntas', 'estados', 'tiposIdentificacion', 'tiposMiembro', 'stats'));
    }

    /**
     * Descargar credencial digital en PDF
     */
    public function descargarCredencial($id)
    {
        $miembro = Miembro::with(['ciudadano', 'junta', 'tipoMiembro', 'estado'])->findOrFail($id);
        
        // Generar URL firmada para validación (valida por 1 año por ejemplo, o indefinida)
        // Usamos signedRoute para asegurar que el QR no sea falsificado fácilmente apuntando a otro ID
        $urlValidacion = URL::signedRoute('miembros.verificar', ['id' => $id]);
        
        // Generar QR en formato SVG y convertir a base64 para incrustar en PDF
        $qrCode = base64_encode(QrCode::format('svg')->size(150)->errorCorrection('H')->generate($urlValidacion));
        
        // Cargar vista PDF
        // Tamaño tarjeta CR80: 85.6mm x 54mm. En puntos (72dpi) aprox: 242 x 153
        // Usamos un tamaño un poco más grande para márgenes o A4 con la tarjeta centrada
        $pdf = Pdf::loadView('miembros.credencial_pdf', compact('miembro', 'qrCode', 'urlValidacion'));
        
        // Configurar papel para que sea fácil de imprimir y recortar (ej. A4)
        // Tamaño tarjeta CR80: 85.6mm x 53.98mm. En puntos (72dpi) aprox: 242.64 x 153.03
        $pdf->setPaper([0, 0, 242.64, 153.03], 'portrait');
        
        return $pdf->download('credencial_' . $miembro->id . '.pdf');
    }

    /**
     * Verificar credencial mediante QR
     */
    public function verificarCredencial(Request $request, $id)
    {
        // Verificar firma de la URL
        if (! $request->hasValidSignature()) {
            return view('miembros.verificacion_error', ['mensaje' => 'El código de verificación es inválido o ha expirado.']);
        }

        $miembro = Miembro::with(['ciudadano', 'junta', 'tipoMiembro', 'estado'])->findOrFail($id);
        
        return view('miembros.verificacion', compact('miembro'));
    }
}
