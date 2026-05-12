<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard IoT Agriculture — INRA</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    *{margin:0;padding:0;box-sizing:border-box;}
    body{font-family:'Segoe UI',sans-serif;background:#0a0f1e;color:#e2e8f0;min-height:100vh;}

    /* HEADER */
    .header{background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);padding:24px 32px;border-bottom:1px solid #1e3a5f;display:flex;justify-content:space-between;align-items:center;}
    .header-left h1{font-size:22px;font-weight:700;color:#f1f5f9;}
    .header-left p{font-size:13px;color:#64748b;margin-top:4px;}
    .header-right{text-align:right;}
    .live-badge{background:#064e3b;color:#34d399;font-size:11px;padding:4px 12px;border-radius:20px;display:inline-flex;align-items:center;gap:6px;}
    .live-dot{width:7px;height:7px;background:#34d399;border-radius:50%;animation:pulse 1.5s infinite;}
    @keyframes pulse{0%,100%{opacity:1;}50%{opacity:0.3;}}
    .last-update{font-size:11px;color:#475569;margin-top:6px;}

    /* MAIN */
    .main{padding:24px 32px;}

    /* SECTION TITLE */
    .section-title{font-size:13px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:2px;margin:24px 0 12px;display:flex;align-items:center;gap:10px;}
    .section-title::after{content:'';flex:1;height:1px;background:#1e293b;}

    /* STAT CARDS */
    .cards-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:8px;}
    .card{background:#111827;border:1px solid #1e293b;border-radius:14px;padding:18px;transition:transform .2s;}
    .card:hover{transform:translateY(-2px);}
    .card-icon{font-size:20px;margin-bottom:8px;}
    .card-label{font-size:11px;color:#64748b;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;}
    .card-value{font-size:28px;font-weight:700;line-height:1;}
    .card-unit{font-size:14px;color:#94a3b8;margin-left:3px;}
    .card-sub{font-size:11px;color:#475569;margin-top:6px;}
    .card.sol .card-value{color:#f97316;}
    .card.air .card-value{color:#38bdf8;}
    .card.hum .card-value{color:#34d399;}
    .card.signal .card-value{color:#a78bfa;}
    .card.total .card-value{color:#fbbf24;}

    /* CHARTS GRID */
    .charts-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:8px;}
    .chart-box{background:#111827;border:1px solid #1e293b;border-radius:14px;padding:20px;}
    .chart-box.full{grid-column:1/-1;}
    .chart-title{font-size:13px;font-weight:600;color:#e2e8f0;margin-bottom:16px;display:flex;align-items:center;gap:8px;}

    /* TABLE */
    .table-box{background:#111827;border:1px solid #1e293b;border-radius:14px;padding:20px;overflow-x:auto;}
    table{width:100%;border-collapse:collapse;font-size:12px;}
    th{background:#0f172a;color:#64748b;font-size:10px;text-transform:uppercase;letter-spacing:1px;padding:10px 12px;text-align:left;border-bottom:1px solid #1e293b;}
    td{padding:9px 12px;border-bottom:1px solid #0f172a;color:#cbd5e1;}
    tr:hover td{background:#0f172a;}
    .badge{padding:3px 8px;border-radius:20px;font-size:11px;font-weight:600;}
    .badge-sol{background:#431407;color:#f97316;}
    .badge-air{background:#082f49;color:#38bdf8;}
    .badge-hum{background:#022c22;color:#34d399;}

    /* EXPORT */
    .export-bar{background:#111827;border:1px solid #1e293b;border-radius:14px;padding:16px 20px;display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:8px;}
    .export-title{font-size:12px;color:#94a3b8;font-weight:500;margin-right:4px;}
    .btn-export{padding:8px 16px;border-radius:8px;font-size:12px;font-weight:500;text-decoration:none;border:1px solid #334155;color:#e2e8f0;background:#1e293b;transition:all .2s;}
    .btn-export:hover{background:#334155;}
    .btn-export.primary{background:#1d4ed8;border-color:#1d4ed8;color:white;}
    .btn-export.primary:hover{background:#1e40af;}
    .date-input{background:#0f172a;border:1px solid #334155;color:#e2e8f0;padding:7px 12px;border-radius:8px;font-size:12px;}

    /* RESPONSIVE */
    @media(max-width:768px){
      .charts-grid{grid-template-columns:1fr;}
      .main{padding:16px;}
      .header{padding:16px;}
    }
  </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
  <div class="header-left">
    <h1>🌱 Dashboard IoT Agriculture</h1>
    <p>INRA — Département Machinisme Agricole</p>
  </div>
  <div class="header-right">
    <div class="live-badge"><span class="live-dot"></span> En direct</div>
    <div class="last-update">
      Dernière mesure :
      {{ $derniere ? $derniere->created_at->format('d/m/Y H:i:s') : 'Aucune donnée' }}
    </div>
  </div>
</div>

<div class="main">

  <!-- RÉSUMÉ -->
  <div class="section-title">📊 Résumé général</div>
  <div class="cards-grid">
    <div class="card total">
      <div class="card-icon">📡</div>
      <div class="card-label">Total mesures</div>
      <div class="card-value">{{ $total }}</div>
      <div class="card-sub">LoRa 433MHz</div>
    </div>
    <div class="card signal">
      <div class="card-icon">📶</div>
      <div class="card-label">RSSI signal</div>
      <div class="card-value">{{ $derniere ? $derniere->rssi : '--' }}<span class="card-unit">dBm</span></div>
      <div class="card-sub">Force du signal</div>
    </div>
    <div class="card sol">
      <div class="card-icon">🌡️</div>
      <div class="card-label">Sol moyen</div>
      <div class="card-value">
        {{ $derniere ? number_format(($derniere->s1+$derniere->s2+$derniere->s3+$derniere->s4+$derniere->s5+$derniere->s6)/6, 1) : '--' }}
        <span class="card-unit">°C</span>
      </div>
      <div class="card-sub">Moyenne 6 capteurs</div>
    </div>
    <div class="card air">
      <div class="card-icon">🌬️</div>
      <div class="card-label">Air moyen</div>
      <div class="card-value">
        {{ $derniere ? number_format(($derniere->t1+$derniere->t2+$derniere->t3)/3, 1) : '--' }}
        <span class="card-unit">°C</span>
      </div>
      <div class="card-sub">Moyenne 3 capteurs</div>
    </div>
    <div class="card hum">
      <div class="card-icon">💧</div>
      <div class="card-label">Humidité moyenne</div>
      <div class="card-value">
        {{ $derniere ? number_format(($derniere->h1+$derniere->h2+$derniere->h3)/3, 1) : '--' }}
        <span class="card-unit">%</span>
      </div>
      <div class="card-sub">Moyenne 3 capteurs</div>
    </div>
  </div>

  <!-- TEMPÉRATURE SOL -->
  <div class="section-title">🌡️ Température Sol — DS18B20 × 6</div>
  <div class="cards-grid">
    @foreach(['s1'=>'Capteur 1','s2'=>'Capteur 2','s3'=>'Capteur 3','s4'=>'Capteur 4','s5'=>'Capteur 5','s6'=>'Capteur 6'] as $key => $label)
    <div class="card sol">
      <div class="card-label">{{ $label }}</div>
      <div class="card-value">
        {{ $derniere && $derniere->$key ? number_format($derniere->$key, 1) : '--' }}
        <span class="card-unit">°C</span>
      </div>
      <div class="card-sub">DS18B20 — Sol</div>
    </div>
    @endforeach
  </div>

  <!-- TEMPÉRATURE + HUMIDITÉ AIR -->
  <div class="section-title">🌬️ Température + Humidité Air — AM2301 × 3</div>
  <div class="cards-grid">
    @foreach([1,2,3] as $i)
    <div class="card air">
      <div class="card-label">Station {{ $i }} — Température</div>
      <div class="card-value">
        {{ $derniere && $derniere->{'t'.$i} ? number_format($derniere->{'t'.$i}, 1) : '--' }}
        <span class="card-unit">°C</span>
      </div>
      <div class="card-sub">AM2301 — Air</div>
    </div>
    <div class="card hum">
      <div class="card-label">Station {{ $i }} — Humidité</div>
      <div class="card-value">
        {{ $derniere && $derniere->{'h'.$i} ? number_format($derniere->{'h'.$i}, 1) : '--' }}
        <span class="card-unit">%</span>
      </div>
      <div class="card-sub">AM2301 — Humidité relative</div>
    </div>
    @endforeach
  </div>

  <!-- GRAPHIQUES -->
  <div class="section-title">📈 Évolution temporelle</div>
  <div class="charts-grid">
    <div class="chart-box">
      <div class="chart-title">🌡️ Température Sol (°C)</div>
      <canvas id="chartSol" height="120"></canvas>
    </div>
    <div class="chart-box">
      <div class="chart-title">💧 Humidité Air (%)</div>
      <canvas id="chartHum" height="120"></canvas>
    </div>
    <div class="chart-box full">
      <div class="chart-title">🌬️ Température Air (°C)</div>
      <canvas id="chartAir" height="80"></canvas>
    </div>
  </div>

  <!-- EXPORT -->
  <div class="section-title">📥 Export des données</div>
  <div class="export-bar">
    <span class="export-title">Exporter :</span>
    <a href="/export?periode=jour" class="btn-export">📅 Aujourd'hui</a>
    <a href="/export?periode=semaine" class="btn-export">📅 Cette semaine</a>
    <a href="/export?periode=mois" class="btn-export">📅 Ce mois</a>
    <form action="/export" method="GET" style="display:flex;gap:8px;align-items:center;">
      <input type="date" name="debut" class="date-input">
      <span style="color:#475569;">→</span>
      <input type="date" name="fin" class="date-input">
      <button type="submit" class="btn-export primary">📥 Exporter</button>
    </form>
  </div>

  <!-- TABLEAU HISTORIQUE -->
  <div class="section-title">📋 Historique des mesures</div>
  <div class="table-box">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Date</th>
          <th>Heure</th>
          <th colspan="6">🌡️ Sol (°C)</th>
          <th colspan="3">🌬️ Air (°C)</th>
          <th colspan="3">💧 Humidité (%)</th>
          <th>RSSI</th>
        </tr>
        <tr>
          <th></th><th></th><th></th>
          <th>S1</th><th>S2</th><th>S3</th><th>S4</th><th>S5</th><th>S6</th>
          <th>A1</th><th>A2</th><th>A3</th>
          <th>H1</th><th>H2</th><th>H3</th>
          <th>dBm</th>
        </tr>
      </thead>
      <tbody>
        @forelse($mesures as $m)
        <tr>
          <td>{{ $m->id }}</td>
          <td>{{ $m->created_at->format('d/m/Y') }}</td>
          <td>{{ $m->created_at->format('H:i:s') }}</td>
          <td><span class="badge badge-sol">{{ number_format($m->s1,1) }}</span></td>
          <td><span class="badge badge-sol">{{ number_format($m->s2,1) }}</span></td>
          <td><span class="badge badge-sol">{{ number_format($m->s3,1) }}</span></td>
          <td><span class="badge badge-sol">{{ number_format($m->s4,1) }}</span></td>
          <td><span class="badge badge-sol">{{ number_format($m->s5,1) }}</span></td>
          <td><span class="badge badge-sol">{{ number_format($m->s6,1) }}</span></td>
          <td><span class="badge badge-air">{{ number_format($m->t1,1) }}</span></td>
          <td><span class="badge badge-air">{{ number_format($m->t2,1) }}</span></td>
          <td><span class="badge badge-air">{{ number_format($m->t3,1) }}</span></td>
          <td><span class="badge badge-hum">{{ number_format($m->h1,1) }}</span></td>
          <td><span class="badge badge-hum">{{ number_format($m->h2,1) }}</span></td>
          <td><span class="badge badge-hum">{{ number_format($m->h3,1) }}</span></td>
          <td>{{ $m->rssi }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="16" style="text-align:center;padding:32px;color:#475569;">
            En attente de données depuis l'ESP32...
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</div>

<!-- CHART.JS -->
<script>
const labels = @json($mesures->reverse()->pluck('created_at')->map(function($d) {
  return \Carbon\Carbon::parse($d)->format('H:i');
})->values());

// Graphique Sol
new Chart(document.getElementById('chartSol'), {
  type: 'line',
  data: {
    labels: labels,
    datasets: [
      { label:'S1', data: @json($mesures->reverse()->pluck('s1')->values()), borderColor:'#f97316', backgroundColor:'rgba(249,115,22,0.05)', borderWidth:2, pointRadius:2, tension:0.4, fill:true },
      { label:'S2', data: @json($mesures->reverse()->pluck('s2')->values()), borderColor:'#fb923c', backgroundColor:'transparent', borderWidth:1.5, pointRadius:2, tension:0.4 },
      { label:'S3', data: @json($mesures->reverse()->pluck('s3')->values()), borderColor:'#fdba74', backgroundColor:'transparent', borderWidth:1.5, pointRadius:2, tension:0.4 },
      { label:'S4', data: @json($mesures->reverse()->pluck('s4')->values()), borderColor:'#fed7aa', backgroundColor:'transparent', borderWidth:1.5, pointRadius:2, tension:0.4 },
      { label:'S5', data: @json($mesures->reverse()->pluck('s5')->values()), borderColor:'#ea580c', backgroundColor:'transparent', borderWidth:1.5, pointRadius:2, tension:0.4 },
      { label:'S6', data: @json($mesures->reverse()->pluck('s6')->values()), borderColor:'#c2410c', backgroundColor:'transparent', borderWidth:1.5, pointRadius:2, tension:0.4 },
    ]
  },
  options: { responsive:true, plugins:{ legend:{ labels:{ color:'#94a3b8', font:{size:10} } } }, scales:{ x:{ ticks:{color:'#64748b',font:{size:10}}, grid:{color:'#1e293b'} }, y:{ ticks:{color:'#64748b'}, grid:{color:'#1e293b'} } } }
});

// Graphique Humidité
new Chart(document.getElementById('chartHum'), {
  type: 'line',
  data: {
    labels: labels,
    datasets: [
      { label:'H1', data: @json($mesures->reverse()->pluck('h1')->values()), borderColor:'#34d399', backgroundColor:'rgba(52,211,153,0.05)', borderWidth:2, pointRadius:2, tension:0.4, fill:true },
      { label:'H2', data: @json($mesures->reverse()->pluck('h2')->values()), borderColor:'#6ee7b7', backgroundColor:'transparent', borderWidth:1.5, pointRadius:2, tension:0.4 },
      { label:'H3', data: @json($mesures->reverse()->pluck('h3')->values()), borderColor:'#a7f3d0', backgroundColor:'transparent', borderWidth:1.5, pointRadius:2, tension:0.4 },
    ]
  },
  options: { responsive:true, plugins:{ legend:{ labels:{ color:'#94a3b8', font:{size:10} } } }, scales:{ x:{ ticks:{color:'#64748b',font:{size:10}}, grid:{color:'#1e293b'} }, y:{ ticks:{color:'#64748b'}, grid:{color:'#1e293b'} } } }
});

// Graphique Air
new Chart(document.getElementById('chartAir'), {
  type: 'line',
  data: {
    labels: labels,
    datasets: [
      { label:'Air 1', data: @json($mesures->reverse()->pluck('t1')->values()), borderColor:'#38bdf8', backgroundColor:'rgba(56,189,248,0.05)', borderWidth:2, pointRadius:2, tension:0.4, fill:true },
      { label:'Air 2', data: @json($mesures->reverse()->pluck('t2')->values()), borderColor:'#7dd3fc', backgroundColor:'transparent', borderWidth:1.5, pointRadius:2, tension:0.4 },
      { label:'Air 3', data: @json($mesures->reverse()->pluck('t3')->values()), borderColor:'#bae6fd', backgroundColor:'transparent', borderWidth:1.5, pointRadius:2, tension:0.4 },
    ]
  },
  options: { responsive:true, plugins:{ legend:{ labels:{ color:'#94a3b8', font:{size:10} } } }, scales:{ x:{ ticks:{color:'#64748b',font:{size:10}}, grid:{color:'#1e293b'} }, y:{ ticks:{color:'#64748b'}, grid:{color:'#1e293b'} } } }
});

// Rafraîchissement auto toutes les 10 secondes
setTimeout(() => location.reload(), 10000);
</script>

</body>
</html>
