# ============================================================================
# generate_dataset.py
# Script untuk membuat Dataset Dummy Siswa Eligible SNBP
# Pertemuan 8 - Machine Learning | SPK SMKN 5 Malang
# ============================================================================

import pandas as pd
import numpy as np
import os

# --------------------------------------------------------------------------
# 1. SET RANDOM SEED
#    Agar setiap kali script ini dijalankan, data yang dihasilkan SAMA.
#    Ini penting untuk reproduktifitas eksperimen ML.
# --------------------------------------------------------------------------
np.random.seed(42)

# --------------------------------------------------------------------------
# 2. KONFIGURASI DATASET
#    - Minimal 120 baris agar hasil training stabil (sesuai arahan praktikum)
#    - Kolom: nisn, s1, s2, s3, s4, s5, label
#    - Label 1 = Eligible, Label 0 = Tidak Eligible
# --------------------------------------------------------------------------
JUMLAH_SISWA = 150  # Lebih dari 120 agar lebih robust
BATAS_ELIGIBLE = 85  # Rata-rata >= 85 dianggap Eligible

print("=" * 60)
print("  GENERATE DATASET SISWA ELIGIBLE SNBP")
print("  SPK SMKN 5 Malang - Pertemuan 8")
print("=" * 60)

# --------------------------------------------------------------------------
# 3. GENERATE DATA SISWA
#    Kita bagi jadi 3 kelompok agar distribusi data realistis:
#    - Kelompok A: Siswa berprestasi tinggi (rata-rata 85-98)
#    - Kelompok B: Siswa menengah (rata-rata 75-89, zona abu-abu)
#    - Kelompok C: Siswa di bawah standar (rata-rata 60-80)
# --------------------------------------------------------------------------

data = []

# Kelompok A: ~50 siswa berprestasi tinggi
for i in range(50):
    nisn = f"2024{str(i+1).zfill(4)}"
    # Nilai tinggi: 82-98 per semester
    s1 = np.random.randint(82, 99)
    s2 = np.random.randint(83, 99)
    s3 = np.random.randint(84, 99)
    s4 = np.random.randint(83, 98)
    s5 = np.random.randint(85, 99)
    rata_rata = (s1 + s2 + s3 + s4 + s5) / 5
    
    # Label berdasarkan rata-rata >= 85, tapi tambah SEDIKIT variasi acak
    # Variasi ini agar model belajar POLA, bukan sekadar rumus rata-rata
    if rata_rata >= BATAS_ELIGIBLE:
        label = 0 if np.random.random() < 0.04 else 1  # 4% chance false negative
    else:
        label = 1 if np.random.random() < 0.02 else 0   # 2% chance false positive
    
    data.append([nisn, s1, s2, s3, s4, s5, label])

# Kelompok B: ~60 siswa zona menengah (abu-abu)
for i in range(60):
    nisn = f"2024{str(i+51).zfill(4)}"
    # Nilai menengah: 75-92 per semester
    s1 = np.random.randint(75, 93)
    s2 = np.random.randint(76, 92)
    s3 = np.random.randint(74, 93)
    s4 = np.random.randint(77, 91)
    s5 = np.random.randint(78, 93)
    rata_rata = (s1 + s2 + s3 + s4 + s5) / 5
    
    # Di zona abu-abu ini, sedikit lebih banyak variasi
    if rata_rata >= BATAS_ELIGIBLE:
        label = 0 if np.random.random() < 0.05 else 1  # 5% noise
    else:
        label = 1 if np.random.random() < 0.03 else 0   # 3% noise
    
    data.append([nisn, s1, s2, s3, s4, s5, label])

# Kelompok C: ~40 siswa di bawah standar
for i in range(40):
    nisn = f"2024{str(i+111).zfill(4)}"
    # Nilai rendah: 60-82 per semester
    s1 = np.random.randint(60, 83)
    s2 = np.random.randint(58, 84)
    s3 = np.random.randint(62, 82)
    s4 = np.random.randint(59, 83)
    s5 = np.random.randint(61, 84)
    rata_rata = (s1 + s2 + s3 + s4 + s5) / 5
    
    # Sangat jarang eligible
    if rata_rata >= BATAS_ELIGIBLE:
        label = 0 if np.random.random() < 0.03 else 1
    else:
        label = 1 if np.random.random() < 0.01 else 0   # 1% noise
    
    data.append([nisn, s1, s2, s3, s4, s5, label])

# --------------------------------------------------------------------------
# 4. BUAT DATAFRAME & SIMPAN KE CSV
# --------------------------------------------------------------------------
df = pd.DataFrame(data, columns=['nisn', 's1', 's2', 's3', 's4', 's5', 'label'])

# Acak urutan agar data tidak terkelompok saat training
df = df.sample(frac=1, random_state=42).reset_index(drop=True)

# Simpan ke CSV
output_path = os.path.join(os.path.dirname(__file__), 'data_siswa_eligible.csv')
df.to_csv(output_path, index=False)

# --------------------------------------------------------------------------
# 5. TAMPILKAN RINGKASAN DATASET
# --------------------------------------------------------------------------
print(f"\n✅ Dataset berhasil dibuat: {output_path}")
print(f"   Total data     : {len(df)} baris")
print(f"   Eligible (1)   : {len(df[df['label'] == 1])} siswa")
print(f"   Tidak (0)      : {len(df[df['label'] == 0])} siswa")
print(f"   Rasio          : {len(df[df['label'] == 1]) / len(df) * 100:.1f}% Eligible")
print(f"\n📊 Statistik Nilai:")
print(df[['s1', 's2', 's3', 's4', 's5']].describe().round(2))
print(f"\n📋 Preview 10 data pertama:")
print(df.head(10).to_string(index=False))
print("=" * 60)
