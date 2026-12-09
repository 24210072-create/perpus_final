<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h2 { text-align: center; margin-bottom: 4px; }
        .center { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 4px; }
        th { background: #eeeeee; }
    </style>
</head>
<body>
    <h2>Laporan Peminjaman Buku</h2>
    <p class="center">
        Periode:
        {{ $from ? \Carbon\Carbon::parse($from)->format('d/m/Y') : 'awal' }}
        s/d
        {{ $to ? \Carbon\Carbon::parse($to)->format('d/m/Y') : 'sekarang' }}
        &nbsp;|&nbsp; Dicetak: {{ now()->format('d/m/Y H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Anggota</th>
                <th>NIM</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Tgl Kembali</th>
                <th>Denda</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $loan->member->name }}</td>
                    <td>{{ $loan->member->nim }}</td>
                    <td>{{ $loan->book->title }}</td>
                    <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                    <td>{{ $loan->due_date->format('d/m/Y') }}</td>
                    <td>{{ $loan->returned_date ? $loan->returned_date->format('d/m/Y') : '-' }}</td>
                    <td>Rp {{ number_format($loan->fine, 0, ',', '.') }}</td>
                    <td>{{ $loan->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">Tidak ada data peminjaman pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>
        Total peminjaman: <strong>{{ $loans->count() }}</strong> &nbsp;|&nbsp;
        Total denda: <strong>Rp {{ number_format($loans->sum('fine'), 0, ',', '.') }}</strong>
    </p>
</body>
</html>
