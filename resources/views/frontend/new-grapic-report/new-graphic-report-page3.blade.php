@extends('frontend.layouts.master')
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="{{ static_asset('frontend/css/jsdelivr.bootstrap.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template3-all.min.css') }}">
<link rel="stylesheet" href="{{ static_asset('frontend/css/greport2-style.css') }}?v={{ time() }}">

@section('content')
<div class="row">
  <div class="col-2">
    @include('frontend.profile.new-sidebar')
  </div>
  <div class="col-10">
    <div class="main-container">
      <h3>Focus % for {{ $monthYear }}</h3>

      @if(empty($focusData))
        <p class="text-muted mt-4">{{ $message ?? 'No data found for this month.' }}</p>
      @else
      <div class="chart-legend-row">
        <figure class="highcharts-figure">
          <div id="container"></div>
        </figure>

        <div class="legend-group">
          <div class="legend-btn legend-study">Study</div>
          <div class="legend-btn legend-sports">Sports</div>
          <div class="legend-btn legend-extra">Extra activities</div>
          <div class="legend-btn legend-lang">Languages</div>
          <div class="legend-btn legend-other">Other</div>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
@endsection

<script src="https://code.highcharts.com/highcharts.js"></script>

@push('js')
<script src="https://code.highcharts.com/highcharts.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  // Use [] as PHP fallback ({} caused PHP parse error)
  const focusData = @json($focusData ?? []);

  const getVal = key => {
    const v = focusData.hasOwnProperty ? focusData[key] : (focusData[key] ?? focusData[key]); 
    return (typeof v === 'number' && !isNaN(v)) ? v : 0;
  };

  const chartData = [
    { name: 'Study', y: getVal('Study'), color: '#6f4c97' },
    { name: 'Sports', y: getVal('Sports'), color: '#356fb0' },
    { name: 'Extra activities', y: getVal('Extra activities'), color: '#4f782e' },
    { name: 'Languages', y: getVal('Languages'), color: '#e87a23' },
    { name: 'Other', y: getVal('Other'), color: '#b53f3c' }
  ];

  Highcharts.chart('container', {
  chart: {
    type: 'pie',
    zooming: { type: 'xy' },
    panning: { enabled: true, type: 'xy' },
    panKey: 'shift',
    backgroundColor: '#ececec'
  },
  title: { text: null },
  tooltip: { valueSuffix: '%' },
  plotOptions: {
    pie: {
      allowPointSelect: true,
      cursor: 'pointer',
      dataLabels: [
        {
          enabled: true,
          distance: 20,
          style: { fontSize: '15px', fontWeight: 'bold' },
          connectorWidth: 2.5, // 🔹 makes the line thicker
          connectorColor: '#333', // 🔹 dark grey connector
          connectorPadding: 5 // optional: gives a bit more spacing
        },
        {
          enabled: true,
          distance: -40,
          format: '{point.percentage:.1f}%',
          style: { fontSize: '1.2em', textOutline: 'none', opacity: 0.8 },
          filter: { operator: '>', property: 'percentage', value: 5 }
        }
      ]
    }
  },
  series: [{
    name: 'Percentage',
    colorByPoint: false,
    data: chartData
  }],
  credits: { enabled: false }
});
});
</script>
@endpush
