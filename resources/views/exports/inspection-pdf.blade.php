<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Berita Acara Inspeksi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { color: #0f4c5c; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        th { background: #0f4c5c; color: #fff; }
        .num { text-align: right; }
    </style>
</head>
<body>
    <h2>BERITA ACARA INSPEKSI KEANDALAN BANGUNAN (PP 16/2021)</h2>
    <p>
        <strong>Gedung:</strong> {{ $inspection->building->code }} — {{ $inspection->building->name }}<br>
        <strong>Tanggal:</strong> {{ $inspection->inspection_date->format('d M Y') }} &middot;
        <strong>Siklus:</strong> {{ $inspection->cycle_type->label() }} &middot;
        <strong>Inspektur:</strong> {{ $inspection->inspector->name }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Keselamatan</th>
                <th>Kesehatan</th>
                <th>Kenyamanan</th>
                <th>Kemudahan</th>
                <th>Rata-rata</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $inspection->safety_score }}</td>
                <td>{{ $inspection->health_score }}</td>
                <td>{{ $inspection->comfort_score }}</td>
                <td>{{ $inspection->accessibility_score }}</td>
                <td><strong>{{ $inspection->averageDimensionScore() }}</strong></td>
            </tr>
        </tbody>
    </table>

    <p><strong>Catatan Inspeksi:</strong> {{ $inspection->notes ?: '-' }}</p>

    <h4>Daftar Temuan ({{ $inspection->findings->count() }})</h4>
    <table>
        <thead>
            <tr><th>Temuan</th><th>Dimensi</th><th>Skor Risiko</th><th>P1</th><th class="num">Est. Biaya (Rp)</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse($inspection->findings as $f)
                <tr>
                    <td>{{ $f->title }}</td>
                    <td>{{ $f->dimension->label() }}</td>
                    <td>{{ $f->risk_score }}</td>
                    <td>{{ $f->is_life_safety_p1 ? 'YA' : 'Tidak' }}</td>
                    <td class="num">{{ number_format($f->estimated_cost_rp, 0, ',', '.') }}</td>
                    <td>{{ $f->status->label() }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Tidak ada temuan tercatat.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
