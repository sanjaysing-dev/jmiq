@extends('frontend.layouts.master')

@section('title', 'My Monthly Achievements')

@section('content')

<style>
.highcharts-figure {
    width: 100%;
    display: flex;
    justify-content: center;
    margin: 0;
    padding: 0;
    gap: 30px;
    align-items: center;
    flex-wrap: wrap;
}

.chart-legend-row {
    display: flex;
    align-items: flex-start;
    gap: 30px;
    flex-wrap: wrap;
}

.legend-group {
    display: flex;
    flex-direction: column;
    gap: 10px;
    min-width: 180px;
}

.legend-btn {
    padding: 10px 14px;
    border-radius: 8px;
    background: #f8f9fa;
    font-size: 15px;
    font-weight: 700;
    width: fit-content;
    box-shadow: 0 1px 2px rgba(0,0,0,0.04);
}

.legend-correct  { border-left: 8px solid #6f4c97; }
.legend-incorrect { border-left: 8px solid #b53f3c; }
.legend-notans { border-left: 8px solid #e0a800; }

.chart-container {
    width: 100%;
    display: flex;
    justify-content: center;
}
@media (min-width: 992px) {
    .chart-box {
        width: 560px;
        height: 460px;
    }
}
@media (max-width: 991px) {
    .chart-box {
        width: 90%;
        height: 380px;
    }
}

.card .card-header { padding: .5rem 1rem; }
.no-data {
    text-align: center;
    padding: 30px 0;
    color: #6c757d;
    font-weight: 600;
}
</style>


<div class="row">
    <div class="col-2">
        @include('frontend.profile.new-sidebar')
    </div>

    <div class="col-10 p-5">
        @if(empty($test))
            <div class="card my-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0 text-white">Section Results</h5>
                </div>
                <div class="card-body">
                    <div class="no-data">
                        {{ $message ?? 'No test available.' }}
                    </div>
                </div>
            </div>
        @else
            @foreach($test->sections as $section)
                <div class="card my-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0 text-white">Section Results</h5>
                    </div>

                    <div class="card-body">
                        @if(!empty($focusData) && isset($focusData['section_id']) && $section->id == $focusData['section_id'])
                            @if(($focusData['total'] ?? 0) > 0)
                                <h6 class="mb-3">{{ $focusData['section_title'] ?? '' }}</h6>

                                <div class="chart-legend-row">
                                    <figure class="highcharts-figure">
                                        <div class="chart-container">
                                            <div id="container-section-{{ $section->id }}" class="chart-box"></div>
                                        </div>

                                        <div class="legend-group">
                                            <div class="legend-btn legend-correct">Correct: {{ $focusData['counts']['Correct'] ?? 0 }}</div>
                                            <div class="legend-btn legend-incorrect">Incorrect: {{ $focusData['counts']['Incorrect'] ?? 0 }}</div>
                                            <div class="legend-btn legend-notans">Not Answered: {{ $focusData['counts']['Not Answered'] ?? 0 }}</div>
                                            <div class="mt-3 text-muted">Total: {{ $focusData['total'] ?? 0 }}</div>
                                        </div>
                                    </figure>
                                </div>
                            @else
                                <div class="no-data">
                                    {{ $message ?? 'No data found for this section.' }}
                                </div>
                            @endif
                        @else
                            <div class="no-data">
                                {{ $message ?? 'No data found for this section.' }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection

@push('js')
<script src="https://code.highcharts.com/highcharts.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const focusData = @json($focusData ?? null);

    if (!focusData || (focusData.total ?? 0) === 0) return;

    const containerId = 'container-section-' + focusData.section_id;
    const container = document.getElementById(containerId);
    if (!container) return;

    const chartData = [
        {
            name: 'Correct',
            y: (focusData.percent?.Correct ?? 0),
            raw: (focusData.counts?.Correct ?? 0),
            color: '#6f4c97'
        },
        {
            name: 'Incorrect',
            y: (focusData.percent?.Incorrect ?? 0),
            raw: (focusData.counts?.Incorrect ?? 0),
            color: '#b53f3c'
        },
        {
            name: 'Not Answered',
            y: (focusData.percent?.['Not Answered'] ?? 0),
            raw: (focusData.counts?.['Not Answered'] ?? 0),
            color: '#e0a800'
        }
    ];

    Highcharts.chart(containerId, {
        chart: {
            type: 'pie',
            backgroundColor: '#ffffff',
            spacing: [20, 20, 20, 20]
        },
        title: { text: null },
        tooltip: {
            useHTML: true,
            formatter: function () {
                const pct = (this.point.y ?? 0).toFixed(1);
                const count = this.point.raw ?? 0;
                return `<strong>${this.point.name}</strong><br/>${pct}% — ${count} item${count !== 1 ? 's' : ''}`;
            }
        },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                depth: 35,
                dataLabels: {
                    enabled: true,
                    format: '{point.name}: {point.y:.1f}%',
                    style: {
                        fontSize: '16px',
                        fontWeight: '700',
                        textOutline: 'none'
                    }
                },
                showInLegend: false,
                center: ['50%', '50%'],
                size: '100%'
            }
        },
        series: [{
            name: 'Percentage',
            colorByPoint: false,
            data: chartData
        }],
        credits: { enabled: false },
        responsive: {
            rules: [{
                condition: { maxWidth: 600 },
                chartOptions: {
                    plotOptions: {
                        pie: { dataLabels: { style: { fontSize: '13px' } } }
                    }
                }
            }]
        }
    });
});
</script>
@endpush
