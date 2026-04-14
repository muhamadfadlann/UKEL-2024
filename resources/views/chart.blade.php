@extends('templates.app')
@section('content')
<script src="https://cdn.jsdelivr.net/npm/echarts@5"></script>

<div style="font-family: Arial, sans-serif; padding: 2rem 1.5rem;">

  {{-- Label judul kecil --}}
  <p style="font-size: 13px; color: #888; margin: 0 0 1.5rem; letter-spacing: 0.05em; text-transform: uppercase; font-weight: 500;">
    Grafik report dan response
  </p>

  {{-- Metric cards --}}
  <div style="display: flex; gap: 12px; margin-bottom: 2rem;">
    <div style="background: #f8f9fa; border-radius: 8px; padding: 1rem; flex: 1;">
      <p style="font-size: 12px; color: #888; margin: 0 0 4px;">Report count</p>
      <p style="font-size: 24px; font-weight: 500; color: #1a1a1a; margin: 0;">{{ $report_count }}</p>
    </div>
    <div style="background: #f8f9fa; border-radius: 8px; padding: 1rem; flex: 1;">
      <p style="font-size: 12px; color: #888; margin: 0 0 4px;">Response count</p>
      <p style="font-size: 24px; font-weight: 500; color: #1a1a1a; margin: 0;">{{ $response_count }}</p>
    </div>
  </div>

  {{-- Chart --}}
  <div id="bars_basic" style="width: 100%; height: 320px;"></div>

  {{-- Legend --}}
  <div style="display: flex; gap: 16px; margin-top: 1rem; font-size: 12px; color: #888;">
    <span style="display: flex; align-items: center; gap: 6px;">
      <span style="width: 10px; height: 10px; border-radius: 2px; background: #1a1a1a;"></span>
      Report count
    </span>
    <span style="display: flex; align-items: center; gap: 6px;">
      <span style="width: 10px; height: 10px; border-radius: 2px; background: #888; border: 1px dashed #888;"></span>
      Response count
    </span>
  </div>
</div>

<script>
  var el = document.getElementById('bars_basic');
  if (el) {
    var chart = echarts.init(el);
    chart.setOption({
      tooltip: {
        trigger: 'axis',
        axisPointer: { type: 'shadow' },
        backgroundColor: '#fff',
        borderColor: 'rgba(0,0,0,0.1)',
        borderWidth: 1,
        textStyle: { color: '#333', fontSize: 13 }
      },
      grid: { left: '3%', right: '4%', bottom: '3%', containLabel: true },
      xAxis: [{
        type: 'category',
        data: ['Report count', 'Response count'],
        axisTick: { show: false },
        axisLine: { show: false },
        axisLabel: { color: '#888', fontSize: 13 }
      }],
      yAxis: [{
        type: 'value',
        splitLine: { lineStyle: { color: 'rgba(0,0,0,0.06)', type: 'dashed' } },
        axisLine: { show: false },
        axisTick: { show: false },
        axisLabel: { color: '#888', fontSize: 12 }
      }],
      series: [{
        name: 'Total',
        type: 'bar',
        barWidth: '28%',
        itemStyle: {
          borderRadius: [4, 4, 0, 0],
          color: function(params) {
            return params.dataIndex === 0 ? '#1a1a1a' : '#888';
          }
        },
        data: [{{ $report_count }}, {{ $response_count }}]
      }]
    });
    window.addEventListener('resize', function() { chart.resize(); });
  }
</script>
@endsection