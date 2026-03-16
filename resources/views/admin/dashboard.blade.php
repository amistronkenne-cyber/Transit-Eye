@extends('layouts.admin')

@section('page_title', 'Tableau de Bord')

@section('content')
    <div class="container-fluid">
        {{-- Ligne des statistiques (Small Boxes) --}}
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $totalAgences ?? 0 }}</h3>
                        <p>Agences</p>
                    </div>
                    <div class="icon"><i class="fas fa-building"></i></div>
                    <a href="{{ route('agences.index') }}" class="small-box-footer">
                        Gérer <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $totalColis ?? 0 }}</h3>
                        <p>Total Colis</p>
                    </div>
                    <div class="icon"><i class="fas fa-boxes"></i></div>
                    <a href="{{ route('packages.index') }}" class="small-box-footer">
                        Voir tout <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3 class="text-white">{{ $enTransit ?? 0 }}</h3>
                        <p class="text-white">En Transit</p>
                    </div>
                    <div class="icon"><i class="fas fa-truck"></i></div>
                    <a href="{{ route('packages.index') }}" class="small-box-footer"
                        style="color: rgba(255,255,255,0.8) !important;">
                        Suivi <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $livres ?? 0 }}</h3>
                        <p>Colis Livrés</p>
                    </div>
                    <div class="icon"><i class="fas fa-check-circle"></i></div>
                    <a href="{{ route('packages.index') }}" class="small-box-footer">
                        Historique <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Ligne du Graphique --}}
        <div class="row">
            <div class="col-md-6">
                <div class="card card-default shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-chart-pie mr-1"></i> État des Colis
                        </h3>
                    </div>
                    <div class="card-body">
                        <canvas id="colisChart"
                            style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
{{-- Chargement du fichier local --}}
<script src="{{ asset('adminlte/plugins/chart.js/Chart.min.js') }}"></script>

<script>
  $(function () {
    // Vérification si l'élément existe pour éviter les erreurs JS
    var canvas = $('#colisChart').get(0);
    if (canvas) {
        var ctx = canvas.getContext('2d');
        
        var donutData = {
          labels: [
              'En Transit',
              'Livrés',
          ],
          datasets: [
            {
              data: [{{ $enTransit }}, {{ $livres }}],
              backgroundColor : ['#f39c12', '#00a65a'],
            }
          ]
        }

        var donutOptions = {
          maintainAspectRatio : false,
          responsive : true,
          {{-- Pour AdminLTE 3, on ajoute souvent ces options pour le design --}}
          legend: {
            display: true,
            position: 'bottom'
          }
        }

        // Création du graphique
        new Chart(ctx, {
          type: 'doughnut',
          data: donutData,
          options: donutOptions
        });
    }
  })
</script>
@endpush
