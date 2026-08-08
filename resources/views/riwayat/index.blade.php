@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">

                <i class="bi bi-clock-history"></i>

                Riwayat Import Data

            </h2>

            <p class="text-muted mb-0">

                Daftar seluruh aktivitas import data klaim.

            </p>

        </div>

    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">

            <i class="bi bi-table"></i>

            Data Riwayat Import

        </div>

        <div class="card-body">

            @if($imports->count())

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead>

                        <tr>

                            <th width="70">No</th>
                            <th>Nama File</th>
                            <th>Total Data</th>
                            <th>Tanggal Import</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($imports as $import)

                        <tr>

                            <td>

                                {{ $loop->iteration + ($imports->currentPage()-1)*$imports->perPage() }}

                            </td>

                            <td>

                                <i class="bi bi-file-earmark-excel-fill text-success"></i>

                                {{ $import->nama_file }}

                            </td>

                            <td>

                                <span class="badge bg-primary">

                                    {{ number_format($import->jumlah_data) }}

                                    Data

                                </span>

                            </td>

                            <td>

                                {{ \Carbon\Carbon::parse($import->tanggal_import)->format('d M Y H:i') }}

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $imports->links() }}

            </div>

            @else

            <div class="text-center py-5">

                <i class="bi bi-inbox display-1 text-secondary"></i>

                <h4 class="mt-3">

                    Belum Ada Riwayat Import

                </h4>

                <p class="text-muted">

                    Silakan lakukan import Excel terlebih dahulu.

                </p>

            </div>

            @endif

        </div>

    </div>

</div>

@endsection