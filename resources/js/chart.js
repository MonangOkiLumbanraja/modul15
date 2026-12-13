import Chart from 'chart.js/auto';

// Grafik 1: Bar Chart Jumlah Karyawan per Posisi
const chartCanvas = document.querySelector('#employeeChart');

if (chartCanvas) {
    const labels = JSON.parse(chartCanvas.dataset.labels);
    const counts = JSON.parse(chartCanvas.dataset.counts);

    new Chart(chartCanvas, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Karyawan',
                data: counts,
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgb(54, 162, 235)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

// Grafik 2: Doughnut Chart Jumlah Karyawan per Kelompok Umur
const ageCanvas = document.querySelector('#ageChart');

if (ageCanvas) {
    const ageLabels = JSON.parse(ageCanvas.dataset.labels);
    const ageCounts = JSON.parse(ageCanvas.dataset.counts);

    new Chart(ageCanvas, {
        type: 'doughnut',
        data: {
            labels: ageLabels,
            datasets: [{
                label: 'Jumlah Karyawan',
                data: ageCounts,
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)'
                ],
                borderColor: [
                    'rgb(54, 162, 235)',
                    'rgb(255, 206, 86)',
                    'rgb(75, 192, 192)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true
        }
    });
}
