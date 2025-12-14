# 🧪 Script de Pruebas - Seguridad de Parámetros URL
# Ejecutar desde PowerShell en el directorio del proyecto

Write-Host "🧪 Iniciando pruebas de seguridad de parámetros URL..." -ForegroundColor Cyan
Write-Host ""

# Configuración
$baseUrl = "http://127.0.0.1:8002"
$token = "TU_TOKEN_AQUI" # Reemplazar con token válido

$headers = @{
    "Authorization" = "Bearer $token"
    "Accept" = "application/json"
    "Content-Type" = "application/json"
}

# ========================================
# PRUEBA 1: POST con query parameters (DEBE FALLAR)
# ========================================
Write-Host "📋 PRUEBA 1: POST con parámetros en URL (debe fallar con 403)" -ForegroundColor Yellow

try {
    $body = @{nombre="Test Oferta"} | ConvertTo-Json
    
    $response = Invoke-WebRequest `
        -Uri "$baseUrl/api/v1/ofertas?id=123&estado=aprobado" `
        -Method POST `
        -Headers $headers `
        -Body $body `
        -ErrorAction Stop
    
    Write-Host "❌ FALLO: La petición fue aceptada (debería haberse bloqueado)" -ForegroundColor Red
    Write-Host "Status Code: $($response.StatusCode)" -ForegroundColor Red
    
} catch {
    if ($_.Exception.Response.StatusCode -eq 403) {
        Write-Host "✅ ÉXITO: Petición bloqueada correctamente (403 Forbidden)" -ForegroundColor Green
        $errorContent = $_.ErrorDetails.Message | ConvertFrom-Json
        Write-Host "Mensaje: $($errorContent.message)" -ForegroundColor Gray
        Write-Host "Código: $($errorContent.code)" -ForegroundColor Gray
    } else {
        Write-Host "⚠️ Error inesperado: $($_.Exception.Response.StatusCode)" -ForegroundColor Magenta
    }
}

Write-Host ""

# ========================================
# PRUEBA 2: GET con parámetros permitidos (DEBE FUNCIONAR)
# ========================================
Write-Host "📋 PRUEBA 2: GET con parámetros permitidos (debe funcionar)" -ForegroundColor Yellow

try {
    $response = Invoke-WebRequest `
        -Uri "$baseUrl/api/v1/ofertas?page=1&search=desarrollo&estado_id=1" `
        -Method GET `
        -Headers $headers `
        -ErrorAction Stop
    
    if ($response.StatusCode -eq 200) {
        Write-Host "✅ ÉXITO: Petición aceptada correctamente (200 OK)" -ForegroundColor Green
        Write-Host "Filtros aplicados: page=1, search=desarrollo, estado_id=1" -ForegroundColor Gray
    }
    
} catch {
    Write-Host "❌ FALLO: La petición fue rechazada (debería haberse aceptado)" -ForegroundColor Red
    Write-Host "Error: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""

# ========================================
# PRUEBA 3: GET con parámetro sensible (DEBE FALLAR)
# ========================================
Write-Host "📋 PRUEBA 3: GET con parámetro sensible user_id (debe fallar con 403)" -ForegroundColor Yellow

try {
    $response = Invoke-WebRequest `
        -Uri "$baseUrl/api/v1/ofertas?user_id=999&token=abc123" `
        -Method GET `
        -Headers $headers `
        -ErrorAction Stop
    
    Write-Host "❌ FALLO: La petición fue aceptada (debería haberse bloqueado)" -ForegroundColor Red
    Write-Host "Status Code: $($response.StatusCode)" -ForegroundColor Red
    
} catch {
    if ($_.Exception.Response.StatusCode -eq 403) {
        Write-Host "✅ ÉXITO: Petición bloqueada correctamente (403 Forbidden)" -ForegroundColor Green
        $errorContent = $_.ErrorDetails.Message | ConvertFrom-Json
        Write-Host "Mensaje: $($errorContent.message)" -ForegroundColor Gray
        Write-Host "Parámetro bloqueado: user_id" -ForegroundColor Gray
    } else {
        Write-Host "⚠️ Error inesperado: $($_.Exception.Response.StatusCode)" -ForegroundColor Magenta
    }
}

Write-Host ""

# ========================================
# PRUEBA 4: PUT con query parameters (DEBE FALLAR)
# ========================================
Write-Host "📋 PRUEBA 4: PUT con parámetros en URL (debe fallar con 403)" -ForegroundColor Yellow

try {
    $body = @{nombre="Oferta Actualizada"} | ConvertTo-Json
    
    $response = Invoke-WebRequest `
        -Uri "$baseUrl/api/v1/ofertas/1?estado=aprobado" `
        -Method PUT `
        -Headers $headers `
        -Body $body `
        -ErrorAction Stop
    
    Write-Host "❌ FALLO: La petición fue aceptada (debería haberse bloqueado)" -ForegroundColor Red
    Write-Host "Status Code: $($response.StatusCode)" -ForegroundColor Red
    
} catch {
    if ($_.Exception.Response.StatusCode -eq 403) {
        Write-Host "✅ ÉXITO: Petición bloqueada correctamente (403 Forbidden)" -ForegroundColor Green
        $errorContent = $_.ErrorDetails.Message | ConvertFrom-Json
        Write-Host "Mensaje: $($errorContent.message)" -ForegroundColor Gray
    } else {
        Write-Host "⚠️ Error inesperado: $($_.Exception.Response.StatusCode)" -ForegroundColor Magenta
    }
}

Write-Host ""

# ========================================
# PRUEBA 5: DELETE con query parameters (DEBE FALLAR)
# ========================================
Write-Host "📋 PRUEBA 5: DELETE con parámetros en URL (debe fallar con 403)" -ForegroundColor Yellow

try {
    $response = Invoke-WebRequest `
        -Uri "$baseUrl/api/v1/ofertas/1?force=true" `
        -Method DELETE `
        -Headers $headers `
        -ErrorAction Stop
    
    Write-Host "❌ FALLO: La petición fue aceptada (debería haberse bloqueado)" -ForegroundColor Red
    Write-Host "Status Code: $($response.StatusCode)" -ForegroundColor Red
    
} catch {
    if ($_.Exception.Response.StatusCode -eq 403) {
        Write-Host "✅ ÉXITO: Petición bloqueada correctamente (403 Forbidden)" -ForegroundColor Green
        $errorContent = $_.ErrorDetails.Message | ConvertFrom-Json
        Write-Host "Mensaje: $($errorContent.message)" -ForegroundColor Gray
    } else {
        Write-Host "⚠️ Error inesperado: $($_.Exception.Response.StatusCode)" -ForegroundColor Magenta
    }
}

Write-Host ""

# ========================================
# PRUEBA 6: GET catálogos con IDs geográficos (DEBE FUNCIONAR)
# ========================================
Write-Host "📋 PRUEBA 6: GET catálogos con pais_id y departamento_id (debe funcionar)" -ForegroundColor Yellow

try {
    $response = Invoke-WebRequest `
        -Uri "$baseUrl/api/v1/catalogos/departamentos?pais_id=48" `
        -Method GET `
        -Headers $headers `
        -ErrorAction Stop
    
    if ($response.StatusCode -eq 200) {
        Write-Host "✅ ÉXITO: Petición aceptada correctamente (200 OK)" -ForegroundColor Green
        Write-Host "IDs geográficos permitidos para catálogos dependientes" -ForegroundColor Gray
    }
    
} catch {
    Write-Host "❌ FALLO: La petición fue rechazada (debería haberse aceptado)" -ForegroundColor Red
    Write-Host "Error: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""

# ========================================
# PRUEBA 7: Ruta RESTful asignaciones/ofertas/{id}/catalogos (DEBE FUNCIONAR)
# ========================================
Write-Host "📋 PRUEBA 7: GET ruta RESTful ofertas/19/catalogos (debe funcionar)" -ForegroundColor Yellow

try {
    $response = Invoke-WebRequest `
        -Uri "$baseUrl/api/v1/asignaciones/ofertas/19/catalogos" `
        -Method GET `
        -Headers $headers `
        -ErrorAction Stop
    
    if ($response.StatusCode -eq 200) {
        Write-Host "✅ ÉXITO: Petición aceptada correctamente (200 OK)" -ForegroundColor Green
        Write-Host "Rutas RESTful funcionando sin query parameters" -ForegroundColor Gray
    }
    
} catch {
    Write-Host "⚠️ Error: $($_.Exception.Response.StatusCode)" -ForegroundColor Magenta
    Write-Host "Mensaje: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "🏁 Pruebas completadas" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "📊 Revisar logs de seguridad:" -ForegroundColor Yellow
Write-Host "Get-Content storage/logs/laravel.log -Tail 50 | Select-String 'SEGURIDAD'" -ForegroundColor Gray
Write-Host ""
Write-Host "📚 Documentación completa en: docs/seguridad-parametros-url.md" -ForegroundColor Yellow
