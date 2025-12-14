# Instrucciones para Push a Bitbucket (Workspace kmoore1985)

## Información de Acceso

### Credenciales
- **Usuario Bitbucket**: `alexandergamboa00`
- **Email**: `alexandergamboa00@gmail.com`
- **App Token**: `ATATT3xFfGF0uwYUJaunm5CWwukunZDWd2VnVkWlRvQqg-hf0PmiimRhY5XJJtZ3RIQWOmVbXxRH1b7wafNJPB3AmEbim5CMvldPl2sLBw5Zc9t46hWrv3u-zrcZ68bhL0Nvraw7LWbZdwpHtpSuEvcMxkzuuNoRtiq6vweGlRG-P9ZA4iASG_Y=7D851022`

### Workspace
- **Propietario**: `kmoore1985`
- **URL Base**: `https://bitbucket.org/kmoore1985/`

---

## Repositorios Disponibles en el Workspace

1. **grupos-poblacionales** - https://bitbucket.org/kmoore1985/grupos-poblacionales.git
2. **JALJAC** - https://bitbucket.org/kmoore1985/jaljac.git
3. **Ecoparques** - https://bitbucket.org/kmoore1985/ecoparques.git

---

## Pasos para Conectar y Hacer Push a Bitbucket

### 1. Navegar al Directorio del Proyecto

```powershell
cd C:\ruta\a\tu\proyecto
```

### 2. Agregar Remoto de Bitbucket

Reemplaza `NOMBRE_REPOSITORIO` con el nombre del repositorio (grupos-poblacionales, jaljac, o ecoparques):

```powershell
git remote add bitbucket https://bitbucket.org/kmoore1985/NOMBRE_REPOSITORIO.git
```

**Ejemplos:**
```powershell
# Para JAL/JAC
git remote add bitbucket https://bitbucket.org/kmoore1985/jaljac.git

# Para Ecoparques
git remote add bitbucket https://bitbucket.org/kmoore1985/ecoparques.git
```

### 3. Verificar Remotos Configurados

```powershell
git remote -v
```

Deberías ver algo como:
```
bitbucket       https://bitbucket.org/kmoore1985/NOMBRE_REPO.git (fetch)
bitbucket       https://bitbucket.org/kmoore1985/NOMBRE_REPO.git (push)
origin          https://github.com/tu-usuario/tu-repo.git (fetch)
origin          https://github.com/tu-usuario/tu-repo.git (push)
```

### 4. Ver las Ramas del Repositorio Bitbucket

```powershell
$env:GIT_ASKPASS='echo'; $env:GIT_USERNAME='alexandergamboa00'; $env:GIT_PASSWORD='ATATT3xFfGF0uwYUJaunm5CWwukunZDWd2VnVkWlRvQqg-hf0PmiimRhY5XJJtZ3RIQWOmVbXxRH1b7wafNJPB3AmEbim5CMvldPl2sLBw5Zc9t46hWrv3u-zrcZ68bhL0Nvraw7LWbZdwpHtpSuEvcMxkzuuNoRtiq6vweGlRG-P9ZA4iASG_Y=7D851022'; git ls-remote bitbucket
```

### 5. Preparar Cambios para Commit

Si tienes cambios sin commitear:

```powershell
# Ver estado actual
git status

# Agregar todos los archivos
git add -A

# Hacer commit
git commit -m "Descripción de los cambios"
```

### 6. Hacer Pull del Repositorio Bitbucket (Primera vez)

```powershell
$env:GIT_ASKPASS='echo'; $env:GIT_USERNAME='alexandergamboa00'; $env:GIT_PASSWORD='ATATT3xFfGF0uwYUJaunm5CWwukunZDWd2VnVkWlRvQqg-hf0PmiimRhY5XJJtZ3RIQWOmVbXxRH1b7wafNJPB3AmEbim5CMvldPl2sLBw5Zc9t46hWrv3u-zrcZ68bhL0Nvraw7LWbZdwpHtpSuEvcMxkzuuNoRtiq6vweGlRG-P9ZA4iASG_Y=7D851022'; git pull bitbucket master --allow-unrelated-histories --no-rebase
```

**Nota**: Si hay conflictos, resuélvelos:
```powershell
# Opción 1: Mantener tu versión local
git checkout --ours ARCHIVO_EN_CONFLICTO
git add ARCHIVO_EN_CONFLICTO

# Opción 2: Mantener la versión de Bitbucket
git checkout --theirs ARCHIVO_EN_CONFLICTO
git add ARCHIVO_EN_CONFLICTO

# Después de resolver todos los conflictos
git commit -m "Merge con repositorio Bitbucket"
```

### 7. Hacer Push a Bitbucket

```powershell
$env:GIT_ASKPASS='echo'; $env:GIT_USERNAME='alexandergamboa00'; $env:GIT_PASSWORD='ATATT3xFfGF0uwYUJaunm5CWwukunZDWd2VnVkWlRvQqg-hf0PmiimRhY5XJJtZ3RIQWOmVbXxRH1b7wafNJPB3AmEbim5CMvldPl2sLBw5Zc9t46hWrv3u-zrcZ68bhL0Nvraw7LWbZdwpHtpSuEvcMxkzuuNoRtiq6vweGlRG-P9ZA4iASG_Y=7D851022'; git push bitbucket master
```

### 8. Push a Otras Ramas (si es necesario)

```powershell
# Para rama develop
$env:GIT_ASKPASS='echo'; $env:GIT_USERNAME='alexandergamboa00'; $env:GIT_PASSWORD='ATATT3xFfGF0uwYUJaunm5CWwukunZDWd2VnVkWlRvQqg-hf0PmiimRhY5XJJtZ3RIQWOmVbXxRH1b7wafNJPB3AmEbim5CMvldPl2sLBw5Zc9t46hWrv3u-zrcZ68bhL0Nvraw7LWbZdwpHtpSuEvcMxkzuuNoRtiq6vweGlRG-P9ZA4iASG_Y=7D851022'; git push bitbucket develop

# Para rama main
$env:GIT_ASKPASS='echo'; $env:GIT_USERNAME='alexandergamboa00'; $env:GIT_PASSWORD='ATATT3xFfGF0uwYUJaunm5CWwukunZDWd2VnVkWlRvQqg-hf0PmiimRhY5XJJtZ3RIQWOmVbXxRH1b7wafNJPB3AmEbim5CMvldPl2sLBw5Zc9t46hWrv3u-zrcZ68bhL0Nvraw7LWbZdwpHtpSuEvcMxkzuuNoRtiq6vweGlRG-P9ZA4iASG_Y=7D851022'; git push bitbucket main
```

---

## Comandos Rápidos (Copiar y Pegar)

### Para Proyecto JAL/JAC

```powershell
cd C:\ruta\a\jaljac
git remote add bitbucket https://bitbucket.org/kmoore1985/jaljac.git
$env:GIT_ASKPASS='echo'; $env:GIT_USERNAME='alexandergamboa00'; $env:GIT_PASSWORD='ATATT3xFfGF0uwYUJaunm5CWwukunZDWd2VnVkWlRvQqg-hf0PmiimRhY5XJJtZ3RIQWOmVbXxRH1b7wafNJPB3AmEbim5CMvldPl2sLBw5Zc9t46hWrv3u-zrcZ68bhL0Nvraw7LWbZdwpHtpSuEvcMxkzuuNoRtiq6vweGlRG-P9ZA4iASG_Y=7D851022'; git pull bitbucket master --allow-unrelated-histories --no-rebase
git add -A
git commit -m "Entrega para ing Gamboa"
$env:GIT_ASKPASS='echo'; $env:GIT_USERNAME='alexandergamboa00'; $env:GIT_PASSWORD='ATATT3xFfGF0uwYUJaunm5CWwukunZDWd2VnVkWlRvQqg-hf0PmiimRhY5XJJtZ3RIQWOmVbXxRH1b7wafNJPB3AmEbim5CMvldPl2sLBw5Zc9t46hWrv3u-zrcZ68bhL0Nvraw7LWbZdwpHtpSuEvcMxkzuuNoRtiq6vweGlRG-P9ZA4iASG_Y=7D851022'; git push bitbucket master
```

### Para Proyecto Ecoparques

```powershell
cd C:\ruta\a\ecoparques
git remote add bitbucket https://bitbucket.org/kmoore1985/ecoparques.git
$env:GIT_ASKPASS='echo'; $env:GIT_USERNAME='alexandergamboa00'; $env:GIT_PASSWORD='ATATT3xFfGF0uwYUJaunm5CWwukunZDWd2VnVkWlRvQqg-hf0PmiimRhY5XJJtZ3RIQWOmVbXxRH1b7wafNJPB3AmEbim5CMvldPl2sLBw5Zc9t46hWrv3u-zrcZ68bhL0Nvraw7LWbZdwpHtpSuEvcMxkzuuNoRtiq6vweGlRG-P9ZA4iASG_Y=7D851022'; git pull bitbucket master --allow-unrelated-histories --no-rebase
git add -A
git commit -m "Entrega para ing Gamboa"
$env:GIT_ASKPASS='echo'; $env:GIT_USERNAME='alexandergamboa00'; $env:GIT_PASSWORD='ATATT3xFfGF0uwYUJaunm5CWwukunZDWd2VnVkWlRvQqg-hf0PmiimRhY5XJJtZ3RIQWOmVbXxRH1b7wafNJPB3AmEbim5CMvldPl2sLBw5Zc9t46hWrv3u-zrcZ68bhL0Nvraw7LWbZdwpHtpSuEvcMxkzuuNoRtiq6vweGlRG-P9ZA4iASG_Y=7D851022'; git push bitbucket master
```

---

## Solución de Problemas Comunes

### Error: "Authentication failed"
- Verifica que estés usando el App Token correcto
- Asegúrate de que el comando incluya las variables de entorno `$env:GIT_ASKPASS`, `$env:GIT_USERNAME` y `$env:GIT_PASSWORD`

### Error: "Updates were rejected"
- Haz pull primero con `--allow-unrelated-histories`
- Resuelve conflictos si los hay
- Intenta push nuevamente

### Error: "refusing to merge unrelated histories"
- Usa la opción `--allow-unrelated-histories` en el comando pull

### Ver el historial después del merge
```powershell
git log --oneline --graph --all -10
```

---

## Remover Remoto de Bitbucket (si es necesario)

```powershell
git remote remove bitbucket
```

---

## Notas Importantes

1. **Seguridad**: Guarda este archivo en un lugar seguro. El App Token da acceso a los repositorios.
2. **Expiración**: Los App Tokens pueden tener fecha de expiración. Si deja de funcionar, genera uno nuevo en Bitbucket.
3. **Permisos**: El App Token debe tener permisos de lectura y escritura en repositorios.
4. **Múltiples Remotos**: Puedes tener GitHub (origin) y Bitbucket al mismo tiempo sin problemas.

---

**Fecha de creación**: Diciembre 2, 2025  
**Workspace**: kmoore1985  
**Usuario**: alexandergamboa00
