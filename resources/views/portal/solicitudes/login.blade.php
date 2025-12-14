<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Ciudadano - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
        }
        .card-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .card-header-custom h2 {
            margin: 0;
            font-size: 1.75rem;
            font-weight: 600;
        }
        .card-header-custom p {
            margin: 0.5rem 0 0;
            opacity: 0.9;
            font-size: 0.95rem;
        }
        .card-body {
            padding: 2rem;
        }
        .form-floating {
            margin-bottom: 1.5rem;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: transform 0.2s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        #qr-reader {
            border: 2px dashed #667eea;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 1rem;
        }
        #qr-reader video {
            width: 100%;
            border-radius: 8px;
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .qr-instructions {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            border-left: 4px solid #667eea;
        }
        .qr-instructions i {
            color: #667eea;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="login-card">
                    <div class="card-header-custom">
                        <h2><i class="fas fa-user-circle me-2"></i>Portal Ciudadano</h2>
                        <p>Accede con tu credencial de miembro</p>
                    </div>
                    <div class="card-body">
                        
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Error:</strong> {{ $errors->first() }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                {{ session('error') }}
                            </div>
                        @endif

                        <div class="qr-instructions">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle me-3"></i>
                                <div>
                                    <strong>Instrucciones:</strong>
                                    <ol class="mb-0 mt-2 ps-3">
                                        <li>Ingresa tu número de cédula</li>
                                        <li>Haz clic en "Escanear QR"</li>
                                        <li>Escanea el código QR de tu carnet de miembro</li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('portal.solicitudes.autenticar') }}" method="POST" id="loginForm">
                            @csrf
                            
                            <div class="form-floating">
                                <input type="text" class="form-control" id="numeroIdentificacion" 
                                       name="numero_identificacion" placeholder="Número de cédula" 
                                       required pattern="[0-9]{7,10}" maxlength="10">
                                <label for="numeroIdentificacion">
                                    <i class="fas fa-id-card me-2"></i>Número de Cédula
                                </label>
                                <small class="text-muted">Sin puntos ni guiones</small>
                            </div>

                            <input type="hidden" name="url_qr" id="urlQr">

                            <button type="button" class="btn btn-primary btn-login w-100 mb-3" id="btnScanQr">
                                <i class="fas fa-qrcode me-2"></i>Escanear Código QR
                            </button>

                            <div id="qr-reader" style="display: none;"></div>

                            <button type="submit" class="btn btn-success w-100 mt-3" id="btnLogin" style="display: none;">
                                <i class="fas fa-sign-in-alt me-2"></i>Ingresar al Portal
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <p class="text-muted mb-0">
                                <small>
                                    <i class="fas fa-shield-alt me-1"></i>
                                    Conexión segura - Tus datos están protegidos
                                </small>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script>
        let html5QrCode = null;
        let isScanning = false;

        document.getElementById('btnScanQr').addEventListener('click', function() {
            const qrReader = document.getElementById('qr-reader');
            const btnScanQr = document.getElementById('btnScanQr');
            
            if (!isScanning) {
                // Iniciar escaneo
                qrReader.style.display = 'block';
                btnScanQr.innerHTML = '<i class="fas fa-times me-2"></i>Cancelar Escaneo';
                btnScanQr.classList.remove('btn-primary');
                btnScanQr.classList.add('btn-danger');
                isScanning = true;

                html5QrCode = new Html5Qrcode("qr-reader");
                
                html5QrCode.start(
                    { facingMode: "environment" },
                    {
                        fps: 10,
                        qrbox: { width: 250, height: 250 }
                    },
                    (decodedText, decodedResult) => {
                        // QR escaneado exitosamente
                        console.log('QR escaneado:', decodedText);
                        
                        // Verificar que sea una URL válida
                        if (decodedText.includes('verificar-credencial')) {
                            document.getElementById('urlQr').value = decodedText;
                            document.getElementById('btnLogin').style.display = 'block';
                            
                            // Detener escaneo
                            html5QrCode.stop().then(() => {
                                qrReader.style.display = 'none';
                                btnScanQr.innerHTML = '<i class="fas fa-check me-2"></i>QR Escaneado - Ingrese su cédula';
                                btnScanQr.classList.remove('btn-danger');
                                btnScanQr.classList.add('btn-success');
                                btnScanQr.disabled = true;
                                isScanning = false;
                            });
                            
                            // Mostrar mensaje de éxito
                            const alert = document.createElement('div');
                            alert.className = 'alert alert-success mt-3';
                            alert.innerHTML = '<i class="fas fa-check-circle me-2"></i>QR escaneado correctamente. Ingresa tu cédula y presiona "Ingresar al Portal"';
                            qrReader.parentNode.insertBefore(alert, qrReader);
                            setTimeout(() => alert.remove(), 5000);
                        } else {
                            alert('El código QR escaneado no es válido. Por favor, escanea el QR de tu carnet de miembro.');
                        }
                    },
                    (errorMessage) => {
                        // Error al escanear (normal, ocurre constantemente hasta detectar un QR)
                    }
                ).catch((err) => {
                    console.error('Error al iniciar cámara:', err);
                    alert('No se pudo acceder a la cámara. Por favor, verifica los permisos.');
                    qrReader.style.display = 'none';
                    btnScanQr.innerHTML = '<i class="fas fa-qrcode me-2"></i>Escanear Código QR';
                    btnScanQr.classList.remove('btn-danger');
                    btnScanQr.classList.add('btn-primary');
                    isScanning = false;
                });
            } else {
                // Cancelar escaneo
                if (html5QrCode) {
                    html5QrCode.stop().then(() => {
                        qrReader.style.display = 'none';
                        btnScanQr.innerHTML = '<i class="fas fa-qrcode me-2"></i>Escanear Código QR';
                        btnScanQr.classList.remove('btn-danger');
                        btnScanQr.classList.add('btn-primary');
                        isScanning = false;
                    });
                }
            }
        });

        // Validar formulario
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const urlQr = document.getElementById('urlQr').value;
            if (!urlQr) {
                e.preventDefault();
                alert('Por favor, escanea el código QR de tu carnet de miembro.');
            }
        });
    </script>
</body>
</html>
