<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris Aset</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        h1 {
            font-size: 16px;
            margin: 0;
            text-align: center;
        }

        .sub {
            text-align: center;
            margin: 2px 0 12px;
            color: #555;
        }

        hr {
            border: 0;
            border-top: 2px solid #222;
            margin: 8px 0 12px;
        }

        .summary {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
        }

        .summary td {
            border: 1px solid #999;
            padding: 6px;
            width: 33%;
        }

        h2 {
            font-size: 12px;
            margin: 14px 0 4px;
            background: #eee;
            padding: 4px 6px;
        }

        .broken {
            color: #b00020;
            font-weight: bold;
        }

        .ttd {
            margin-top: 30px;
            width: 100%;
        }

        .ttd td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
    </style>
</head>

<body>
    <h1>LAPORAN INVENTARIS ASET PER RUANGAN</h1>
    <div class="sub">Management Inventaris Barang &mdash; {{ $roomLabel }}</div>
    <hr>

    <table class="summary">
        <tr>
            <td>Total aset<br><strong>{{ $totalAset }}</strong></td>
            <td>Aset rusak<br><strong>{{ $totalRusak }}</strong></td>
            <td>Total nilai aset<br><strong>Rp {{ number_format($totalNilai, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    @forelse ($groups as $code => $items)
    <h2>{{ $code }} - {{ $items->first()->room?->room_name }}</h2>
    <table class="data">
        <thead>
            <tr>
                <th class="c" style="width:5%">No</th>
                <th>Kode Aset</th>
                <th>Nama</th>
                <th>Merek</th>
                <th>Kondisi</th>
                <th class="r">Harga (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $i)
            <tr class="{{ $loop->even ? 'alt' : '' }}">
                <td class="c">{{ $loop->iteration }}</td>
                <td>{{ $i->asset_code }}</td>
                <td>{{ $i->asset?->type?->name }}</td>
                <td>{{ $i->asset?->type?->brand }}</td>
                <td class="{{ strtolower($i->asset?->condition ?? '') === 'broken' ? 'broken' : '' }}">{{ $i->asset?->condition }}</td>
                <td class="r">{{ number_format($i->asset?->type?->price ?? 0, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="5" class="foot">Subtotal ({{ $items->count() }} aset)</td>
                <td class="r foot">{{ number_format($items->sum(fn ($x) => $x->asset?->type?->price ?? 0), 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
    @empty
    <p>Belum ada aset yang tercatat di ruangan.</p>
    @endforelse

    <table class="ttd">
        <tr>
            <td></td>
            <td>Dicetak pada {{ $printedAt }}<br><br><br><br>(______________________)<br>Penanggung jawab</td>
        </tr>
    </table>
</body>

</html>