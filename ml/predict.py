# ============================================================================
# predict.py
# Script Prediksi Eligibilitas Siswa Menggunakan Model Terlatih
# Pertemuan 8 | SPK Siswa Eligible SNBP SMKN 5 Malang
# ============================================================================
# Cara pakai:
#   python predict.py 85 88 90 87 92
#   (argumen: nilai S1 S2 S3 S4 S5)
# ============================================================================

import sys
import os
import numpy as np
import joblib
import json

def predict_eligible(s1, s2, s3, s4, s5):
    """
    Melakukan prediksi apakah siswa eligible atau tidak
    berdasarkan nilai semester 1-5 menggunakan model Random Forest.
    
    Returns: dict dengan hasil prediksi
    """
    script_dir = os.path.dirname(os.path.abspath(__file__))
    model_path = os.path.join(script_dir, 'model_eligible.pkl')
    scaler_path = os.path.join(script_dir, 'scaler_eligible.pkl')
    
    # Cek apakah model sudah ada
    if not os.path.exists(model_path) or not os.path.exists(scaler_path):
        return {
            'error': 'Model belum dilatih! Jalankan train_model.py terlebih dahulu.',
            'status': 'error'
        }
    
    # Load model dan scaler yang sudah dilatih
    model = joblib.load(model_path)
    scaler = joblib.load(scaler_path)
    
    # Siapkan data input (harus dalam format 2D array)
    input_data = np.array([[s1, s2, s3, s4, s5]])
    
    # Normalisasi input dengan scaler yang SAMA saat training
    # Ini penting! Jika tidak pakai scaler yang sama, hasil prediksi akan salah
    input_scaled = scaler.transform(input_data)
    
    # Prediksi kelas (0 atau 1)
    prediction = model.predict(input_scaled)[0]
    
    # Probabilitas prediksi (confidence score)
    probabilities = model.predict_proba(input_scaled)[0]
    
    # Hitung rata-rata nilai
    rata_rata = (s1 + s2 + s3 + s4 + s5) / 5
    
    result = {
        'status': 'success',
        'input': {
            's1': s1, 's2': s2, 's3': s3, 's4': s4, 's5': s5,
            'rata_rata': round(rata_rata, 2)
        },
        'prediction': int(prediction),
        'label': 'ELIGIBLE' if prediction == 1 else 'TIDAK ELIGIBLE',
        'confidence': {
            'tidak_eligible': round(probabilities[0] * 100, 2),
            'eligible': round(probabilities[1] * 100, 2)
        }
    }
    
    return result


def main():
    """Entry point untuk CLI usage"""
    print("=" * 50)
    print("  PREDIKSI ELIGIBILITAS SISWA")
    print("  Model: Random Forest Classifier")
    print("=" * 50)
    
    # Cek argumen command line
    if len(sys.argv) == 6:
        # Mode CLI: python predict.py 85 88 90 87 92
        try:
            s1 = float(sys.argv[1])
            s2 = float(sys.argv[2])
            s3 = float(sys.argv[3])
            s4 = float(sys.argv[4])
            s5 = float(sys.argv[5])
        except ValueError:
            print("Error: Semua nilai harus berupa angka!")
            print("Usage: python predict.py <S1> <S2> <S3> <S4> <S5>")
            sys.exit(1)
    else:
        # Mode interaktif: tanya input
        print("\nMasukkan nilai semester 1-5:\n")
        try:
            s1 = float(input("  Semester 1: "))
            s2 = float(input("  Semester 2: "))
            s3 = float(input("  Semester 3: "))
            s4 = float(input("  Semester 4: "))
            s5 = float(input("  Semester 5: "))
        except ValueError:
            print("Error: Semua nilai harus berupa angka!")
            sys.exit(1)
    
    # Jalankan prediksi
    result = predict_eligible(s1, s2, s3, s4, s5)
    
    if result['status'] == 'error':
        print(f"\n  ERROR: {result['error']}")
        sys.exit(1)
    
    # Tampilkan hasil
    print(f"\n  Input Nilai:")
    print(f"    S1={s1}, S2={s2}, S3={s3}, S4={s4}, S5={s5}")
    print(f"    Rata-rata: {result['input']['rata_rata']}")
    
    print(f"\n  HASIL PREDIKSI:")
    print(f"  ┌─────────────────────────────────────┐")
    if result['prediction'] == 1:
        print(f"  │  >> ELIGIBLE  (Layak SNBP)         │")
    else:
        print(f"  │  >> TIDAK ELIGIBLE                  │")
    print(f"  └─────────────────────────────────────┘")
    
    print(f"\n  Confidence Score:")
    print(f"    Eligible      : {result['confidence']['eligible']}%")
    print(f"    Tidak Eligible: {result['confidence']['tidak_eligible']}%")
    
    # Output JSON (berguna untuk integrasi dengan Laravel nanti)
    print(f"\n  JSON Output:")
    print(f"  {json.dumps(result, indent=2)}")
    print("=" * 50)


if __name__ == '__main__':
    main()
