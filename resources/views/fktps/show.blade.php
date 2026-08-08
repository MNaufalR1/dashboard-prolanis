@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">
                <i class="bi bi-hospital-fill"></i>
                Detail FKTP
            </h2>

            <p class="text-muted mb-0">
                Detail data klaim untuk <strong>{{ $fktp }}</strong>
            </p>

        </div>

        <a href="{{ route('fktps.index', ['periode' => request('periode')]) }}"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>
            Kembali

        </a>

    </div>


    <div class="row g-4 mb-4">

        <div class="col-md-3">

            <div class="card bg-primary text-white">

                <div class="card-body">

                    <h6>Total Desa</h6>

                    <h2>{{ $summary->total_desa }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card bg-success text-white">

                <div class="card-body">

                    <h6>Total Klaim</h6>

                    <h2>{{ number_format($summary->total_klaim) }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card bg-danger text-white">

                <div class="card-body">

                    <h6>Gagal Klaim</h6>

                    <h2>{{ number_format($summary->total_gagal) }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card bg-dark text-white">

                <div class="card-body">

                    <h6>Total Fee</h6>

                    <h2>
                        Rp {{ number_format($summary->total_fee,0,',','.') }}
                    </h2>

                </div>

            </div>

        </div>

    </div>


    {{-- FILTER PERIODE --}}
    <div class="card mb-4">

        <div class="card-body">

            <form method="GET">

                <div class="row">

                    <div class="col-md-4">

                        <select
                            name="periode"
                            class="form-select"
                            onchange="this.form.submit()">

                            <option value="">Semua Periode</option>

                            @foreach($periodeList as $item)

                                <option
                                    value="{{ $item }}"
                                    {{ request('periode') == $item ? 'selected' : '' }}>

                                    {{ $item }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <div class="card">

        <div class="card-header bg-success text-white">

            <i class="bi bi-table"></i>

            Detail Klaim Per Desa

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-primary">

                        <tr>

                            <th>No</th>
                            <th>Nama Desa</th>
                            <th class="text-center">Jumlah Lapangan</th>
                            <th class="text-center">Jumlah Klaim</th>
                            <th class="text-center">Gagal Klaim</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Fee Terbayar</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($claims as $claim)

                        <tr>

                            <td>
                                {{ $claims->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $claim->nama_desa }}</strong>
                            </td>

                            <td class="text-center">
                                {{ number_format($claim->jumlah_lapangan) }}
                            </td>

                            <td class="text-center">

                                <span class="badge bg-success">

                                    {{ number_format($claim->jumlah_terklaim) }}

                                </span>

                            </td>

                            <td class="text-center">

                                @if($claim->gagal_klaim > 0)

                                    <span class="badge bg-danger">

                                        {{ number_format($claim->gagal_klaim) }}

                                    </span>

                                @else

                                    <span class="badge bg-success">

                                        0

                                    </span>

                                @endif

                            </td>

                            <td class="text-end">

                                Rp {{ number_format($claim->harga,0,',','.') }}

                            </td>

                            <td class="text-end">

                                <strong>

                                    Rp {{ number_format($claim->fee_terbayar,0,',','.') }}

                                </strong>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="7" class="text-center text-muted">

                                Tidak ada data.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $claims->withQueryString()->links() }}

            </div>

        </div>

    </div>

</div>

@endsection