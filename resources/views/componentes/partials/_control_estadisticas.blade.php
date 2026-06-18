<div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
        <h3 class="text-lg leading-6 font-medium text-gray-900 uppercase">SECCIÓN 3: ESTADÍSTICAS DE INCIDENCIAS</h3>
        <p class="mt-1 max-w-2xl text-sm text-gray-500">Comparativa de mayor a menor recurrencia según el tipo de incidencia.</p>
    </div>
    <div class="p-6">
        <div class="w-full" style="height: 400px;">
            <canvas id="incidenciasChart"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('incidenciasChart').getContext('2d');
        
        // Preparar datos pasados desde el controlador
        const labels = {!! json_encode($estadisticasTipos->pluck('tipoIncidencia.nombre')->toArray()) !!};
        const data = {!! json_encode($estadisticasTipos->pluck('total')->toArray()) !!};
        
        // Colores: un degradado o colores consistentes
        const backgroundColors = data.map((value, index) => {
            // Asignar colores: del rojo (más alto) al verde/azul (más bajo)
            const hue = (index / data.length) * 120; // 0 (rojo) a 120 (verde)
            return `hsla(${120 - hue}, 70%, 60%, 0.7)`;
        });
        
        const borderColors = data.map((value, index) => {
            const hue = (index / data.length) * 120;
            return `hsl(${120 - hue}, 70%, 50%)`;
        });

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels.map(label => label || 'No Asignado'),
                datasets: [{
                    label: 'Cantidad de Reportes',
                    data: data,
                    backgroundColor: backgroundColors,
                    borderColor: borderColors,
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'x', // 'y' para barras horizontales, 'x' para verticales
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: { size: 14, family: 'Inter' },
                        bodyFont: { size: 13, family: 'Inter' },
                        callbacks: {
                            label: function(context) {
                                return context.raw + ' reportes';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: { family: 'Inter' }
                        },
                        grid: {
                            color: '#f3f4f6'
                        }
                    },
                    x: {
                        ticks: {
                            font: { family: 'Inter' }
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                animation: {
                    duration: 2000,
                    easing: 'easeOutQuart'
                }
            }
        });
    });
</script>
@endpush
