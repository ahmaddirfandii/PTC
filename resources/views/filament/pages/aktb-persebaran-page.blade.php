<x-filament::page>
    <div id="aktb-persebaran-chart" style="width: 100%; height: 500px;" class="border border-gray-200 rounded-xl shadow-sm p-4 bg-white"></div>

    <div class="mt-4 text-sm text-gray-600">
        <p class="font-medium">Keterangan:</p>
        <p>Chart di atas menampilkan persebaran jumlah Angkatan Kerja Tidak Bekerja (AKTB) per kecamatan di Kota Parepare.</p>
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
                // Konfigurasi Highcharts untuk AKTB Persebaran
                Highcharts.chart('aktb-persebaran-chart', {
                    chart: {
                        type: 'column'
                    },
                    title: {
                        text: 'Persebaran AKTB per Kecamatan'
                    },
                    subtitle: {
                        text: 'Klik pada batang chart untuk melihat detail per kelurahan'
                    },
                    xAxis: {
                        type: 'category'
                    },
                    yAxis: {
                        title: {
                            text: 'Jumlah AKTB'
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
                                format: '{point.y} orang'
                            },
                            // Warna untuk AKTB
                            color: '#FF6384'
                        }
                    },
                    tooltip: {
                        headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                        pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y} orang</b><br/>'
                    },
                    series: [{
                        name: 'Kecamatan',
                        colorByPoint: true,
                        data: @json($series)
                    }],
                    drilldown: {
                        series: @json($drilldownSeries),
                        activeDataLabelStyle: {
                            color: '#FFFFFF',
                            textDecoration: 'none',
                            textOutline: '1px #000000'
                        },
                        // Memastikan chart drilldown juga bertipe column
                        type: 'column',
                        // Aktifkan event drilldown & drillup untuk mengubah judul
                        drillUpButton: {
                            position: {
                                align: 'right'
                            },
                            theme: {
                                fill: '#f7f7f7',
                                'stroke-width': 1,
                                stroke: '#747474',
                                r: 5,
                                states: {
                                    hover: {
                                        fill: '#f0f0f0'
                                    }
                                }
                            }
                        }
                    },
                    // Konfigurasi ekspor
                    exporting: {
                        // Nama file default; akan diubah dinamis saat drilldown/drillup
                        filename: 'persebaran-aktb-seluruh-kecamatan',
                        csv: {
                            columnHeaderFormatter: function(item) {
                                try {
                                    // Gunakan variabel isDrilldown (dideklarasikan di luar)
                                    if (item.isXAxis) {
                                        // Dalam mode drilldown, gunakan 'Kelurahan', jika tidak gunakan 'Kecamatan'
                                        return isDrilldown ? 'Kelurahan' : 'Kecamatan';
                                    } else if (item.name === 'Kecamatan' || (item.name && item.name.indexOf && item.name.indexOf('AKTB') !== -1)) {
                                        return 'Persebaran AKTB';
                                    }
                                    return item.name || '';
                                } catch (error) {
                                    console.error('Error formatting column header:', error);
                                    return item.isXAxis ? (isDrilldown ? 'Kelurahan' : 'Kecamatan') : 'Jumlah';
                                }
                            }
                        },
                        showTable: false
                    },
                    // Tambahkan event handler untuk update judul
                    // Event handlers untuk drilldown/drillup
                    chart: {
                        type: 'column',
                        events: {
                            drilldown: function(e) {
                                // Update status dan filename untuk ekspor saat drilldown
                                isDrilldown = true;
                                const kecamatanSlug = (e.point && e.point.name) ? e.point.name.toLowerCase().replace(/\s+/g, '-') : 'noname';
                                this.update({ exporting: { filename: `persebaran-aktb-kecamatan-${kecamatanSlug}` } });

                                this.setTitle(
                                    { text: 'Persebaran AKTB per Kelurahan' },
                                    { text: `Detail Kelurahan di Kecamatan ${e.point.name}` }
                                );
                            },
                            drillup: function() {
                                // Reset status dan filename default saat drillup
                                isDrilldown = false;
                                this.update({ exporting: { filename: 'persebaran-aktb-seluruh-kecamatan' } });

                                this.setTitle(
                                    { text: 'Persebaran AKTB per Kecamatan' },
                                    { text: 'Klik pada batang chart untuk melihat detail per kelurahan' }
                                );
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
</x-filament::page>
