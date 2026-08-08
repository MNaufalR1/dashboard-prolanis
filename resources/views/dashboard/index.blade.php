@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">📊 Dashboard Monitoring Klaim Prolanis</h2>
            <p class="text-muted mb-0">
                Ringkasan data monitoring klaim BPJS Kesehatan.
            </p>
        </div>

        <form method="GET">
            <select name="periode" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Periode</option>

                @foreach($daftarPeriode as $item)
                    <option value="{{ $item }}" {{ $periode == $item ? 'selected' : '' }}>
                        {{ $item }}
                    </option>
                @endforeach
            </select>
        </form>

    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6>Total Import</h6>
                    <h2>{{ $totalImport }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Total Klaim</h6>
                    <h2>{{ number_format($totalKlaim) }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Total FKTP</h6>
                    <h2>{{ $totalFKTP }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h6>Total Desa</h6>
                    <h2>{{ $totalDesa }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6>Gagal Klaim</h6>
                    <h2>{{ number_format($totalGagal) }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-dark text-white">
                <div class="card-body">
                    <h6>Total Fee Terbayar</h6>
                    <h2>Rp {{ number_format($totalFee,0,',','.') }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="row mt-4">

        <div class="col-lg-8">

            <div class="card">

                <div class="card-header">
                    📈 Total Klaim per FKTP
                </div>

                <div class="card-body">

                    <canvas id="chartFKTP"></canvas>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card">

                <div class="card-header">
                    📋 Riwayat Import
                </div>

                <div class="card-body">

                    <table class="table table-sm">

                        <thead>

                            <tr>

                                <th>Periode</th>
                                <th>Jumlah Data</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($riwayatImport as $item)

                                <tr>

                                    <td>

                                        {{ $item->periode }}

                                    </td>

                                    <td>

                                        {{ number_format($item->jumlah_data) }}

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="2" class="text-center text-muted">

                                        Belum ada data import

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

const ctx = document.getElementById('chartFKTP');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [

            @foreach($grafikFKTP as $item)

                "{{ $item->fktp }}",

            @endforeach

        ],

        datasets: [{

            label: 'Jumlah Klaim',

            data: [

                @foreach($grafikFKTP as $item)

                    {{ $item->total }},

                @endforeach

            ],

            backgroundColor: '#0d6efd',

            borderRadius: 8

        }]

    },

    options: {

        responsive: true,

        plugins: {

            legend: {

                display: false

            }

        },

        scales: {

            y: {

                beginAtZero: true

            }

        }

    }

});

</script>

@endsection