<?php

namespace App\Services\Auth;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SsoFederationService
{
    /**
     * Procesa la autenticación SSO mediante JWT
     *
     * @param string|null $jwtToken
     * @return array Resultado del proceso con status, user y token
     */
    public function processJwtAuthentication(?string $jwtToken): array
    {
        Log::channel('federation')->info('SsoFederationService: Iniciando processJwtAuthentication');

        if (!$jwtToken) {
            Log::channel('federation')->warning('SsoFederationService: No se proporcionó token');
            return [
                'status' => 'no_token',
                'user' => null,
                'token' => null
            ];
        }

        try {
            // Decodificar y validar el token
            Log::channel('federation')->info('SsoFederationService: Intentando decodificar token');
            $payload = $this->decodeAndValidateToken($jwtToken);
            Log::channel('federation')->info('SsoFederationService: Token decodificado correctamente', ['payload_sub' => $payload->sub ?? 'N/A']);

            // Validar contenido del token
            if (!$this->validatePayloadContent($payload)) {
                Log::channel('federation')->warning('SsoFederationService: Contenido del payload inválido');
                return [
                    'status' => 'invalid_payload',
                    'user' => null,
                    'token' => null
                ];
            }

            // Verificar expiración
            if (!$this->validateTokenExpiration($payload)) {
                Log::channel('federation')->warning('SsoFederationService: Token expirado');
                return [
                    'status' => 'token_expired',
                    'user' => null,
                    'token' => null
                ];
            }

            // Crear o actualizar usuario
            Log::channel('federation')->info('SsoFederationService: Creando o actualizando usuario');
            $user = $this->createOrUpdateUser($payload);
            Log::channel('federation')->info('SsoFederationService: Usuario procesado', ['user_id' => $user->id]);

            // Generar token de Sanctum
            $sanctumToken = $this->generateSanctumToken($user);

            // Autenticar usuario
            Auth::login($user, true);
            Log::channel('federation')->info('SsoFederationService: Usuario autenticado en Laravel');

            return [
                'status' => 'success',
                'user' => $user,
                'token' => $sanctumToken
            ];

        } catch (\Throwable $e) {
            Log::channel('federation')->error('Error en proceso de federación SSO', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'status' => 'error',
                'user' => null,
                'token' => null,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Decodifica y valida el token JWT
     */
    private function decodeAndValidateToken(string $token)
    {
        // Obtener la clave pública de la configuración
        $publicKey = config('services.sso.public_key') ?? env('SSO_PUBLIC_KEY');

        if (empty($publicKey)) {
            throw new \Exception('La clave pública del SSO no está configurada.');
        }

        // Si es una ruta de archivo (file://), leer el contenido
        if (str_starts_with($publicKey, 'file://')) {
            $filePath = str_replace('file://', '', $publicKey);
            $filePath = str_replace('/', DIRECTORY_SEPARATOR, $filePath);
            
            if (!file_exists($filePath)) {
                throw new \Exception("El archivo de clave pública no existe: {$filePath}");
            }
            
            $publicKey = file_get_contents($filePath);
            
            if ($publicKey === false) {
                throw new \Exception("No se pudo leer el archivo de clave pública: {$filePath}");
            }
        }

        // Normalizar el formato de la clave pública para OpenSSL
        $publicKey = $this->formatPublicKey($publicKey);

        // Decodificar usando la clave formateada
        return JWT::decode($token, new Key($publicKey, 'RS256'));
    }

    /**
     * Asegura que la clave pública tenga el formato PEM correcto
     */
    private function formatPublicKey(string $key): string
    {
        // Si la clave ya tiene las cabeceras y saltos de línea reales, devolverla tal cual
        if (str_contains($key, '-----BEGIN PUBLIC KEY-----') && str_contains($key, "\n")) {
            return $key;
        }

        // Limpiar la clave de cabeceras existentes mal formadas o espacios extra
        $key = str_replace(
            ['-----BEGIN PUBLIC KEY-----', '-----END PUBLIC KEY-----', "\r", "\n", ' '],
            '',
            $key
        );

        // Reconstruir el formato PEM con saltos de línea cada 64 caracteres
        return "-----BEGIN PUBLIC KEY-----\n" .
               chunk_split($key, 64, "\n") .
               "-----END PUBLIC KEY-----";
    }

    /**
     * Valida el contenido del payload
     */
    private function validatePayloadContent($payload): bool
    {
        if (!isset($payload->name) || !isset($payload->sub)) {
            Log::channel('federation')->error('Datos de usuario faltantes en el token JWT', [
                'payload' => (array) $payload
            ]);
            return false;
        }
        return true;
    }

    /**
     * Valida la expiración del token
     */
    private function validateTokenExpiration($payload): bool
    {
        if (isset($payload->exp) && $payload->exp < time()) {
            Log::channel('federation')->warning('Token expirado', [
                'sub' => $payload->sub ?? null
            ]);
            return false;
        }
        return true;
    }

    /**
     * Crea o actualiza el usuario en la base de datos local
     */
    private function createOrUpdateUser($payload): User
    {
        return User::updateOrCreate(
            ['id' => (int)$payload->sub],
            [
                'name' => $payload->name ?? 'Usuario SSO',
                'email' => $payload->email ?? "sso_user_{$payload->sub}@domain.com",
                'last_login' => Carbon::now(),
                'password' => Hash::make(Str::random(32))
            ]
        );
    }

    /**
     * Genera un nuevo token de Sanctum para el usuario
     */
    private function generateSanctumToken(User $user): string
    {
        return $user->createToken('auth-token')->plainTextToken;
    }
}
