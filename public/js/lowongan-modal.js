// Lowongan Modal Handling
document.addEventListener('DOMContentLoaded', () => {
    // Listen for the show-lowongan-detail event
    document.addEventListener('show-lowongan-detail', (event) => {
        const lowonganId = event.detail.id;
        if (lowonganId && typeof Alpine !== 'undefined') {
            // Get the Alpine.js component instance
            const modalComponent = Alpine.$data(document.querySelector('#lowonganDetailModal'));
            if (modalComponent && typeof modalComponent.showLowongan === 'function') {
                modalComponent.showLowongan(lowonganId);
            } else {
                console.error('Lowongan modal component not found or showLowongan function not available');
            }
        }
    });

    // Initialize Alpine data for modal if it exists
    document.addEventListener('alpine:init', () => {
        Alpine.data('lowonganDetailModal', () => ({
            open: false,
            lowonganId: null,
            lowongan: null,
            isLoading: false,
            relatedJobs: [],
            
            init() {
                this.$watch('lowongan', (val) => {
                    if (val && val.jenis_pekerjaan) {
                        this.$nextTick(() => {
                            this.renderJobTypeBadge();
                            this.renderJobTypeDetail();
                        });
                    }
                });
            },
            
            showLowongan(id) {
                this.open = true;
                this.lowonganId = id;
                this.isLoading = true;
                
                fetch(`/api/lowongan/${id}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        this.lowongan = data.lowongan;
                        this.relatedJobs = data.relatedJobs || [];
                        this.isLoading = false;
                    })
                    .catch(error => {
                        console.error('Error fetching lowongan data:', error);
                        this.isLoading = false;
                        // Show a user-friendly error message
                        alert('Terjadi kesalahan saat memuat detail lowongan. Silakan coba lagi nanti.');
                    });
            },
            
            formatDate(dateString) {
                if (!dateString) return '';
                const options = { day: 'numeric', month: 'short', year: 'numeric' };
                return new Date(dateString).toLocaleDateString('id-ID', options);
            },
            
            renderJobTypeBadge() {
                const jobType = this.lowongan.jenis_pekerjaan;
                const colors = {
                    'penuh_waktu': {'bg': 'bg-indigo-100', 'text': 'text-indigo-800', 'label': 'Penuh Waktu'},
                    'paruh_waktu': {'bg': 'bg-orange-100', 'text': 'text-orange-800', 'label': 'Paruh Waktu'},
                    'magang': {'bg': 'bg-teal-100', 'text': 'text-teal-800', 'label': 'Magang'},
                    'kontrak': {'bg': 'bg-pink-100', 'text': 'text-pink-800', 'label': 'Kontrak'},
                    'freelance': {'bg': 'bg-purple-100', 'text': 'text-purple-800', 'label': 'Freelance'}
                };
                
                const colorConfig = colors[jobType] || {'bg': 'bg-gray-100', 'text': 'text-gray-800', 'label': jobType.replace('_', ' ')};
                
                const badge = document.querySelector('.job-type-badge');
                if (badge) {
                    badge.classList.add(colorConfig.bg, colorConfig.text);
                    badge.textContent = colorConfig.label;
                }
            },
            
            renderJobTypeDetail() {
                const jobType = this.lowongan.jenis_pekerjaan;
                const label = {
                    'penuh_waktu': 'Penuh Waktu',
                    'paruh_waktu': 'Paruh Waktu',
                    'magang': 'Magang',
                    'kontrak': 'Kontrak',
                    'freelance': 'Freelance'
                }[jobType] || jobType.replace('_', ' ');
                
                const detail = document.querySelector('.job-type-detail');
                if (detail) {
                    detail.innerHTML = `
                        <svg class="h-5 w-5 text-indigo-500 mr-3 mt-0.5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd" />
                        </svg>
                        <div>
                            <h3 class="text-sm font-medium text-gray-800">Jenis Pekerjaan</h3>
                            <p class="text-sm text-gray-600 mt-1">${label}</p>
                        </div>
                    `;
                }
            }
        }));
    });
});
