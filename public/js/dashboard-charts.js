// File: dashboard-charts.js
// Deskripsi: Script untuk menginisialisasi chart pada dashboard Kadis

// Inisialisasi chart untuk domisili dengan Highcharts
function initializeDomicileChart(domicileSeriesData, domicileDrilldown) {
    try {
        console.log('Inisialisasi chart domisili...');
        
        // Fallback data jika data tidak tersedia
        if (!domicileSeriesData || domicileSeriesData.length === 0) {
            console.warn('Data domisili tidak tersedia, menggunakan data contoh');
            domicileSeriesData = [
                { name: 'Bacukiki', y: 45, drilldown: 'Bacukiki', counts: { AKB: 20, AKTB: 15, BAK: 10 } },
                { name: 'Bacukiki Barat', y: 62, drilldown: 'Bacukiki Barat', counts: { AKB: 30, AKTB: 20, BAK: 12 } },
                { name: 'Soreang', y: 73, drilldown: 'Soreang', counts: { AKB: 35, AKTB: 25, BAK: 13 } },
                { name: 'Ujung', y: 51, drilldown: 'Ujung', counts: { AKB: 25, AKTB: 18, BAK: 8 } }
            ];
        }
        
        if (!domicileDrilldown || domicileDrilldown.length === 0) {
            console.warn('Data drilldown tidak tersedia, menggunakan data contoh');
            domicileDrilldown = [
                {
                    id: 'Bacukiki',
                    name: 'Kelurahan di Bacukiki',
                    data: [
                        { name: 'Galung Maloang', y: 12, counts: { AKB: 5, AKTB: 4, BAK: 3 } },
                        { name: 'Lemoe', y: 10, counts: { AKB: 4, AKTB: 4, BAK: 2 } },
                        { name: 'Lompoe', y: 13, counts: { AKB: 6, AKTB: 5, BAK: 2 } },
                        { name: 'Watang Bacukiki', y: 10, counts: { AKB: 5, AKTB: 2, BAK: 3 } }
                    ]
                },
                {
                    id: 'Bacukiki Barat',
                    name: 'Kelurahan di Bacukiki Barat',
                    data: [
                        { name: 'Bumi Harapan', y: 10, counts: { AKB: 5, AKTB: 3, BAK: 2 } },
                        { name: 'Cappa Galung', y: 12, counts: { AKB: 6, AKTB: 4, BAK: 2 } },
                        { name: 'Kampung Baru', y: 13, counts: { AKB: 7, AKTB: 4, BAK: 2 } },
                        { name: 'Lumpue', y: 9, counts: { AKB: 4, AKTB: 3, BAK: 2 } },
                        { name: 'Sumpang Minangae', y: 8, counts: { AKB: 4, AKTB: 2, BAK: 2 } },
                        { name: 'Tiro Sompe', y: 10, counts: { AKB: 4, AKTB: 4, BAK: 2 } }
                    ]
                }
            ];
        }

        // Render chart dengan data yang tersedia
        Highcharts.chart('domicileDistributionChart', {
            chart: {
                type: 'bar',
                height: 340
            },
            title: {
                text: null
            },
            xAxis: {
                type: 'category'
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Jumlah Penduduk'
                }
            },
            legend: {
                enabled: true
            },
            tooltip: {
                formatter: function () {
                    if (this.point.counts) {
                        return '<b>' + this.point.name + '</b><br/>' +
                            'Total: ' + this.point.y + '<br/>' +
                            'AKB: ' + (this.point.counts.AKB || 0) + '<br/>' +
                            'AKTB: ' + (this.point.counts.AKTB || 0) + '<br/>' +
                            'BAK: ' + (this.point.counts.BAK || 0);
                    } else {
                        return '<b>' + this.point.name + '</b><br/>' +
                            'Total: ' + this.point.y;
                    }
                }
            },
            plotOptions: {
                series: {
                    borderWidth: 0,
                    dataLabels: {
                        enabled: true,
                        format: '{point.y}'
                    },
                    cursor: 'pointer',
                    point: {
                        events: {
                            click: function () {
                                // Click hanya berfungsi pada point yang memiliki drilldown property
                                if (this.drilldown) {
                                    const chart = this.series.chart;
                                    const drilldowns = chart.options.drilldown.series;
                                    const seriesData = drilldowns.find(s => s.id === this.drilldown);
                                    
                                    if (seriesData) {
                                        chart.addSingleSeriesAsDrilldown(this, seriesData);
                                        chart.applyDrilldown();
                                    }
                                }
                            }
                        }
                    }
                }
            },
            series: [{
                name: 'Kecamatan',
                colorByPoint: true,
                data: domicileSeriesData
            }],
            drilldown: {
                series: domicileDrilldown,
                breadcrumbs: {
                    position: {
                        align: 'right'
                    }
                }
            },
            credits: {
                enabled: false
            }
        });

        console.log('Chart domisili berhasil diinisialisasi');
    } catch (error) {
        console.error('Error saat inisialisasi chart domisili:', error);
        document.getElementById('domicileDistributionChart').innerHTML = '<div class="p-4 text-center text-red-500">Error: ' + error.message + '</div>';
    }
}

// Function untuk inisialisasi semua chart lainnya dengan Chart.js
function initializeChartJS(dashboardData) {
    try {
        console.log('Inisialisasi chart dengan Chart.js...');
        
        // User Distribution Chart
        if (document.getElementById('userDistributionChart')) {
            new Chart(document.getElementById('userDistributionChart').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Angkatan Kerja Bekerja', 'Angkatan Kerja Tidak Bekerja', 'Bukan Angkatan Kerja'],
                    datasets: [{
                        data: [
                            dashboardData.totalAKB, 
                            dashboardData.totalAKTB, 
                            dashboardData.totalBAK
                        ],
                        backgroundColor: ['#4F46E5', '#10B981', '#F59E0B'],
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Monthly Stats Chart
        if (document.getElementById('monthlyStatsChart')) {
            new Chart(document.getElementById('monthlyStatsChart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: dashboardData.monthlyStats.map(s => s.month),
                    datasets: [{
                        label: 'Pengguna Baru',
                        data: dashboardData.monthlyStats.map(s => s.new_users),
                        fill: false,
                        borderColor: '#EF4444',
                        tension: 0.1
                    }, {
                        label: 'Kuesioner Diisi',
                        data: dashboardData.monthlyStats.map(s => s.new_kuesioner),
                        fill: false,
                        borderColor: '#3B82F6',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Education Distribution Chart
        if (document.getElementById('educationDistributionChart')) {
            new Chart(document.getElementById('educationDistributionChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: dashboardData.educationData.map(e => e.latar_belakang_pendidikan),
                    datasets: [{
                        label: 'Jumlah Pengguna',
                        data: dashboardData.educationData.map(e => e.count),
                        backgroundColor: ['rgba(54, 162, 235, 0.6)'],
                        borderColor: ['rgb(54, 162, 235)'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }

        // Age Distribution Chart
        if (document.getElementById('ageDistributionChart')) {
            new Chart(document.getElementById('ageDistributionChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: Object.keys(dashboardData.ageData),
                    datasets: [{
                        label: 'Jumlah',
                        data: Object.values(dashboardData.ageData),
                        backgroundColor: '#10B981'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }

        // Top Skills Chart
        if (document.getElementById('topSkillsChart')) {
            new Chart(document.getElementById('topSkillsChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: Object.keys(dashboardData.topSkills),
                    datasets: [{
                        label: 'Jumlah',
                        data: Object.values(dashboardData.topSkills),
                        backgroundColor: '#8B5CF6'
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }

        // Employment Status Chart
        if (document.getElementById('employmentStatusChart')) {
            new Chart(document.getElementById('employmentStatusChart').getContext('2d'), {
                type: 'pie',
                data: {
                    labels: Object.keys(dashboardData.employmentStatusData),
                    datasets: [{
                        data: Object.values(dashboardData.employmentStatusData),
                        backgroundColor: ['#4F46E5', '#10B981', '#F59E0B', '#EF4444', '#6B7280']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Foreign Work Interest Chart
        if (document.getElementById('foreignWorkInterestChart')) {
            new Chart(document.getElementById('foreignWorkInterestChart').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: Object.keys(dashboardData.foreignWorkData),
                    datasets: [{
                        data: Object.values(dashboardData.foreignWorkData),
                        backgroundColor: ['#3B82F6', '#6B7280', '#F59E0B']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Work Experience Chart
        if (document.getElementById('workExperienceChart')) {
            new Chart(document.getElementById('workExperienceChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: Object.keys(dashboardData.experienceGroups),
                    datasets: [{
                        label: 'Jumlah',
                        data: Object.values(dashboardData.experienceGroups),
                        backgroundColor: '#10B981'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }

        // User Activity Chart
        if (document.getElementById('userActivityChart')) {
            new Chart(document.getElementById('userActivityChart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: Object.keys(dashboardData.userActivityData),
                    datasets: [{
                        label: 'Login Pengguna',
                        data: Object.values(dashboardData.userActivityData),
                        fill: false,
                        borderColor: '#8B5CF6',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // User Registration Chart
        if (document.getElementById('userRegistrationChart')) {
            new Chart(document.getElementById('userRegistrationChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: Object.keys(dashboardData.userRegistrationData),
                    datasets: [{
                        label: 'Pendaftaran',
                        data: Object.values(dashboardData.userRegistrationData),
                        backgroundColor: '#EF4444'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }

        console.log('Semua chart berhasil diinisialisasi.');
    } catch (error) {
        console.error('Error saat inisialisasi Chart.js:', error);
    }
}
