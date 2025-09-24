<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gráfico Pokémon</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      background: url("b5eeff60-2d4c-46e2-bde0-72a8229e5433.png") no-repeat center center fixed;
      background-size: cover;
    }
    .card {
      backdrop-filter: blur(10px);
      background: rgba(255, 255, 255, 0.85);
    }
  </style>
</head>
<body>

  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card shadow-lg border-0 rounded-4">
          <div class="card-header text-white text-center fs-4 fw-bold" style="background: linear-gradient(90deg, #ff0000, #ffcc00);">
            ⚡ Gráfico de Pokémon ⚡
          </div>
          <div class="card-body">
            <p class="text-muted text-center">
              Mostrando el <strong>peso</strong> de los primeros 5 Pokémon de la PokeAPI
            </p>
            <canvas id="pokemonChart" height="200"></canvas>
          </div>
          <div class="card-footer text-center text-muted">
            Datos obtenidos de <a href="https://pokeapi.co/" target="_blank">PokeAPI</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    async function getPokemonData() {
      let response = await fetch("https://pokeapi.co/api/v2/pokemon?limit=5");
      let data = await response.json();

      let pokemons = await Promise.all(
        data.results.map(async (p) => {
          let res = await fetch(p.url);
          let pokeData = await res.json();
          return {
            name: pokeData.name,
            weight: pokeData.weight
          };
        })
      );

      return pokemons;
    }

    async function renderChart() {
      let pokemons = await getPokemonData();
      let ctx = document.getElementById('pokemonChart').getContext('2d');

      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: pokemons.map(p => p.name),
          datasets: [{
            label: 'Peso (kg aprox)',
            data: pokemons.map(p => p.weight),
            backgroundColor: [
              'rgba(255, 0, 0, 0.7)',     // rojo
              'rgba(0, 123, 255, 0.7)',   // azul
              'rgba(255, 206, 86, 0.7)',  // amarillo
              'rgba(40, 167, 69, 0.7)',   // verde
              'rgba(153, 102, 255, 0.7)'  // morado
            ],
            borderColor: 'rgba(0,0,0,0.5)',
            borderWidth: 1,
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              display: true,
              labels: { color: '#000' }
            },
            title: {
              display: true,
              text: 'Peso de los primeros 5 Pokémon',
              font: { size: 18 }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                color: '#000'
              }
            },
            x: {
              ticks: {
                color: '#000'
              }
            }
          }
        }
      });
    }

    renderChart();
  </script>
</body>
</html>
