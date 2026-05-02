# ============================================================================
# train_model.py
# Script Training Model ML - Random Forest Classifier
# Pertemuan 8 | SPK Siswa Eligible SNBP SMKN 5 Malang
# ============================================================================

import pandas as pd
import numpy as np
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import StandardScaler
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import accuracy_score, classification_report, confusion_matrix
import joblib
import os

# --- STEP 1: LOAD DATASET ---
# Membaca CSV berisi nilai siswa semester 1-5 + label eligible
print("=" * 60)
print("  TRAINING MODEL ML - RANDOM FOREST CLASSIFIER")
print("  SPK Siswa Eligible SNBP SMKN 5 Malang")
print("=" * 60)

script_dir = os.path.dirname(os.path.abspath(__file__))
dataset_path = os.path.join(script_dir, 'data_siswa_eligible.csv')

# Auto-generate dataset jika belum ada
if not os.path.exists(dataset_path):
    print("\nDataset belum ada. Menjalankan generate_dataset.py...")
    exec(open(os.path.join(script_dir, 'generate_dataset.py')).read())

print("\n[STEP 1] Load Dataset")
print("-" * 40)
df = pd.read_csv(dataset_path)
print(f"   File   : {dataset_path}")
print(f"   Jumlah : {len(df)} baris")
print(f"   Kolom  : {list(df.columns)}")

# --- STEP 2: PISAHKAN FITUR (X) DAN LABEL (y) ---
# X = nilai S1-S5 (fitur), y = label eligible (target prediksi)
print("\n[STEP 2] Pisahkan Fitur dan Label")
print("-" * 40)
X = df[['s1', 's2', 's3', 's4', 's5']]
y = df['label']
print(f"   Fitur (X)  : {list(X.columns)}")
print(f"   Label (y)  : {y.value_counts().to_dict()}")

# --- STEP 3: NORMALISASI DENGAN STANDARDSCALER ---
# Menyamakan skala semua fitur agar model tidak bias
# pada semester dengan varians tinggi
print("\n[STEP 3] Normalisasi dengan StandardScaler")
print("-" * 40)
scaler = StandardScaler()
X_scaled = scaler.fit_transform(X)
print(f"   Mean sebelum : {X.mean().values.round(2)}")
print(f"   Mean setelah : {X_scaled.mean(axis=0).round(4)}")
print("   Normalisasi berhasil!")

# --- STEP 4: SPLIT DATA 80/20 ---
# 80% training, 20% testing, stratify menjaga proporsi label
print("\n[STEP 4] Split Data (80% Train, 20% Test)")
print("-" * 40)
X_train, X_test, y_train, y_test = train_test_split(
    X_scaled, y,
    test_size=0.2,
    random_state=42,
    stratify=y
)
print(f"   Training : {len(X_train)} sampel")
print(f"   Testing  : {len(X_test)} sampel")

# --- STEP 5: TRAINING RANDOM FOREST ---
# 100 pohon keputusan melakukan voting untuk klasifikasi
print("\n[STEP 5] Training RandomForestClassifier (n_estimators=100)")
print("-" * 40)
model = RandomForestClassifier(n_estimators=100, random_state=42)
model.fit(X_train, y_train)
print("   Training selesai!")

# --- STEP 6: EVALUASI MODEL ---
print("\n[STEP 6] Evaluasi Model")
print("-" * 40)
y_pred = model.predict(X_test)
accuracy = accuracy_score(y_test, y_pred)

print(f"\n   AKURASI MODEL: {accuracy * 100:.2f}%")
if accuracy >= 0.90:
    print("   Status: EXCELLENT (>= 90%)")
elif accuracy >= 0.80:
    print("   Status: BAIK (>= 80%)")
else:
    print("   Status: Perlu evaluasi (< 80%)")

# Classification Report
print(f"\n   Classification Report:")
report = classification_report(y_test, y_pred,
    target_names=['Tidak Eligible (0)', 'Eligible (1)'])
for line in report.split('\n'):
    print(f"   {line}")

# Confusion Matrix
cm = confusion_matrix(y_test, y_pred)
print(f"   Confusion Matrix:")
print(f"   TN={cm[0][0]}  FP={cm[0][1]}")
print(f"   FN={cm[1][0]}  TP={cm[1][1]}")

# --- STEP 7: FEATURE IMPORTANCE ---
# Semester mana yang paling berpengaruh terhadap keputusan?
print("\n[STEP 7] Feature Importance")
print("-" * 40)
feature_names = ['Semester 1', 'Semester 2', 'Semester 3', 'Semester 4', 'Semester 5']
importances = model.feature_importances_
sorted_idx = np.argsort(importances)[::-1]

for rank, idx in enumerate(sorted_idx, 1):
    bar = '#' * int(importances[idx] * 50)
    print(f"   {rank}. {feature_names[idx]:<13} {importances[idx]:.4f}  {bar}")

most_important = feature_names[sorted_idx[0]]
print(f"\n   >> {most_important} paling berpengaruh terhadap keputusan eligible")

# --- STEP 8: SIMPAN MODEL & SCALER ---
print("\n[STEP 8] Simpan Model & Scaler")
print("-" * 40)
model_path = os.path.join(script_dir, 'model_eligible.pkl')
scaler_path = os.path.join(script_dir, 'scaler_eligible.pkl')

joblib.dump(model, model_path)
print(f"   Model  : {model_path}")
joblib.dump(scaler, scaler_path)
print(f"   Scaler : {scaler_path}")

# --- RINGKASAN ---
print("\n" + "=" * 60)
print("  TRAINING SELESAI")
print("=" * 60)
print(f"  Dataset     : {len(df)} siswa")
print(f"  Algoritma   : Random Forest (100 trees)")
print(f"  Akurasi     : {accuracy * 100:.2f}%")
print(f"  Top Feature : {most_important}")
print(f"  Output      : model_eligible.pkl, scaler_eligible.pkl")
print("=" * 60)
