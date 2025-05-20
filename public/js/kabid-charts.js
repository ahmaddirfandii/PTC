/**
 * kabid-charts.js
 * File untuk menampilkan visualisasi pada dashboard Kabid
 */

// Inisialisasi chart domisili dengan Highcharts (stacked bar charts dan drilldown)
function initDomicileChart(domicileSeriesData, domicileDrilldown) {
    try {
        console.log('Inisialisasi visualisasi domisili...');
        console.log('Data domisili kecamatan:', domicileSeriesData);
        console.log('Data drilldown kelurahan:', domicileDrilldown);
        
        // Pastikan data dari database selalu digunakan, tidak menggunakan data contoh
        if (!domicileSeriesData || domicileSeriesData.length === 0) {
            console.warn('Data domisili tidak tersedia dari database');
            domicileSeriesData = [];
        }
        
        if (!domicileDrilldown || domicileDrilldown.length === 0) {
            console.warn('Data drilldown tidak tersedia dari database');
            domicileDrilldown = [];
        }
        
        // Log data yang akan digunakan untuk visualisasi
        console.log('Final domicile data (Kabid):', domicileSeriesData);
        console.log('Final drilldown data (Kabid):', domicileDrilldown);

        // Render visualisasi domisili dengan Highcharts
        Highcharts.chart('domicileDistributionChart', {
            chart: {
                type: 'bar',
                height: 340,
                events: {
                    // Menambahkan logging untuk debug
                    drilldown: function(e) {
                        console.log('Drilldown ke:', e.point.name);
                    },
                    drillup: function() {
                        console.log('Kembali ke tingkat atas');
                    }
                }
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
                    }
                }
            },
            series: [{
                name: 'Persebaran Usia Kerja',
                colorByPoint: true,
                data: domicileSeriesData
            }],
            drilldown: {
                activeDataLabelStyle: {
                    color: '#FFFFFF',
                    textDecoration: 'none',
                    textOutline: '1px #000000'
                },
                activeAxisLabelStyle: {
                    color: '#000000'
                },
                series: domicileDrilldown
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

// Inisialisasi chart lainnya dengan Chart.js
function initChartJS(data) {
    // --- User Distribution Chart ---
    if (document.getElementById('userDistributionChart')) {
        new Chart(document.getElementById('userDistributionChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Angkatan Kerja Bekerja', 'Angkatan Kerja Tidak Bekerja', 'Bukan Angkatan Kerja'],
                datasets: [{
                    data: [data.totalAKB, data.totalAKTB, data.totalBAK],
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

    // --- Monthly Stats Chart ---
    if (document.getElementById('monthlyStatsChart')) {
        new Chart(document.getElementById('monthlyStatsChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: data.monthlyLabels,
                datasets: [{
                    label: 'Pendaftaran',
                    data: data.monthlyRegistrations,
                    borderColor: '#EF4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    fill: true,
                    borderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }, {
                    label: 'Aktivitas Sistem',
                    data: data.monthlyActivity,
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    borderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    title: {
                        display: true,
                        text: 'Statistik Bulanan'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                
                                if (context.parsed.y !== null) {
                                    if (context.dataset.label === 'Aktivitas Sistem') {
                                        label += `${context.parsed.y} aktivitas (login + pengaduan + kuesioner)`;
                                    } else if (context.dataset.label === 'Pendaftaran') {
                                        label += `${context.parsed.y} pengguna`;
                                    } else {
                                        label += context.parsed.y;
                                    }
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah'
                        }
                    }
                }
            }
        });
    }

    // --- Education Distribution Chart ---
    if (document.getElementById('educationDistributionChart')) {
        new Chart(document.getElementById('educationDistributionChart').getContext('2d'), {
            type: 'pie',
            data: {
                labels: data.educationLabels,
                datasets: [{
                    data: data.educationValues,
                    backgroundColor: ['#4F46E5', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#6B7280']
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

    // --- Age Distribution Chart (15-64 tahun) ---
    if (document.getElementById('ageDistributionChart')) {
        new Chart(document.getElementById('ageDistributionChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: data.ageLabels,
                datasets: [{
                    label: 'Jumlah',
                    data: data.ageValues,
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: 'rgb(59, 130, 246)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.parsed.y} pengguna`;
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Distribusi Umur Pengguna (15-64 tahun)'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah Pengguna'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Rentang Umur'
                        }
                    }
                }
            }
        });
    }

    // --- Top Skills Chart ---
    if (document.getElementById('topSkillsChart')) {
        new Chart(document.getElementById('topSkillsChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: data.skillLabels,
                datasets: [{
                    label: 'Jumlah',
                    data: data.skillValues,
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

    // --- Current Skills Chart (Pengganti Employment Status) ---
    if (document.getElementById('currentSkillsChart')) {
        new Chart(document.getElementById('currentSkillsChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: data.currentSkillLabels,
                datasets: [{
                    label: 'Jumlah',
                    data: data.currentSkillValues,
                    backgroundColor: '#10B981',
                    borderColor: 'rgb(16, 185, 129)',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.parsed.x} pengguna`;
                            }
                        }
                    },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                    },
                    y: {
                    }
                }
            }
        });
    }

    // --- Foreign Work Interest Chart ---
    if (document.getElementById('foreignWorkInterestChart')) {
        new Chart(document.getElementById('foreignWorkInterestChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: data.foreignWorkLabels,
                datasets: [{
                    data: data.foreignWorkValues,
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

    // --- Work Experience Chart (Improved) ---
    if (document.getElementById('workExperienceChart')) {
        new Chart(document.getElementById('workExperienceChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: data.experienceLabels,
                datasets: [{
                    label: 'Jumlah',
                    data: data.experienceValues,
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderColor: 'rgb(16, 185, 129)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.parsed.y} pengguna`;
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Distribusi Pengalaman Kerja'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah Pengguna'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Lama Pengalaman'
                        }
                    }
                }
            }
        });
    }

    // --- User Activity Multi-Metric Chart ---
    if (document.getElementById('userActivityChart')) {
        // Debug data for activity chart
        console.log('Activity Chart Data (Kabid):', {
            labels: data.activityMultiMetricLabels,
            loginCounts: data.activityLoginCounts,
            pengaduanCounts: data.activityPengaduanCounts,
            kuesionerCounts: data.activityKuesionerCounts
        });
        
        new Chart(document.getElementById('userActivityChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: data.activityMultiMetricLabels,
                datasets: [{
                    label: 'Login Pengguna',
                    data: data.activityLoginCounts,
                    fill: false,
                    borderColor: '#8B5CF6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }, {
                    label: 'Pengaduan Diterima',
                    data: data.activityPengaduanCounts,
                    fill: false,
                    borderColor: '#EF4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    borderWidth: 3, // Increased width for better visibility
                    tension: 0.3,
                    pointRadius: 5, // Increased point size
                    pointHoverRadius: 7,
                    spanGaps: false // Ensure line is drawn even with zero values
                }, {
                    label: 'Kuesioner Disubmit',
                    data: data.activityKuesionerCounts,
                    fill: false,
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    title: {
                        display: true,
                        text: 'Aktivitas Sistem (6 Bulan Terakhir)'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    if (context.dataset.label === 'Login Pengguna') {
                                        label += `${context.parsed.y} login`;
                                    } else if (context.dataset.label === 'Pengaduan Diterima') {
                                        label += `${context.parsed.y} pengaduan`;
                                    } else if (context.dataset.label === 'Kuesioner Disubmit') {
                                        label += `${context.parsed.y} kuesioner`;
                                    } else {
                                        label += context.parsed.y;
                                    }
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah Pengguna'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Bulan'
                        }
                    }
                }
            }
        });
    }

    // --- User Registration Chart ---
    if (document.getElementById('userRegistrationChart')) {
        new Chart(document.getElementById('userRegistrationChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: data.registrationLabels,
                datasets: [{
                    label: 'Pendaftaran',
                    data: data.registrationValues,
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
}
