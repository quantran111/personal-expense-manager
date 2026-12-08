@extends('layouts.app')

@section('title', 'Thống kê Chi tiêu')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Thống kê theo Danh mục</h5>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" width="400" height="300"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Thống kê theo Tháng</h5>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" width="400" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-table me-2"></i>Chi tiết Thống kê</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Danh mục</th>
                                <th>Tổng tiền</th>
                                <th>Tỷ lệ</th>
                                <th>Màu sắc</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalAll = $categoryStats->sum('total');
                            @endphp
                            @foreach($categoryStats as $stat)
                            <tr>
                                <td>
                                    <span class="badge" style="background-color: {{ $stat->color }}">
                                        {{ $stat->name }}
                                    </span>
                                </td>
                                <td><strong>{{ number_format($stat->total) }} VND</strong></td>
                                <td>
                                    @if($totalAll > 0)
                                        {{ round(($stat->total / $totalAll) * 100, 1) }}%
                                    @else
                                        0%
                                    @endif
                                </td>
                                <td>
                                    <div style="width: 20px; height: 20px; background-color: {{ $stat->color }}; border-radius: 3px;"></div>
                                </td>
                            </tr>
                            @endforeach
                            @if($totalAll > 0)
                            <tr class="table-primary">
                                <td><strong>Tổng cộng</strong></td>
                                <td><strong>{{ number_format($totalAll) }} VND</strong></td>
                                <td><strong>100%</strong></td>
                                <td></td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Biểu đồ danh mục (Pie Chart)
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryChart = new Chart(categoryCtx, {
        type: 'pie',
        data: {
            labels: {!! json_encode($categoryStats->pluck('name')) !!},
            datasets: [{
                data: {!! json_encode($categoryStats->pluck('total')) !!},
                backgroundColor: {!! json_encode($categoryStats->pluck('color')) !!},
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: 'var(--text-color)'
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            let value = context.raw || 0;
                            let total = context.dataset.data.reduce((a, b) => a + b, 0);
                            let percentage = Math.round((value / total) * 100);
                            return `${label}: ${value.toLocaleString()} VND (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });

    // Biểu đồ theo tháng (Bar Chart)
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    const monthlyChart = new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($monthlyStats->map(function($item) {
                return 'T' . $item->month . '/' . $item->year;
            })) !!},
            datasets: [{
                label: 'Tổng chi tiêu (VND)',
                data: {!! json_encode($monthlyStats->pluck('total')) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: 'var(--text-color)',
                        callback: function(value) {
                            return value.toLocaleString() + ' VND';
                        }
                    },
                    grid: {
                        color: 'var(--border-color)'
                    }
                },
                x: {
                    ticks: {
                        color: 'var(--text-color)'
                    },
                    grid: {
                        color: 'var(--border-color)'
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: 'var(--text-color)'
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Tổng chi: ${context.raw.toLocaleString()} VND`;
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
