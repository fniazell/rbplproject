// ============================================
// SISTEM LOGISTIK - Main JavaScript
// ============================================

// Toast Notification
function showToast(message, type = 'info') {
    const existing = document.querySelector('.toast');
    if (existing) existing.remove();
    
    const icons = { success: '✓', error: '✕', warning: '⚠', info: 'ℹ' };
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<span>${icons[type] || icons.info}</span><span>${message}</span>`;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'toastIn 0.3s reverse';
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

// File Upload Handler
function initUploadZone(zoneId, inputId, onFile) {
    const zone = document.getElementById(zoneId);
    const input = document.getElementById(inputId);
    if (!zone || !input) return;

    zone.addEventListener('click', () => input.click());
    
    zone.addEventListener('dragover', (e) => {
        e.preventDefault();
        zone.classList.add('dragover');
    });
    
    zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
    
    zone.addEventListener('drop', (e) => {
        e.preventDefault();
        zone.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if (files.length > 0) handleFile(files[0], zone, onFile);
    });
    
    input.addEventListener('change', (e) => {
        if (e.target.files.length > 0) handleFile(e.target.files[0], zone, onFile);
    });
}

function handleFile(file, zone, callback) {
    const maxSize = 10 * 1024 * 1024;
    const allowed = ['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                     'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                     'text/csv', 'application/xml', 'text/xml'];
    
    if (file.size > maxSize) {
        showToast('File terlalu besar. Maksimal 10MB.', 'error');
        return;
    }
    
    const ext = file.name.split('.').pop().toLowerCase();
    const allowedExts = ['pdf','docx','xlsx','csv','xml'];
    if (!allowedExts.includes(ext)) {
        showToast('Format tidak valid. Gunakan PDF, DOCX, XLSX, CSV, atau XML.', 'error');
        return;
    }
    
    // Update zone display
    zone.innerHTML = `
        <div class="upload-icon">📄</div>
        <div class="upload-text">
            <strong>${file.name}</strong><br>
            <span>${(file.size / 1024 / 1024).toFixed(2)} MB</span>
        </div>
    `;
    
    if (callback) callback(file);
}

// Confirm dialog
function confirmAction(message, callback) {
    if (confirm(message)) callback();
}

// Format date
function formatDate(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric' });
}

// Table row search
function initSearch(inputId, tableId, columns) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    if (!input || !table) return;
    
    input.addEventListener('input', function() {
        const q = this.value.toLowerCase();
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const text = (columns || []).map(i => {
                const cell = row.cells[i];
                return cell ? cell.textContent.toLowerCase() : '';
            }).join(' ');
            row.style.display = text.includes(q) ? '' : 'none';
        });
    });
}

// Auto-dismiss alerts
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert[data-auto-dismiss]');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.4s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 400);
        }, parseInt(alert.dataset.autoDismiss) || 4000);
    });

    // Active nav highlight
    const currentPath = window.location.pathname.split('/').pop();
    document.querySelectorAll('.nav-item').forEach(item => {
        const href = item.getAttribute('href');
        if (href && href === currentPath) {
            item.classList.add('active');
        }
    });
});
