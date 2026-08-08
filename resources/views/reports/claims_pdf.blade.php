<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">

<style>

body{
    font-family: DejaVu Sans, sans-serif;
    font-size:11px;
    color:#222;
}

.header{
    width:100%;
    border-bottom:2px solid #0d6efd;
    padding-bottom:10px;
    margin-bottom:20px;
}

.logo{
    width:90px;
}

.title{
    text-align:center;
    margin-top:-70px;
}

.title h2{
    margin:0;
    font-size:22px;
}

.title h4{
    margin:5px 0;
    font-size:15px;
    color:#0d6efd;
}

.info{
    margin-top:20px;
    margin-bottom:15px;
}

.info table{
    width:100%;
}

.info td{
    padding:3px;
}

table.data{
    width:100%;
    border-collapse:collapse;
}

table.data th{
    background:#0d6efd;
    color:white;
    border:1px solid #000;
    padding:8px;
    font-size:11px;
}

table.data td{
    border:1px solid #000;
    padding:6px;
    font-size:10px;
}

.text-center{
    text-align:center;
}

.text-right{
    text-align:right;
}

.footer{
    position:fixed;
    bottom:-20px;
    left:0;
    right:0;
    text-align:center;
    font-size:10px;
    color:#777;
}

</style>

</head>

<body>

<div class="header">

    <img src="{{ public_path('images/fortuna.png') }}" class="logo">

    <div class="title">

        <h2>DASHBOARD MONITORING KLAIM PROLANIS</h2>

        <h4>FORTUNA LAB</h4>

        <div>
            Your Medical Home
        </div>

    </div>

</div>

<div class="info">

<table>

<tr>

<td width="120"><strong>Periode</strong></td>

<td>: {{ $periode }}</td>

<td width="120"><strong>Tanggal Cetak</strong></td>

<td>: {{ now()->format('d F Y H:i') }}</td>

</tr>

<tr>

<td><strong>Jumlah Data</strong></td>

<td>: {{ $claims->count() }}</td>

<td></td>

<td></td>

</tr>

</table>

</div>

<table class="data">

<thead>

<tr>

<th width="35">No</th>

<th>FKTP</th>

<th>Nama Desa</th>

<th width="70">Lapangan</th>

<th width="70">Terklaim</th>

<th width="70">Gagal</th>

<th width="80">Harga</th>

<th width="90">Fee</th>

</tr>

</thead>

<tbody>

@foreach($claims as $claim)

<tr>

<td class="text-center">
{{ $loop->iteration }}
</td>

<td>
{{ $claim->fktp }}
</td>

<td>
{{ $claim->nama_desa }}
</td>

<td class="text-center">
{{ number_format($claim->jumlah_lapangan) }}
</td>

<td class="text-center">
{{ number_format($claim->jumlah_terklaim) }}
</td>

<td class="text-center">
{{ number_format($claim->gagal_klaim) }}
</td>

<td class="text-right">
Rp {{ number_format($claim->harga,0,',','.') }}
</td>

<td class="text-right">
Rp {{ number_format($claim->fee_terbayar,0,',','.') }}
</td>

</tr>

@endforeach

</tbody>

</table>

<div class="footer">

Dicetak oleh Dashboard Monitoring Klaim Prolanis • Fortuna Lab

</div>

</body>
</html>