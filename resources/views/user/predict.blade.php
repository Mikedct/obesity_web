@extends('layout.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">Prediksi Risiko Obesitas</h2>

    @if(session('prediction'))
        <div class="alert alert-info">
            <strong>Hasil Prediksi:</strong> {{ session('prediction') }}
        </div>
    @endif

    <form action="{{ route('predict.store') }}" method="POST" class="card p-4 shadow">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Usia</label>
                <input type="number" name="age" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Tinggi Badan (m)</label>
                <input type="number" step="0.01" name="height" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Berat Badan (kg)</label>
                <input type="number" step="0.1" name="weight" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Frekuensi Konsumsi Sayur (1-3)</label>
                <input type="number" name="fcvc" min="1" max="3" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Jumlah Makan / Hari</label>
                <input type="number" name="ncp" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Frekuensi Aktivitas Fisik (0-3)</label>
                <input type="number" name="faf" min="0" max="3" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Merokok?</label>
                <select name="smoke" class="form-control">
                    <option value="0">Tidak</option>
                    <option value="1">Ya</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Konsumsi Alkohol (0-3)</label>
                <input type="number" name="calc" min="0" max="3" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Transportasi Utama</label>
                <select name="mtrans" class="form-control">
                    <option value="0">Jalan Kaki</option>
                    <option value="1">Motor</option>
                    <option value="2">Mobil</option>
                    <option value="3">Transportasi Umum</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Prediksi</button>
    </form>
</div>
@endsection
