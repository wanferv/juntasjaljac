import sys
import json
import pandas as pd
import numpy as np
from sklearn.linear_model import LinearRegression
import warnings
import os

# Ignorar warnings de sklearn
warnings.filterwarnings("ignore")

def predict_next_month(history):
    """
    Predice el siguiente valor basado en la historia.
    history: lista de dicts con 'fecha_corte' y scores.
    """
    if len(history) < 2:
        return None # No hay suficientes datos para tendencia

    df = pd.DataFrame(history)
    df['fecha_corte'] = pd.to_datetime(df['fecha_corte'])
    df = df.sort_values('fecha_corte')
    
    # Convertir fecha a ordinal para regresión
    df['date_ordinal'] = df['fecha_corte'].apply(lambda x: x.toordinal())
    
    X = df[['date_ordinal']]
    
    predictions = {}
    dimensions = ['score_salud', 'score_vivienda', 'score_educacion', 'score_alimentacion', 'score_empleo', 'icv_total']
    
    # Predecir para el siguiente mes (aprox 30 días después del último)
    last_date = df['fecha_corte'].iloc[-1]
    next_date = last_date + pd.Timedelta(days=30)
    next_date_ordinal = np.array([[next_date.toordinal()]])
    
    for dim in dimensions:
        y = df[dim]
        model = LinearRegression()
        model.fit(X, y)
        pred = model.predict(next_date_ordinal)[0]
        # Clampear entre 0 y 100
        predictions[dim] = max(0, min(100, pred))
        
    predictions['fecha_prediccion'] = next_date.strftime('%Y-%m-%d')
    
    # Calcular tendencia (pendiente) del ICV Total
    model_icv = LinearRegression()
    model_icv.fit(X, df['icv_total'])
    trend = model_icv.coef_[0] # Pendiente
    
    if trend > 0.05:
        predictions['tendencia'] = 'MEJORA'
    elif trend < -0.05:
        predictions['tendencia'] = 'DETERIORO'
    else:
        predictions['tendencia'] = 'ESTABLE'
        
    return predictions

def main():
    try:
        input_data = ""
        # Check if a file path is provided as an argument
        if len(sys.argv) > 1 and os.path.exists(sys.argv[1]):
             with open(sys.argv[1], 'r') as f:
                input_data = f.read()
        else:
            # Leer JSON de stdin
            input_data = sys.stdin.read()

        if not input_data:
            print(json.dumps({"error": "No input data"}))
            return

        data = json.loads(input_data)
        
        # data estructura esperada: { "ciudadanos": [ { "id": 1, "history": [...] }, ... ] }
        
        results = []
        
        for citizen in data.get('ciudadanos', []):
            citizen_id = citizen.get('id')
            history = citizen.get('history', [])
            
            prediction = predict_next_month(history)
            
            if prediction:
                results.append({
                    "id_ciudadano": citizen_id,
                    "prediccion": prediction
                })
        
        print(json.dumps({"status": "success", "results": results}))
        
    except Exception as e:
        print(json.dumps({"status": "error", "message": str(e)}))

if __name__ == "__main__":
    main()
