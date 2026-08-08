@extends('layouts.app')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            Import Data Klaim Prolanis
        </h5>
    </div>

    <div class="card-body">

        {{-- Pesan Sukses --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {!! session('success') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Pesan Error --}}
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">
                    Tahun Data
                </label>

                <select class="form-select" name="tahun" required>

                    @for($tahun = date('Y') + 1; $tahun >= 2020; $tahun--)

                        <option value="{{ $tahun }}"
                            {{ $tahun == date('Y') ? 'selected' : '' }}>
                            {{ $tahun }}
                        </option>

                    @endfor

                </select>

                <small class="text-muted">
                    Tahun ini akan digabung dengan nama sheet Excel.
                    Contoh: <strong>RINCIAN APRIL</strong> menjadi
                    <strong>April 2026</strong>.
                </small>

            </div>

            <div class="mb-4">

                <label class="form-label fw-bold">
                    File Excel
                </label>

                <input
                    type="file"
                    name="file"
                    class="form-control"
                    accept=".xlsx,.xls"
                    required>

                <small class="text-muted">
                    Upload satu file Excel yang berisi beberapa sheet
                    (PAYMENTLIST, RINCIAN APRIL, MEI, JUNI, dan seterusnya).
                </small>

            </div>

            <button class="btn btn-primary">

                <i class="bi bi-upload"></i>

                Import Data

            </button>

        </form>

    </div>

</div>

@endsection