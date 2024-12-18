@extends('layouts.app')

@section('main')
<div class="page-heading">
    <h3>Dashboard Admin</h3>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="row">
                <div class="col-6 col-lg-6 col-md-6 ">
                    <div class="card">
                        <div class="card-body px-4 py-4-5 mb-3">
                            <div class="row">
                                <div class="col-md-6 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon purple mb-2">
                                        <i class="iconly-boldProfile  bi-people-fill" style="margin-left: 4%;margin-bottom: 5%;"></i>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Pegawai Aktif</h6>
                                    <h6 class="font-extrabold mb-0">{{$total_anggota_aktif}}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-6 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-6 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon red mb-4">
                                        <i class="iconly-boldProfile  bi-people-fill" style="margin-left: 4%;margin-bottom: 5%;"></i>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Pegawai Non-aktif</h6>
                                    <h6 class="font-extrabold mb-0">{{$total_anggota_nonaktif}}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body py-4 px-4">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-xl">
                            <img src="assets/images/faces/1.jpg" alt="Face 1">
                        </div>
                        <div class="ms-3 name">
                            <h5 class="font-bold">John Duck</h5>
                            <h6 class="text-muted mb-0">@johnducky</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    </section>
    <section>
        <div style="min-height: 230px; height: 300px; max-height: 300px; max-width: 100%; width: 100%;">
            <canvas id="myChart" style="min-height: 230px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
        </div>
    </section>
</div>

<script>
    const ctx = document.getElementById('myChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Presentase Anggota'],
            datasets: [{
                    label: 'Total Anggota Non-aktif',
                    data: [<?= $presentase_aktif ?>],
                    borderWidth: 1,
                    backgroundColor: [
                        'rgba(220,53,69,0.6)'
                    ],
                    borderColor: [
                        'rgba(220,53,69,1)'
                    ],
                },
                {
                    label: 'Total Anggota Aktif',
                    data: [<?= $presentase_nonaktif ?>],
                    borderWidth: 1,
                    backgroundColor: [
                        'rgba(40,167,69,0.6)'
                    ],
                    borderColor: [
                        'rgba(40,167,69, 1)',
                    ],
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                // Menampilkan nilai persentase di atas bar
                datalabels: {
                    anchor: 'end',
                    align: 'start',
                    formatter: function(value) {
                        return value + '%'; // Tambahkan simbol "%"
                    },
                    color: 'black', // Warna teks persentase
                    font: {
                        weight: 'bold',
                        size: 14
                    }
                },
                tooltip: {
                    callbacks: {
                        // Mengatur tampilan tooltip dengan %
                        label: function(context) {
                            let label = context.dataset.label || '';
                            let value = context.raw || 0;
                            return `${label}: ${value}%`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value + '%'; // Tambahkan simbol "%" di sumbu y
                        }
                    }
                }
            }
        }

    });
</script>
</div>
@endsection
