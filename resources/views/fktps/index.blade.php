@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                <i class="bi bi-hospital"></i> Data FKTP
            </h2>

            <p class="text-muted mb-0">
                Ringkasan performa setiap FKTP berdasarkan data klaim.
            </p>

        </div>

    </div>

    <div class="card">

        <div class="card-header bg-primary text-white">
            <i class="bi bi-search"></i>
            Filter Data FKTP
        </div>

        <div class="card-body">

            <form method="GET" action="{{ route('fktps.index') }}">

                <div class="row g-3">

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

                    <div class="col-md-7">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama FKTP..."
                            value="{{ request('search') }}">

                    </div>

                    <div class="col-md-2 d-grid">

                        <button class="btn btn-primary">

                            <i class="bi bi-search"></i>

                            Cari

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <div class="card mt-4">

        <div class="card-header bg-success text-white">

            <i class="bi bi-table"></i>

            Ringkasan Data FKTP

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-primary">

                        <tr>

                            <th>No</th>
                            <th>Nama FKTP</th>
                            <th class="text-center">Desa</th>
                            <th class="text-center">Klaim</th>
                            <th class="text-center">Gagal</th>
                            <th class="text-end">Fee Terbayar</th>
                            <th class="text-center">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                    @forelse($fktps as $item)


                        <tr>

                            <td>{{ $fktps->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>{{ $item->fktp }}</strong>
                            </td>

                            <td class="text-center">
                                <span class="badge bg-info">
                                    {{ $item->total_desa }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="badge bg-success">
                                    {{ number_format($item->total_klaim) }}
                                </span>
                            </td>

                            <td class="text-center">

                                @if($item->total_gagal > 0)

                                    <span class="badge bg-danger">
                                        {{ number_format($item->total_gagal) }}
                                    </span>

                                @else

                                    <span class="badge bg-success">
                                        0
                                    </span>

                                @endif

                            </td>

                            <td class="text-end">
                                <strong>
                                    Rp {{ number_format($item->total_fee,0,',','.') }}
                                </strong>
                            </td>

                            <td class="text-center">

                                <a href="{{ route('fktps.show', ['fktp' => urlencode($item->fktp), 'periode' => request('periode')]) }}"
                                   class="btn btn-sm btn-primary">

                                    <i class="bi bi-eye-fill"></i>

                                    Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center text-muted">

                                Tidak ada data FKTP.

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $fktps->links() }}

            </div>

        </div>

    </div>

</div>

@endsection