#!/usr/bin/env python
# -*- coding: utf-8 -*-
"""
Script para procesar el GeoJSON de comunas de Cali
Convierte los campos del archivo original al formato esperado por la aplicación
"""

import json

# Leer archivo original
with open('storage/app/geojson/comunas_cali_real.geojson', 'r', encoding='utf-8') as f:
    data_original = json.load(f)

# Crear nueva estructura
data_procesada = {
    'type': 'FeatureCollection',
    'features': []
}

# Procesar cada comuna
for feature in data_original['features']:
    nueva_feature = {
        'type': 'Feature',
        'properties': {
            'id': feature['properties']['COMUNA'],
            'nombre': str(feature['properties']['COMUNA']),
            'nombre_completo': feature['properties']['NOMBRE']
        },
        'geometry': feature['geometry']
    }
    data_procesada['features'].append(nueva_feature)

# Guardar archivo procesado
with open('storage/app/geojson/comunas_cali.json', 'w', encoding='utf-8') as f:
    json.dump(data_procesada, f, ensure_ascii=False, indent=2)

print(f'✅ Procesadas {len(data_procesada["features"])} comunas de Cali')
print('📍 Archivo guardado en: storage/app/geojson/comunas_cali.json')

# Mostrar muestra de las comunas procesadas
print('\n🗺️  Comunas encontradas:')
for feature in sorted(data_procesada['features'], key=lambda x: x['properties']['id']):
    print(f"  - Comuna {feature['properties']['nombre']}: {feature['properties']['nombre_completo']}")
