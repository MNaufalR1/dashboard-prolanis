@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">
            📋 Data Klaim Prolanis
        </h2>

    </div>

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <span>Data Klaim</span>

            <div>

                <a href="{{ route('export.excel', request()->query()) }}"
                   class="btn btn-success btn-sm">

                    <i class="bi bi-file-earmark-excel"></i>
                    Export Excel

                </a>

                <a href="{{ route('export.pdf', request()->query()) }}"
                   class="btn btn-danger btn-sm">

                    <i class="bi bi-file-earmark-pdf"></i>
                    Export PDF

                </a>

            </div>

        </div>

        <div class="card-body">

            <form method="GET" action="{{ route('claims.index') }}">

                <div class="row g-3 mb-4">

                    <div class="col-md-3">

                        <select name="periode" class="form-select">

                            <option value="">Semua Periode</option>

                            @foreach($periodeList as $periode)

                                <option
                                    value="{{ $periode }}"
                                    {{ request('periode') == $periode ? 'selected' : '' }}>

                                    {{ $periode }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-3">

                        <select name="fktp" class="form-select">

                            <option value="">Semua FKTP</option>

                            @foreach($fktps as $fktp)

                                <option
                                    value="{{ $fktp }}"
                                    {{ request('fktp') == $fktp ? 'selected' : '' }}>

                                    {{ $fktp }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-4">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="🔍 Cari Nama Desa..."
                            value="{{ request('search') }}">

                    </div>

                    <div class="col-md-2 d-grid">

                        <button class="btn btn-primary">

                            Cari Data

                        </button>

                    </div>

                </div>

            </form>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-primary">

                        <tr>

                            <th width="60">No</th>
                            <th>FKTP</th>
                            <th>Nama Desa</th>
                            <th class="text-center">Lapangan</th>
                            <th class="text-center">Terklaim</th>
                            <th class="text-center">Gagal</th>
                            <th>Harga</th>
                            <th>Fee Terbayar</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($claims as $claim)

                        <tr>

                            <td>{{ $claims->firstItem() + $loop->index }}</td>

                            <td>{{ $claim->fktp }}</td>

                            <td>{{ $claim->nama_desa }}</td>

                            <td class="text-center">
                                {{ number_format($claim->jumlah_lapangan) }}
                            </td>

                            <td class="text-center">
                                {{ number_format($claim->jumlah_terklaim) }}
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

                            <td>
                                Rp {{ number_format($claim->harga,0,',','.') }}
                            </td>

                            <td>
                                Rp {{ number_format($claim->fee_terbayar,0,',','.') }}
                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="8" class="text-center">

                                Tidak ada data.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $claims->links() }}

            </div>

        </div>

    </div>

</div>

@endsection