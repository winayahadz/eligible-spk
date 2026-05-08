from fastapi import FastAPI
from pydantic import BaseModel
import joblib
import numpy as np
import os

# 1. Inisialisasi FastAPI
app = FastAPI(title="SPK Eligible SNBP - ML API")

# 2. Load Model dan Scaler
# Menggunakan path absolut relatif terhadap file ini
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "model_eligible.pkl")
SCALER_PATH = os.path.join(BASE_DIR, "scaler_eligible.pkl")

try:
    model = joblib.load(MODEL_PATH)
    scaler = joblib.load(SCALER_PATH)
    print("Model and Scaler loaded successfully!")
except Exception as e:
    print(f"Error loading model/scaler: {e}")

# 3. Schema Input
class SiswaInput(BaseModel):
    nama: str
    s1: float
    s2: float
    s3: float
    s4: float
    s5: float

# 4. Schema Output
class PrediksiOutput(BaseModel):
    nama: str
    label: int
    proba: float
    status: str

# 5. Endpoint Health Check
@app.get("/")
def root():
    return {"message": "API SPK Eligible Aktif"}

# 6. Endpoint Prediksi Batch (Untuk Integrasi Laravel)
@app.post("/predict-eligible")
def predict_eligible(items: list[SiswaInput]):
    print(f">>> Menerima request untuk {len(items)} siswa...")
    results = []
    
    for item in items:
        # Bentuk array fitur (S1-S5)
        X = np.array([[item.s1, item.s2, item.s3, item.s4, item.s5]])
        
        # Lakukan Scaling (Sangat penting sesuai template!)
        X_scaled = scaler.transform(X)
        
        # Prediksi Label (0/1)
        label = int(model.predict(X_scaled)[0])
        
        # Ambil Probabilitas (Tingkat Keyakinan)
        # model.predict_proba mengembalikan array [[p0, p1]]
        # Kita ambil probabilitas dari label yang diprediksi
        proba = float(model.predict_proba(X_scaled)[0][label])
        
        results.append({
            "nama": item.nama,
            "label": label,
            "proba": round(proba, 4),
            "status": "Eligible" if label == 1 else "Tidak Eligible"
        })
    
    return {"hasil": results}

# Untuk menjalankan manual (opsional):
# uvicorn ml.api_eligible:app --reload --port 8000
