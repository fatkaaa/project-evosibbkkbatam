<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Voting</title>
</head>

<body>
    <h2>Laporan Voting</h2>
    <p>Halo,</p>
    <p>Terlampir laporan voting per {{ $date }}.</p>

    <p>Total Pemilih: <strong>{{ $totalVoters }}</strong></p>
    <p>Sudah Memilih: <strong>{{ $votersWhoVoted }}</strong></p>
    <p>Belum Memilih: <strong>{{ $votersNotVoted }}</strong></p>

    <p>Terima kasih.</p>
</body>

</html>
