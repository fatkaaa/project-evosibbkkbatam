<!DOCTYPE html>
<html>

<head>
    <title>Laporan Voting</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #2c3e50;
        }

        .stat-card {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 25px;
        }

        th,
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #f2f2f2;
        }

        .category-title {
            margin-top: 25px;
            font-size: 18px;
            color: #e74c3c;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Laporan Voting</h1>
        <p>Dibuat pada: {{ $date }}</p>
    </div>

    <h2>Statistik Global</h2>
    <div class="stat-card"><strong>Total Suara:</strong> {{ $global['totalVotes'] }}</div>
    <div class="stat-card">
        <strong>Suara dari Voters Terdaftar:</strong> {{ $global['votesTerdaftar'] }}
        @if ($global['totalVotes'] > 0)
            ({{ round(($global['votesTerdaftar'] / $global['totalVotes']) * 100, 2) }}%)
        @else
            (0%)
        @endif
    </div>
    <div class="stat-card">
        <strong>Suara dari Voters Umum:</strong> {{ $global['votesUmum'] }}
        @if ($global['totalVotes'] > 0)
            ({{ round(($global['votesUmum'] / $global['totalVotes']) * 100, 2) }}%)
        @else
            (0%)
        @endif
    </div>

    <h2>Detail Per Kategori</h2>
    @foreach ($categories as $categoryName => $data)
        <div class="category-title">{{ $categoryName }}</div>

        <div class="stat-card">
            <strong>Total Suara:</strong> {{ $data['totalVotes'] }}
        </div>
        <div class="stat-card">
            <strong>Suara dari Voters Terdaftar:</strong> {{ $data['votesTerdaftar'] }}
        </div>
        <div class="stat-card">
            <strong>Suara dari Voters Umum:</strong> {{ $data['votesUmum'] }}
        </div>

        @if ($data['totalVotes'] > 0)
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kandidat</th>
                        <th>Total Suara</th>
                        <th>Poin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['candidates'] as $candidate => $info)
                        <tr>
                            <td align="center">{{ $loop->iteration }}</td>
                            <td align="center">{{ $candidate }}</td>
                            <td align="center">{{ $info['votes'] }}</td>
                            @if ($info['avg_score'] > 0)
                                <td align="center">{{ $info['avg_score'] }}</td>
                            @else
                                <td align="center"></td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="stat-card">
                <strong>Tidak Ada Suara Masuk</strong>
            </div>
        @endif
    @endforeach
</body>

</html>
