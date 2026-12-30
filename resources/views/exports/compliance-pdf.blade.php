<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Kepatuhan SIM-PESANTREN-RBM</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { margin-bottom: 4px; color: #0f4c5c; }
        .meta { color: #555; margin-bottom: 14px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        th { background: #0f4c5c; color: #fff; }
        .num { text-align: right; }
        .summary { margin-bottom: 12px; padding: 8px; background: #f4f6f9; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <h2>LAPORAN REKAP KEPATUHAN PEMELIHARAAN &amp; SANITASI PESANTREN</h2>
    <div class="meta">
        Profil Standar Aktif: <strong>{{ $summary['active_standard']->name }}</strong> &middot;
        Tanggal Cetak: {{ now()->format('d M Y H:i') }}
    </div>

    <div class="summary">
        <strong>Ringkasan Portofolio ({{ $summary['total_santri'] }} Santri):</strong>
        Weighted FCI = <strong>{{ number_format($summary['portfolio_fci']['portfolio_fci_pct'], 2) }}%</strong>
        ({{ $summary['portfolio_fci']['effective_risk_level']->label() }}) &middot;
        Total DM = Rp {{ number_format($summary['portfolio_fci']['total_dm_rp'], 0, ',', '.') }} /
        CRV = Rp {{ number_format($summary['portfolio_fci']['total_crv_rp'], 0, ',', '.') }} &middot;
        Toilet Aktif = {{ $summary['portfolio_sanitation']['total_active_toilets'] }}/{{ $summary['portfolio_sanitation']['total_toilets'] }}
        (Wajib {{ $summary['portfolio_sanitation']['total_required_toilets'] }}) &middot;
        Air = {{ number_format($summary['portfolio_water']['pct_ideal'], 1) }}% dari Ideal SNI &middot;
        Skabies 30h = {{ $summary['total_scabies_30d'] }} ({{ $summary['portfolio_scabies_rate_pct'] }}%)
    </div>

    <table>
        <thead>
            <tr>
                <th>Asrama</th>
                <th class="num">Santri</th>
                <th class="num">CRV (Rp)</th>
                <th class="num">DM (Rp)</th>
                <th class="num">FCI (%)</th>
                <th>Risiko Efektif</th>
                <th class="num">Toilet Aktif/Wajib</th>
                <th class="num">Air (% Ideal)</th>
                <th class="num">Vent (%)</th>
                <th class="num">Skabies 30h</th>
                <th class="num">Indeks Risiko</th>
            </tr>
        </thead>
        <tbody>
            @foreach($summary['buildings'] as $row)
                @php($b = $row['building'])
                <tr>
                    <td>{{ $b->code }} - {{ $b->name }}</td>
                    <td class="num">{{ $b->total_santri }}</td>
                    <td class="num">{{ number_format($row['fci']['crv_rp'], 0, ',', '.') }}</td>
                    <td class="num">{{ number_format($row['fci']['dm_rp'], 0, ',', '.') }}</td>
                    <td class="num">{{ number_format($row['fci']['fci_pct'], 2) }}%</td>
                    <td>{{ $row['effective_risk_level']->label() }}</td>
                    <td class="num">{{ $row['sanitation']['active_toilets'] }} / {{ $row['sanitation']['required_toilets'] }}</td>
                    <td class="num">{{ number_format($row['water']['pct_ideal'], 1) }}%</td>
                    <td class="num">{{ $row['room_health']['ventilation_pct'] }}%</td>
                    <td class="num">{{ $row['room_health']['scabies_count_30d'] }}</td>
                    <td class="num">{{ number_format($row['composite_risk_index'], 1) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
