/**
 * Admin Dashboard JavaScript Functions
 * Handles attendance control, reset operations, and modal interactions
 */

class AdminDashboard {
    constructor() {
        this.initializeEventListeners();
        this.setupModals();
        this.logInitialization();
    }

    /**
     * Initialize all event listeners
     */
    initializeEventListeners() {
        // Toggle status button
        const toggleBtn = document.getElementById('toggleStatus');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', this.handleToggleStatus.bind(this));
        }

        // Mark tidak hadir button
        const markTidakHadirBtn = document.getElementById('markTidakHadirBtn');
        if (markTidakHadirBtn) {
            markTidakHadirBtn.addEventListener('click', this.handleMarkTidakHadir.bind(this));
        }

        // Reset buttons
        const resetAllBtn = document.getElementById('resetAllBtn');
        const resetDateRangeBtn = document.getElementById('resetDateRangeBtn');
        
        if (resetAllBtn) {
            resetAllBtn.addEventListener('click', () => {
                console.log('Reset all button clicked');
                this.showResetAllModal();
            });
        }
        
        if (resetDateRangeBtn) {
            resetDateRangeBtn.addEventListener('click', () => {
                console.log('Reset date range button clicked');
                this.showResetDateRangeModal();
            });
        }

        // Close modal when clicking outside
        window.addEventListener('click', (event) => {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        });
    }

    /**
     * Setup modal functionality
     */
    setupModals() {
        // Make modal functions globally available
        window.showResetAllModal = this.showResetAllModal.bind(this);
        window.showResetDateRangeModal = this.showResetDateRangeModal.bind(this);
        window.closeModal = this.closeModal.bind(this);
        window.confirmResetAll = this.confirmResetAll.bind(this);
        window.confirmResetDateRange = this.confirmResetDateRange.bind(this);
    }

    /**
     * Handle attendance status toggle
     */
    async handleToggleStatus() {
        const toggleBtn = document.getElementById('toggleStatus');
        const statusMessage = document.getElementById('statusMessage');
        
        if (!toggleBtn || !statusMessage) {
            console.error('Toggle button or status message not found');
            return;
        }

        try {
            console.log('Starting toggle status...');
            console.log('CSRF Token:', this.getCsrfToken());
            
            toggleBtn.disabled = true;
            toggleBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';

            const response = await fetch('/admin/toggle-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.getCsrfToken()
                }
            });

            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);

            const data = await response.json();
            console.log('Response data:', data);
            
            if (data.success) {
                statusMessage.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                
                // Update button appearance
                if (data.status) {
                    toggleBtn.classList.remove('btn-success');
                    toggleBtn.classList.add('btn-danger');
                    toggleBtn.innerHTML = '<i class="fas fa-times mr-2"></i>Tutup Presensi';
                } else {
                    toggleBtn.classList.remove('btn-danger');
                    toggleBtn.classList.add('btn-success');
                    toggleBtn.innerHTML = '<i class="fas fa-check mr-2"></i>Buka Presensi';
                }
            } else {
                statusMessage.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan</div>';
            }
        } catch (error) {
            console.error('Error toggling status:', error);
            console.error('Error details:', {
                message: error.message,
                stack: error.stack
            });
            statusMessage.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan saat mengubah status: ' + error.message + '</div>';
        } finally {
            toggleBtn.disabled = false;
        }
    }

    /**
     * Handle mark tidak hadir functionality
     */
    async handleMarkTidakHadir() {
        const markTidakHadirBtn = document.getElementById('markTidakHadirBtn');
        const markTidakHadirMessage = document.getElementById('markTidakHadirMessage');
        
        if (!markTidakHadirBtn || !markTidakHadirMessage) return;

        if (!confirm('Apakah Anda yakin ingin menandai semua siswa yang tidak hadir sebagai tidak hadir?')) {
            return;
        }

        try {
            markTidakHadirBtn.disabled = true;
            markTidakHadirBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';

            const response = await fetch('/admin/mark-absent-as-tidak-hadir', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.getCsrfToken()
                }
            });

            const data = await response.json();
            
            if (data.success) {
                markTidakHadirMessage.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                // Reload page after 2 seconds to show updated statistics
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                markTidakHadirMessage.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
            }
        } catch (error) {
            console.error('Error marking tidak hadir:', error);
            markTidakHadirMessage.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan saat menandai tidak hadir</div>';
        } finally {
            markTidakHadirBtn.disabled = false;
            markTidakHadirBtn.innerHTML = '<i class="fas fa-times mr-2"></i>Tandai Siswa Tidak Hadir';
        }
    }

    /**
     * Show reset all data modal
     */
    showResetAllModal() {
        console.log('showResetAllModal function called');
        const modal = document.getElementById('resetAllModal');
        if (modal) {
            modal.style.display = 'block';
            console.log('Modal should be visible now');
            // Focus on password input
            const passwordInput = document.getElementById('resetAllPassword');
            if (passwordInput) {
                passwordInput.focus();
            }
        } else {
            console.error('Modal element not found');
        }
    }

    /**
     * Show reset date range modal
     */
    showResetDateRangeModal() {
        console.log('showResetDateRangeModal function called');
        const startDate = document.getElementById('resetStartDate').value;
        const endDate = document.getElementById('resetEndDate').value;
        
        if (!startDate || !endDate) {
            alert('Silakan pilih rentang tanggal terlebih dahulu.');
            return;
        }
        
        document.getElementById('dateRangeText').textContent = `${startDate} sampai ${endDate}`;
        
        const modal = document.getElementById('resetDateRangeModal');
        if (modal) {
            modal.style.display = 'block';
            console.log('Date range modal should be visible now');
            // Focus on password input
            const passwordInput = document.getElementById('resetDateRangePassword');
            if (passwordInput) {
                passwordInput.focus();
            }
        } else {
            console.error('Date range modal element not found');
        }
    }

    /**
     * Close modal by ID
     */
    closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'none';
        }
    }

    /**
     * Confirm reset all data
     */
    async confirmResetAll() {
        const password = document.getElementById('resetAllPassword').value;
        
        if (!password) {
            alert('Silakan masukkan password admin.');
            return;
        }

        const resetAllMessage = document.getElementById('resetAllMessage');
        resetAllMessage.innerHTML = '<div class="alert alert-info"><i class="fas fa-spinner fa-spin mr-2"></i>Sedang memproses reset semua data presensi...</div>';

        try {
            // Create form data
            const formData = new FormData();
            formData.append('admin_password', password);
            formData.append('_token', this.getCsrfToken());

            const response = await fetch('/admin/reset-all-to-zero', {
                method: 'POST',
                body: formData
            });

            if (response.redirected) {
                window.location.href = response.url;
                return;
            }

            const data = await response.text();
            
            if (data.includes('success')) {
                resetAllMessage.innerHTML = '<div class="alert alert-success"><i class="fas fa-check mr-2"></i>Reset semua data presensi berhasil! Halaman akan di-refresh dalam 3 detik...</div>';
                this.closeModal('resetAllModal');
                document.getElementById('resetAllPassword').value = '';
                setTimeout(() => {
                    location.reload();
                }, 3000);
            } else if (data.includes('Password admin salah')) {
                resetAllMessage.innerHTML = '<div class="alert alert-danger"><i class="fas fa-times mr-2"></i>Password admin salah! Operasi tidak diizinkan.</div>';
            } else {
                resetAllMessage.innerHTML = '<div class="alert alert-danger"><i class="fas fa-times mr-2"></i>Gagal melakukan reset semua data presensi. Silakan coba lagi.</div>';
            }
        } catch (error) {
            console.error('Error resetting all attendance:', error);
            resetAllMessage.innerHTML = '<div class="alert alert-danger"><i class="fas fa-times mr-2"></i>Terjadi kesalahan saat melakukan reset semua data presensi. Silakan coba lagi.</div>';
        }
    }

    /**
     * Confirm reset date range
     */
    async confirmResetDateRange() {
        const password = document.getElementById('resetDateRangePassword').value;
        const startDate = document.getElementById('resetStartDate').value;
        const endDate = document.getElementById('resetEndDate').value;
        
        if (!password) {
            alert('Silakan masukkan password admin.');
            return;
        }

        const resetAllMessage = document.getElementById('resetAllMessage');
        resetAllMessage.innerHTML = '<div class="alert alert-info"><i class="fas fa-spinner fa-spin mr-2"></i>Sedang memproses reset data presensi rentang tanggal...</div>';

        try {
            // Create form data
            const formData = new FormData();
            formData.append('admin_password', password);
            formData.append('start_date', startDate);
            formData.append('end_date', endDate);
            formData.append('_token', this.getCsrfToken());

            const response = await fetch('/admin/reset-all-to-zero', {
                method: 'POST',
                body: formData
            });

            if (response.redirected) {
                window.location.href = response.url;
                return;
            }

            const data = await response.text();
            
            if (data.includes('success')) {
                resetAllMessage.innerHTML = '<div class="alert alert-success"><i class="fas fa-check mr-2"></i>Reset data presensi rentang tanggal berhasil! Halaman akan di-refresh dalam 3 detik...</div>';
                this.closeModal('resetDateRangeModal');
                document.getElementById('resetDateRangePassword').value = '';
                setTimeout(() => {
                    location.reload();
                }, 3000);
            } else if (data.includes('Password admin salah')) {
                resetAllMessage.innerHTML = '<div class="alert alert-danger"><i class="fas fa-times mr-2"></i>Password admin salah! Operasi tidak diizinkan.</div>';
            } else {
                resetAllMessage.innerHTML = '<div class="alert alert-danger"><i class="fas fa-times mr-2"></i>Gagal melakukan reset data presensi rentang tanggal. Silakan coba lagi.</div>';
            }
        } catch (error) {
            console.error('Error resetting date range:', error);
            resetAllMessage.innerHTML = '<div class="alert alert-danger"><i class="fas fa-times mr-2"></i>Terjadi kesalahan saat melakukan reset data presensi rentang tanggal. Silakan coba lagi.</div>';
        }
    }

    /**
     * Get CSRF token from meta tag
     */
    getCsrfToken() {
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        const token = metaTag ? metaTag.getAttribute('content') : '';
        console.log('CSRF Token found:', token ? 'Yes' : 'No', 'Token:', token);
        return token;
    }

    /**
     * Log initialization status
     */
    logInitialization() {
        console.log('Admin Dashboard initialized successfully');
        console.log('Available functions:', {
            showResetAllModal: typeof this.showResetAllModal,
            showResetDateRangeModal: typeof this.showResetDateRangeModal,
            confirmResetAll: typeof this.confirmResetAll,
            confirmResetDateRange: typeof this.confirmResetDateRange,
            closeModal: typeof this.closeModal
        });
        
        // Test if elements exist
        console.log('Toggle elements check:', {
            toggleStatus: !!document.getElementById('toggleStatus'),
            statusMessage: !!document.getElementById('statusMessage')
        });
        
        console.log('Modal elements check:', {
            resetAllModal: !!document.getElementById('resetAllModal'),
            resetDateRangeModal: !!document.getElementById('resetDateRangeModal'),
            resetStartDate: !!document.getElementById('resetStartDate'),
            resetEndDate: !!document.getElementById('resetEndDate'),
            resetAllBtn: !!document.getElementById('resetAllBtn'),
            resetDateRangeBtn: !!document.getElementById('resetDateRangeBtn')
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    new AdminDashboard();
});
