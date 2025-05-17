<x-filament::page>
    <div id="bak-persebaran-chart" style="width: 100%; height: 500px;" class="border border-gray-200 rounded-xl shadow-sm p-4 bg-white"></div>

    <div class="mt-4 text-sm text-gray-600">
        <p class="font-medium">Keterangan:</p>
        <p>Chart di atas menampilkan persebaran jumlah Bukan Angkatan Kerja (BAK) per kecamatan di Kota Parepare.</p>
        <p>Klik pada batang chart untuk melihat detail persebaran per kelurahan.</p>
    </div>

    @push('scripts')
        <script src="https://code.highcharts.com/highcharts.js"></script>
        <script src="https://code.highcharts.com/modules/drilldown.js"></script>
        <script src="https://code.highcharts.com/modules/exporting.js"></script>
        <script src="https://code.highcharts.com/modules/export-data.js"></script>

        <script>
            // Tunggu sampai DOM sepenuhnya dimuat
            document.addEventListener('DOMContentLoaded', function() {
                // Status global untuk drilldown
                let isDrilldown = false;
                // Konfigurasi Highcharts untuk BAK Persebaran
                Highcharts.chart('bak-persebaran-chart', {
                    chart: {
                        type: 'column',
                    },
                    title: {
                        text: 'Persebaran BAK per Kecamatan'
                    },
                    subtitle: {
                        text: 'Klik pada batang chart untuk melihat detail per kelurahan'
                    },
                    xAxis: {
                        type: 'category'
                    },
                    yAxis: {
                        title: {
                            text: 'Jumlah BAK'
                        }
                    },
                    legend: {
                        enabled: false
                    },
                    plotOptions: {
                        series: {
                            borderWidth: 0,
                            dataLabels: {
                                enabled: true,
                                format: '{point.y}'
                            },
                            point: {
                                events: {
                                    click: function() {
                                        isDrilldown = !isDrilldown;
                                    }
                                }
                            }
                        }
                    },
                    tooltip: {
                        headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                        pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y}</b> orang<br/>'
                    },
                    series: [{
                        name: 'Kecamatan',
                        colorByPoint: true,
                        data: @json($this->getData()['kecamatan'])
                    }],
                    drilldown: {
                        breadcrumbs: {
                            position: {
                                align: 'right'
                            },
                            buttonTheme: {
                                fill: '#f7f7f7',
                                padding: 8,
                                stroke: '#cccccc',
                                'stroke-width': 1
                            },
                            floating: false,
                            showFullPath: false,
                            format: '{level.name}',
                            buttonSpacing: 5,
                            useHTML: true,
                            style: {
                                fontSize: '12px'
                            },
                            formatter: function() {
                                if (this.level === 0) {
                                    return 'Semua Kecamatan';
                                } else if (this.level === 1) {
                                    if (this.levelOptions && this.levelOptions.name) {
                                        return this.levelOptions.name;
                                    } else if (item.name && item.name.indexOf && item.name.indexOf('BAK') !== -1) {
                                        return 'Persebaran BAK';
                                    }
                                }
                                return this.name;
                            }
                        },
                        activeDataLabelStyle: {
                            color: '#FFFFFF',
                            textDecoration: 'none',
                            textOutline: '1px #000000'
                        },
                        activeAxisLabelStyle: {
                            color: '#F0F0F0'
                        },
                        series: @json($this->getData()['kelurahan'])
                    },
                    exporting: {
                        buttons: {
                            contextButton: {
                                menuItems: [
                                    { text: 'Persebaran BAK per Kelurahan' },
                                    { separator: true },
                                    { text: 'Unduh PNG', onclick: function() { this.exportChart({ type: 'image/png' }); } },
                                    { text: 'Unduh JPEG', onclick: function() { this.exportChart({ type: 'image/jpeg' }); } },
                                    { text: 'Unduh PDF', onclick: function() { this.exportChart({ type: 'application/pdf' }); } },
                                    { separator: true },
                                    { text: 'Persebaran BAK per Kecamatan' },
                                    { separator: true },
                                    { text: 'Unduh PNG', onclick: function() { this.exportChart({ type: 'image/png' }); } },
                                    { text: 'Unduh JPEG', onclick: function() { this.exportChart({ type: 'image/jpeg' }); } },
                                    { text: 'Unduh PDF', onclick: function() { this.exportChart({ type: 'application/pdf' }); } }
                                ]
                            }
                        },
                        chartOptions: {
                            plotOptions: {
                                series: {
                                    dataLabels: {
                                        enabled: true,
                                        format: '{point.name}: {point.y}'
                                    }
                                }
                            }
                        },
                        fallbackToExportServer: false
                    }
                });
            });
        </script>
    @endpush
</x-filament::page>
