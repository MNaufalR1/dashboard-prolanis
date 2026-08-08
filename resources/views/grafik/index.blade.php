@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="mb-4">

        <h2 class="fw-bold">
            <i class="bi bi-bar-chart-fill"></i>
            Grafik Monitoring Klaim
        </h2>

        <p class="text-muted">
            Visualisasi data klaim Prolanis berdasarkan FKTP.
        </p>

    </div>

    <div class="row">

        <div class="col-lg-12 mb-4">

            <div class="card">

                <div class="card-header bg-primary text-white">

                    <i class="bi bi-bar-chart"></i>

                    Total Klaim per FKTP

                </div>

                <div class="card-body">

                    <canvas id="klaimChart" height="90"></canvas>

                </div>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="card">

                <div class="card-header bg-success text-white">

                    <i class="bi bi-pie-chart-fill"></i>

                    Berhasil vs Gagal Klaim

                </div>

                <div class="card-body">

                    <canvas id="pieChart"></canvas>

                </div>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="card">

                <div class="card-header bg-warning text-dark">

                    <i class="bi bi-pie-chart"></i>

                    Fee Terbayar per FKTP

                </div>

                <div class="card-body">

                    <canvas id="feeChart"></canvas>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

const klaimCtx = document.getElementById('klaimChart');

new Chart(klaimCtx,{

    type:'bar',

    data:{

        labels:[
            @foreach($klaimPerFKTP as $item)
                "{{ $item->fktp }}",
            @endforeach
        ],

        datasets:[{

            label:'Jumlah Klaim',

            data:[
                @foreach($klaimPerFKTP as $item)
                    {{ $item->total }},
                @endforeach
            ],

            backgroundColor:[
                '#0d6efd',
                '#198754',
                '#ffc107',
                '#dc3545',
                '#6610f2',
                '#20c997',
                '#fd7e14',
                '#6f42c1',
                '#0dcaf0',
                '#6c757d',
                '#198754',
                '#0d6efd'
            ]

        }]

    },

    options:{

        responsive:true,

        plugins:{
            legend:{
                display:false
            }
        }

    }

});

const pieCtx=document.getElementById('pieChart');

new Chart(pieCtx,{

    type:'pie',

    data:{

        labels:['Berhasil','Gagal'],

        datasets:[{

            data:[
                {{ $berhasil }},
                {{ $gagal }}
            ],

            backgroundColor:[
                '#198754',
                '#dc3545'
            ]

        }]

    }

});

const feeCtx=document.getElementById('feeChart');

new Chart(feeCtx,{

    type:'doughnut',

    data:{

        labels:[
            @foreach($feePerFKTP as $item)
                "{{ $item->fktp }}",
            @endforeach
        ],

        datasets:[{

            data:[
                @foreach($feePerFKTP as $item)
                    {{ $item->total_fee }},
                @endforeach
            ],

            backgroundColor:[
                '#0d6efd',
                '#198754',
                '#ffc107',
                '#dc3545',
                '#6610f2',
                '#20c997',
                '#fd7e14',
                '#6f42c1',
                '#0dcaf0',
                '#6c757d',
                '#198754',
                '#0d6efd'
            ]

        }]

    }

});

</script>

@endsection