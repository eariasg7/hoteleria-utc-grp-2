$(function() {
    
    initVisitasChart()

    function initVisitasChart() {
        const ctx = $('#contadorVisitas');
        new Chart(ctx, {
            type: 'bar',
            data: {
            labels: ['Octubre', 'Noviembre', 'Diciembre'],
            datasets: [{
                label: '#Visitas',
                    type: 'bar',
                    label: 'Visitas',
                    data: [18, 42, 89],
                    backgroundColor: 'rgba(24, 209, 15, 0.5)'
                },
                {
                    type: 'line',
                    label: 'Visitas',
                    data: [17,41,90],
                    borderColor: '#36A2EB',
                    backgroundColor: '#36A2EB',
                    tension: 0.4
                }
            ]
        },
                options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });        
    }
});
