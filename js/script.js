/* ============================================
   Portal Berita - Premium Custom JavaScript
   ============================================ */

const PortalBerita = {
    // Initialize
    init: function() {
        this.setupEventListeners();
        this.setupTooltips();
        this.initAccessibilitySettings();
        this.startClock();
    },

    // Setup Event Listeners
    setupEventListeners: function() {
        // Delete button
        document.querySelectorAll('[data-delete]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.confirmDelete(btn.dataset.delete);
            });
        });

        // Search Form Validation
        const searchForms = document.querySelectorAll('form');
        searchForms.forEach(form => {
            const input = form.querySelector('input[name="cari"]');
            if (input) {
                form.addEventListener('submit', (e) => {
                    if (input.value.trim() === '') {
                        e.preventDefault();
                        this.showAlert('Masukkan kata kunci pencarian terlebih dahulu.', 'info');
                    }
                });
            }
        });

        // Image Preview in Tambah/Edit page
        const imageInput = document.querySelector('input[type="url"]#gambar');
        if (imageInput) {
            imageInput.addEventListener('change keyup', (e) => {
                this.previewImage(e.target.value);
            });
            // Initial preview if value exists
            if (imageInput.value) {
                this.previewImage(imageInput.value);
            }
        }

        // Accessibility Floating Panel toggling
        const accToggleBtn = document.querySelector('#btnAccessibility');
        const accPanel = document.querySelector('#accessibilityPanel');
        const accCloseBtn = document.querySelector('#accPanelClose');

        if (accToggleBtn && accPanel) {
            accToggleBtn.addEventListener('click', (e) => {
                e.preventDefault();
                accPanel.classList.toggle('active');
            });
        }

        if (accCloseBtn && accPanel) {
            accCloseBtn.addEventListener('click', (e) => {
                e.preventDefault();
                accPanel.classList.remove('active');
            });
        }

        // Close panel when clicking outside
        document.addEventListener('click', (e) => {
            if (accPanel && accPanel.classList.contains('active')) {
                if (!accPanel.contains(e.target) && !accToggleBtn.contains(e.target)) {
                    accPanel.classList.remove('active');
                }
            }
        });

        // Floating Contact Button & Modal
        const floatingContactBtn = document.querySelector('#btnFloatingContact');
        const contactModal = document.querySelector('#contactModal');
        const contactModalClose = document.querySelector('#contactModalClose');
        const contactCancel = document.querySelector('#contactCancel');

        if (floatingContactBtn && contactModal) {
            floatingContactBtn.addEventListener('click', (e) => {
                e.preventDefault();
                contactModal.classList.add('active');
            });
        }

        const closeModal = () => {
            if (contactModal) {
                contactModal.classList.remove('active');
            }
        };

        if (contactModalClose) {
            contactModalClose.addEventListener('click', closeModal);
        }
        if (contactCancel) {
            contactCancel.addEventListener('click', closeModal);
        }
        if (contactModal) {
            contactModal.addEventListener('click', (e) => {
                if (e.target === contactModal) {
                    closeModal();
                }
            });
        }

        // Handle contact form submission (mock request)
        const contactForm = document.querySelector('#contactForm');
        if (contactForm) {
            contactForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const nama = document.querySelector('#contactNama').value;
                const pesan = document.querySelector('#contactPesan').value;

                if (nama && pesan) {
                    this.showAlert(`Terima kasih <strong>${nama}</strong>! Pesan/Aduan Anda berhasil dikirim.`, 'success');
                    closeModal();
                    contactForm.reset();
                } else {
                    alert('Mohon isi nama dan pesan Anda.');
                }
            });
        }
    },

    // Initialize Accessibility settings from localStorage
    initAccessibilitySettings: function() {
        const body = document.body;

        // 1. Text Size
        const savedTextSize = localStorage.getItem('pb-text-size') || 'medium';
        this.applyTextSize(savedTextSize);

        const textSizeButtons = document.querySelectorAll('[data-acc-size]');
        textSizeButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const size = btn.dataset.accSize;
                this.applyTextSize(size);
                textSizeButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });

        // Sync initial button state
        const initialSizeBtn = document.querySelector(`[data-acc-size="${savedTextSize}"]`);
        if (initialSizeBtn) {
            initialSizeBtn.classList.add('active');
        }

        // 2. Contrast Themes
        const savedContrast = localStorage.getItem('pb-contrast') || 'normal';
        this.applyContrast(savedContrast);

        const contrastButtons = document.querySelectorAll('[data-acc-contrast]');
        contrastButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const contrast = btn.dataset.accContrast;
                this.applyContrast(contrast);
                contrastButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });

        // Sync initial button state
        const initialContrastBtn = document.querySelector(`[data-acc-contrast="${savedContrast}"]`);
        if (initialContrastBtn) {
            initialContrastBtn.classList.add('active');
        }
    },

    // Apply Text Size Class
    applyTextSize: function(size) {
        const body = document.body;
        body.classList.remove('font-size-sm', 'font-size-lg');
        
        if (size === 'small') {
            body.classList.add('font-size-sm');
        } else if (size === 'large') {
            body.classList.add('font-size-lg');
        }
        localStorage.setItem('pb-text-size', size);
    },

    // Apply Contrast/Dark Mode Themes
    applyContrast: function(contrast) {
        const body = document.body;
        body.classList.remove('high-contrast', 'dark-theme');

        if (contrast === 'dark') {
            body.classList.add('dark-theme');
        } else if (contrast === 'high') {
            body.classList.add('high-contrast');
        }
        localStorage.setItem('pb-contrast', contrast);
    },

    // Digital Clock in Top Bar
    startClock: function() {
        const timeDisplay = document.querySelector('#digitalClock');
        if (timeDisplay) {
            const updateClock = () => {
                const now = new Date();
                const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                
                const dayName = days[now.getDay()];
                const date = now.getDate();
                const monthName = months[now.getMonth()];
                const year = now.getFullYear();
                
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');
                
                timeDisplay.innerHTML = `<i class="far fa-calendar-alt me-1"></i> ${dayName}, ${date} ${monthName} ${year} | <i class="far fa-clock ms-1 me-1"></i> ${hours}:${minutes}:${seconds}`;
            };
            
            updateClock();
            setInterval(updateClock, 1000);
        }
    },

    // Confirm Delete
    confirmDelete: function(id) {
        if (confirm('Apakah Anda yakin ingin menghapus berita ini? Tindakan ini tidak dapat dibatalkan.')) {
            this.deleteArticle(id);
        }
    },

    // Delete Article via AJAX
    deleteArticle: function(id) {
        fetch('process.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=delete&id=' + encodeURIComponent(id)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.showAlert('Berita berhasil dihapus!', 'success');
                setTimeout(() => {
                    // Check if on detail page or index page
                    if (window.location.pathname.includes('detail.php')) {
                        window.location.href = 'index.php';
                    } else {
                        location.reload();
                    }
                }, 1000);
            } else {
                this.showAlert('Gagal menghapus berita: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            this.showAlert('Terjadi kesalahan saat menghapus berita.', 'error');
        });
    },

    // Preview Image
    previewImage: function(url) {
        const preview = document.querySelector('#previewGambar');
        if (preview) {
            if (url) {
                preview.src = url;
                preview.style.display = 'block';
                preview.onerror = function() {
                    this.style.display = 'none';
                };
            } else {
                preview.style.display = 'none';
            }
        }
    },

    // Setup Tooltips (Bootstrap)
    setupTooltips: function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    },

    // Show Custom Alert
    showAlert: function(message, type = 'info') {
        const alertClass = type === 'success' ? 'alert-success' : 
                          type === 'error' ? 'alert-danger' : 'alert-info';
        
        const iconClass = type === 'success' ? 'fas fa-check-circle' : 
                         type === 'error' ? 'fas fa-exclamation-circle' : 'fas fa-info-circle';
        
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show shadow-md rounded-lg mb-4" role="alert" style="animation: slideUp 0.3s ease;">
                <i class="${iconClass} me-2"></i> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;

        const container = document.querySelector('.container.main-content-area') || document.querySelector('.container');
        if (container) {
            const alertDiv = document.createElement('div');
            alertDiv.innerHTML = alertHtml;
            container.insertBefore(alertDiv.firstElementChild, container.firstChild);
            
            // Auto dismiss after 5 seconds
            setTimeout(() => {
                const activeAlert = container.querySelector('.alert');
                if (activeAlert) {
                    const bsAlert = new bootstrap.Alert(activeAlert);
                    bsAlert.close();
                }
            }, 5000);
        }
    }
};

// Initialize on DOM Ready
document.addEventListener('DOMContentLoaded', function() {
    PortalBerita.init();
});
