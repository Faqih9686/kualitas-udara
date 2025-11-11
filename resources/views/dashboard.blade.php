@extends('Layout.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Dashboard Kualitas Udara Dalam Ruangan</h2>

    {{-- Statistik --}}
    <div class="row mb-4">
        <div class="col">
            <div class="card p-3">
                <h5>PM2.5 Saat Ini</h5>
                <p>{{ $latest ? $latest->pm2_5 . ' µg/m³' : 'Belum ada data' }}</p>
            </div>
        </div>
        <div class="col">
            <div class="card p-3">
                <h5>Rata-rata PM2.5</h5>
                <p>{{ number_format($stats['avg_pm25'], 2) }} µg/m³</p>
            </div>
        </div>
        <div class="col">
            <div class="card p-3">
                <h5>PM2.5 Tertinggi</h5>
                <p>{{ $stats['max_pm25'] }} µg/m³</p>
            </div>
        </div>
        <div class="col">
            <div class="card p-3">
                <h5>PM2.5 Terendah</h5>
                <p>{{ $stats['min_pm25'] }} µg/m³</p>
            </div>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="mb-5">
        <canvas id="sensorChart" height="100"></canvas>
    </div>

    {{-- Tabel --}}
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Waktu</th>
                <th>PM1.0 (µg/m³)</th>
                <th>PM2.5 (µg/m³)</th>
                <th>PM10 (µg/m³)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row->waktu }}</td>
                    <td>{{ $row->pm1_0 }}</td>
                    <td>{{ $row->pm2_5 }}</td>
                    <td>{{ $row->pm10 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if ($data->count() > 0)
    {{-- Grafik --}}
    <div class="mb-5">
        <canvas id="sensorChart" height="100"></canvas>
    </div>

{{-- Script Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('sensorChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($data->pluck('waktu')) !!},
            datasets: [
                {
                    label: 'PM1.0',
                    data: {!! json_encode($data->pluck('pm1_0')) !!},
                    borderColor: 'blue',
                    fill: false
                },
                {
                    label: 'PM2.5',
                    data: {!! json_encode($data->pluck('pm2_5')) !!},
                    borderColor: 'green',
                    fill: false
                },
                {
                    label: 'PM10',
                    data: {!! json_encode($data->pluck('pm10')) !!},
                    borderColor: 'red',
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                x: { title: { display: true, text: 'Waktu' }},
                y: { title: { display: true, text: 'Nilai µg/m³' }}
            }
        }
    });
</script>
@else
    <p class="alert alert-warning">Belum ada data untuk grafik.</p>
@endif
@endsection
