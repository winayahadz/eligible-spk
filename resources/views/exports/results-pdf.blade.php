<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hasil SPK Eligible SNBP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .subtitle {
            font-size: 14px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .eligible { color: #059669; font-weight: bold; }
        .not-eligible { color: #dc2626; }
        .inactive { color: #9ca3af; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">LAPORAN HASIL SELEKSI SISWA ELIGIBLE SNBP</div>
        <div class="subtitle">SMKN 5 Malang - Tahun Akademik {{ date('Y') }}</div>
        <div style="margin-top:5px; font-size:10px;">Metode: Simple Additive Weighting (SAW)</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%" class="text-center">Peringkat</th>
                <th width="20%">NIS</th>
                <th width="35%">Nama Siswa</th>
                <th width="15%" class="text-center">Skor Akhir</th>
                <th width="20%" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $result)
            <tr class="{{ !$result->student->is_active ? 'inactive' : '' }}">
                <td class="text-center">{{ $result->rank > 0 ? $result->rank : '-' }}</td>
                <td>{{ $result->student->nis }}</td>
                <td>{{ $result->student->nama }} {{ !$result->student->is_active ? '(Mengundurkan Diri)' : '' }}</td>
                <td class="text-center">{{ number_format($result->v_score, 4) }}</td>
                <td class="text-center">
                    @if(!$result->student->is_active)
                        Dibatalkan
                    @elseif($result->is_eligible)
                        <span class="eligible">Eligible</span>
                    @else
                        <span class="not-eligible">Tidak Eligible</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 50px; text-align: right;">
        <p>Malang, {{ date('d F Y') }}</p>
        <br><br><br>
        <p><strong>Panitia SNBP SMKN 5 Malang</strong></p>
    </div>
</body>
</html>
