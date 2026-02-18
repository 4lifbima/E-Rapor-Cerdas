/**
 * E-Rapor Cerdas - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // ============================================
    // Auto-hide Toast Notifications
    // ============================================
    const toastEl = document.querySelector('.toast');
    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl, {
            delay: 3000
        });
        toast.show();
    }
    
    // ============================================
    // Auto-calculate Average (Input Nilai)
    // ============================================
    const gradeInputs = document.querySelectorAll('.grade-input');
    const averageDisplay = document.getElementById('rata-rata-display');
    const predikatDisplay = document.getElementById('predikat-display');
    
    if (gradeInputs.length > 0 && averageDisplay) {
        gradeInputs.forEach(input => {
            input.addEventListener('input', calculateAverage);
        });
        
        function calculateAverage() {
            let total = 0;
            let count = 0;
            
            gradeInputs.forEach(input => {
                const value = parseFloat(input.value) || 0;
                total += value;
                if (input.value !== '') count++;
            });
            
            const average = count > 0 ? total / 5 : 0;
            averageDisplay.textContent = average.toFixed(2);
            
            // Update predikat
            if (predikatDisplay) {
                const predikat = getPredikat(average);
                predikatDisplay.textContent = predikat;
                predikatDisplay.className = 'badge predikat-' + predikat.toLowerCase();
            }
        }
        
        function getPredikat(average) {
            if (average >= 86) return 'A';
            if (average >= 71) return 'B';
            if (average >= 56) return 'C';
            return 'D';
        }
    }
    
    // ============================================
    // Student Card Selection (Input Nilai)
    // ============================================
    const studentCards = document.querySelectorAll('.student-card');
    const selectedSiswaId = document.getElementById('selected-siswa-id');
    
    if (studentCards.length > 0 && selectedSiswaId) {
        studentCards.forEach(card => {
            card.addEventListener('click', function() {
                studentCards.forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');
                selectedSiswaId.value = this.dataset.siswaId;
                
                // Enable form
                const gradeForm = document.getElementById('gradeForm');
                if (gradeForm) {
                    gradeForm.querySelectorAll('input').forEach(input => {
                        input.disabled = false;
                    });
                    document.getElementById('saveBtn').disabled = false;
                }
                
                // Load existing grades via AJAX
                loadStudentGrades(this.dataset.siswaId);
            });
        });
    }
    
    // ============================================
    // Load Student Grades via AJAX
    // ============================================
    function loadStudentGrades(siswaId) {
        fetch(`../../api/get-nilai.php?id_siswa=${siswaId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.nilai) {
                    document.getElementById('ipa').value = data.nilai.ipa || '';
                    document.getElementById('ips').value = data.nilai.ips || '';
                    document.getElementById('bahasa_indonesia').value = data.nilai.bahasa_indonesia || '';
                    document.getElementById('matematika').value = data.nilai.matematika || '';
                    document.getElementById('bahasa_inggris').value = data.nilai.bahasa_inggris || '';
                    
                    // Trigger average calculation
                    document.querySelectorAll('.grade-input').forEach(input => {
                        input.dispatchEvent(new Event('input'));
                    });
                }
            })
            .catch(error => console.error('Error loading grades:', error));
    }
    
    // ============================================
    // Form Validation & Submission
    // ============================================
    const forms = document.querySelectorAll('form[data-validate]');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
    
    // ============================================
    // Delete Confirmation
    // ============================================
    const deleteButtons = document.querySelectorAll('[data-confirm-delete]');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const message = this.dataset.confirmDelete || 'Apakah Anda yakin ingin menghapus data ini?';
            
            if (confirm(message)) {
                const form = this.closest('form');
                if (form) {
                    form.submit();
                } else {
                    window.location.href = this.href;
                }
            }
        });
    });
    
    // ============================================
    // Search & Filter
    // ============================================
    const searchInput = document.getElementById('searchInput');
    const filterForm = document.getElementById('filterForm');
    
    if (searchInput && filterForm) {
        let timeout = null;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                filterForm.dispatchEvent(new Event('submit'));
            }, 500);
        });
    }
    
    // ============================================
    // KKM Form - Set Default Values
    // ============================================
    const kkmInputs = document.querySelectorAll('.kkm-input');
    
    kkmInputs.forEach(input => {
        input.addEventListener('input', function() {
            let value = parseFloat(this.value);
            if (value < 0) this.value = 0;
            if (value > 100) this.value = 100;
        });
    });
    
    // ============================================
    // Dashboard Charts Initialization
    // ============================================
    initializeCharts();
    
    function initializeCharts() {
        // Bar Chart - Subject Averages
        const barChartCtx = document.getElementById('subjectBarChart');
        if (barChartCtx) {
            const data = JSON.parse(barChartCtx.dataset.chartData || '[]');
            const labels = JSON.parse(barChartCtx.dataset.chartLabels || '[]');
            
            new Chart(barChartCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Rata-rata Nilai',
                        data: data,
                        backgroundColor: 'rgba(37, 99, 235, 0.8)',
                        borderColor: 'rgba(37, 99, 235, 1)',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                stepSize: 10
                            }
                        }
                    }
                }
            });
        }
        
        // Pie Chart - Predikat Distribution
        const pieChartCtx = document.getElementById('predikatPieChart');
        if (pieChartCtx) {
            const data = JSON.parse(pieChartCtx.dataset.chartData || '[]');
            
            new Chart(pieChartCtx, {
                type: 'doughnut',
                data: {
                    labels: ['A', 'B', 'C', 'D'],
                    datasets: [{
                        data: data,
                        backgroundColor: [
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(37, 99, 235, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(239, 68, 68, 0.8)'
                        ],
                        borderColor: [
                            'rgba(16, 185, 129, 1)',
                            'rgba(37, 99, 235, 1)',
                            'rgba(245, 158, 11, 1)',
                            'rgba(239, 68, 68, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }
        
        // Mini Bar Chart - Student vs Class Average
        const miniChartCtx = document.getElementById('studentComparisonChart');
        if (miniChartCtx) {
            const studentData = JSON.parse(miniChartCtx.dataset.studentData || '[]');
            const classData = JSON.parse(miniChartCtx.dataset.classData || '[]');
            
            new Chart(miniChartCtx, {
                type: 'bar',
                data: {
                    labels: ['IPA', 'IPS', 'B. Indo', 'MTK', 'B. Ing'],
                    datasets: [
                        {
                            label: 'Nilai Siswa',
                            data: studentData,
                            backgroundColor: 'rgba(37, 99, 235, 0.8)',
                            borderColor: 'rgba(37, 99, 235, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Rata-rata Kelas',
                            data: classData,
                            backgroundColor: 'rgba(100, 116, 139, 0.5)',
                            borderColor: 'rgba(100, 116, 139, 1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });
        }
    }
    
    // ============================================
    // Number Input Validation (0-100)
    // ============================================
    const numberInputs = document.querySelectorAll('input[type="number"][min="0"][max="100"]');
    
    numberInputs.forEach(input => {
        input.addEventListener('blur', function() {
            let value = parseFloat(this.value);
            if (isNaN(value)) {
                this.value = '';
            } else if (value < 0) {
                this.value = 0;
            } else if (value > 100) {
                this.value = 100;
            }
        });
    });
    
    // ============================================
    // Sidebar Toggle (Mobile)
    // ============================================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
    }
    
    // ============================================
    // Auto-save Teacher Notes (Optional feature)
    // ============================================
    const notesTextarea = document.getElementById('catatanTextarea');
    const saveNotesBtn = document.getElementById('saveNotesBtn');
    const notesStatus = document.getElementById('notesStatus');
    
    if (notesTextarea && saveNotesBtn) {
        let autoSaveTimeout;
        
        notesTextarea.addEventListener('input', function() {
            clearTimeout(autoSaveTimeout);
            autoSaveTimeout = setTimeout(() => {
                if (notesStatus) {
                    notesStatus.textContent = 'Menyimpan...';
                    notesStatus.className = 'text-muted';
                }
            }, 1000);
        });
    }
    
});

/**
 * Show loading state on button
 */
function showLoading(button) {
    const originalText = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<span class="loading-spinner"></span> Memproses...';
    
    return {
        hide: () => {
            button.disabled = false;
            button.innerHTML = originalText;
        }
    };
}

/**
 * Show toast notification programmatically
 */
function showToast(message, type = 'success') {
    const toastContainer = document.querySelector('.toast-container') || createToastContainer();
    
    const toastHtml = `
        <div class="toast align-items-center text-white bg-${type} border-0 show" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    setTimeout(() => {
        const toast = toastContainer.lastElementChild;
        toast.remove();
    }, 3000);
}

/**
 * Create toast container if not exists
 */
function createToastContainer() {
    const container = document.createElement('div');
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

/**
 * Format number with thousand separator
 */
function formatNumber(num, decimals = 0) {
    return new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
    }).format(num);
}
