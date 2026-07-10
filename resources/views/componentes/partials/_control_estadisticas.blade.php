<div class="mb-8">
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-6 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-xl leading-6 font-bold text-gray-900 uppercase">
                SECCIÓN 2: ESTADÍSTICAS POR ZONA
            </h3>
            <p class="mt-1 text-sm text-gray-500">Zonas geográficas con mayor a menor registro de reportes.</p>
        </div>
        <div class="p-6">
            <div class="mx-auto w-full max-w-5xl">
                <div style="height: 340px;">
                    <canvas id="zonasChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-6 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-xl leading-6 font-bold text-gray-900 uppercase">
                SECCIÓN 3: ESTADÍSTICAS POR TIPO
            </h3>
            <p class="mt-1 text-sm text-gray-500">Comparativa de mayor a menor recurrencia según el tipo de incidencia.</p>
        </div>
        <div class="p-6">
            <div class="mx-auto w-full max-w-5xl">
                <div style="height: 340px;">
                    <canvas id="incidenciasChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // GRAFICA 1: ZONAS GEOGRAFICAS (SECCIÓN 2)
        const ctxZonas = document.getElementById('zonasChart').getContext('2d');
        const zonasCompletas = {!! json_encode($estadisticasZonas->pluck('zona')->toArray()) !!};
        const zonasLabels = {!! json_encode($estadisticasZonas->map(fn ($z) => \App\Models\Incidencia::etiquetaZonaCorta($z->zona))->values()->toArray()) !!};
        const zonasData = {!! json_encode($estadisticasZonas->pluck('total')->toArray()) !!};

        if (zonasData.length === 0) {
            ctxZonas.canvas.parentElement.innerHTML = '<p class="flex items-center justify-center h-full text-gray-500 text-sm">No hay datos de zona disponibles. Las incidencias deben tener zona o área de intervención asignada.</p>';
        } else {
        // Colores: azules a celestes
        const zonasBackgroundColors = zonasData.map((value, index) => {
            const opacity = 1 - (index * 0.15);
            return `rgba(59, 130, 246, ${Math.max(opacity, 0.3)})`;
        });

        new Chart(ctxZonas, {
            type: 'bar',
            data: {
                labels: zonasLabels,
                datasets: [{
                    label: 'Cantidad de Reportes',
                    data: zonasData,
                    backgroundColor: zonasBackgroundColors,
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: { size: 14, family: 'Inter' },
                        bodyFont: { size: 13, family: 'Inter' },
                        callbacks: {
                            title: function(context) {
                                return zonasCompletas[context[0].dataIndex] || context[0].label;
                            },
                            label: function(context) {
                                return context.raw + ' reportes en esta zona';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, font: { family: 'Inter' } },
                        grid: { color: '#f3f4f6' }
                    },
                    y: {
                        ticks: { font: { family: 'Inter', size: 12 }, autoSkip: false },
                        grid: { display: false }
                    }
                },
                animation: { duration: 2000, easing: 'easeOutQuart' }
            }
        });
        }

        // GRAFICA 2: ESTADÍSTICAS POR TIPO (SECCIÓN 3)
        const ctx = document.getElementById('incidenciasChart').getContext('2d');
        
        const labels = {!! json_encode($estadisticasTipos->pluck('tipoIncidencia.nombre')->toArray()) !!};
        const data = {!! json_encode($estadisticasTipos->pluck('total')->toArray()) !!};
        
        const backgroundColors = data.map((value, index) => {
            const hue = (index / data.length) * 120;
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
                indexAxis: 'x',
                plugins: {
                    legend: { display: false },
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
                        ticks: { stepSize: 1, font: { family: 'Inter' } },
                        grid: { color: '#f3f4f6' }
                    },
                    x: {
                        ticks: { font: { family: 'Inter' } },
                        grid: { display: false }
                    }
                },
                animation: { duration: 2000, easing: 'easeOutQuart' }
            }
        });
    });
</script>
@endpush
