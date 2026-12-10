$(function() {

    initServiciosChart();

    function initServiciosChart() {

        const ctx = $('#misServicios');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Restaurante', 'Spa', 'Tours', 'Salones'],
                datasets: [{
                    label: 'Reservas por servicio',
                    data: [12, 8, 6, 4],
                    backgroundColor: [
                        '#00564D',
                        '#98704B',
                        '#83AC99',
                        '#D8C5A4'
                    ],
                    borderWidth: 1
                }]
            }
        });

    }

});