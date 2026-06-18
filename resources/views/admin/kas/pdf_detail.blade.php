<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Kas - {{ $kas->nama ?? 'Kas' }}</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size:12px; }
    table { width:100%; border-collapse:collapse; margin-top:12px; }
    th, td { border:1px solid #000; padding:6px; text-align:left; }
    th { background:#f2f2f2; }
    .right { text-align:right; }
  </style>
</head>
<body>
  <h2 style="text-align:center;">LAPORAN KAS</h2>
  <h3>{{ $kas->nama ?? '-' }}</h3>

  <p>
    Periode: {{ $kas->periode_mulai }} s/d {{ $kas->periode_selesai }}<br>
    Jumlah per anggota: Rp {{ number_format($kas->jumlah,0,',','.') }}
  </p>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Anggota</th>
        <th>Jumlah</th>
        <th>Status</th>
        <th>Tanggal Bayar</th>
      </tr>
    </thead>
    <tbody>
      @foreach($kas->pembayaran as $i => $p)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ $p->user->name ?? '-' }}</td>
          <td class="right">Rp {{ number_format($p->jumlah,0,',','.') }}</td>
          <td>{{ strtoupper($p->status) }}</td>
          <td>{{ $p->updated_at ? $p->updated_at->format('Y-m-d H:i') : '-' }}</td>
        </tr>
      @endforeach
      <tr>
        <td colspan="2" class="right"><strong>Total Tagihan</strong></td>
        <td class="right"><strong>Rp {{ number_format($totalTagihan,0,',','.') }}</strong></td>
        <td colspan="2"></td>
      </tr>
      <tr>
        <td colspan="2" class="right"><strong>Total Lunas</strong></td>
        <td class="right"><strong>Rp {{ number_format($totalLunas,0,',','.') }}</strong></td>
        <td colspan="2"></td>
      </tr>
    </tbody>
  </table>

  <p style="margin-top:20px; font-size:11px;">Dicetak pada: {{ now()->format('Y-m-d H:i') }}</p>
</body>
</html>
