$(function() {
    
    initUsuariosChart()

    function initUsuariosChart() {
        const ctx = $('#contadorUsuarios');
        new Chart(ctx, {
            type: 'line',
            data: {
            labels: ['Octubre', 'Noviembre', 'Diciembre'],
            datasets: [{
                label: '#Usuarios',
                    type: 'line',
                    label: 'Usuarios Registrados',
                    data: [2, 7, 23],
                    backgroundColor: 'rgba(230, 212, 51, 0.5)'
                },
                {
                    type: 'line',
                    label: 'Usuarios Registrados con Reservaciones',
                    data: [0,2,12],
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
