function chartColors() {
  return {
    primary: '#155e75',
    accent: '#0f766e',
    grid: '#e5eef3',
    text: '#66788a'
  };
}

function lineChart(canvasId, labels, values, label) {
  const canvas = document.getElementById(canvasId);
  if (!canvas) return;

  const colors = chartColors();

  new Chart(canvas, {
    type: 'line',
    data: {
      labels,
      datasets: [{
        label,
        data: values,
        borderColor: colors.accent,
        backgroundColor: 'rgba(15, 118, 110, .12)',
        pointBackgroundColor: colors.primary,
        pointBorderColor: '#ffffff',
        pointRadius: 4,
        tension: .35,
        fill: true
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: {
        legend: {
          labels: { color: colors.text, font: { weight: '700' } }
        }
      },
      scales: {
        x: {
          grid: { color: colors.grid },
          ticks: { color: colors.text }
        },
        y: {
          beginAtZero: false,
          grid: { color: colors.grid },
          ticks: { color: colors.text }
        }
      }
    }
  });
}

function barChart(canvasId, labels, values, label) {
  const canvas = document.getElementById(canvasId);
  if (!canvas) return;

  const colors = chartColors();

  new Chart(canvas, {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label,
        data: values,
        backgroundColor: 'rgba(21, 94, 117, .78)',
        borderRadius: 8
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          labels: { color: colors.text, font: { weight: '700' } }
        }
      },
      scales: {
        x: { grid: { display: false }, ticks: { color: colors.text } },
        y: { grid: { color: colors.grid }, ticks: { color: colors.text } }
      }
    }
  });
}
