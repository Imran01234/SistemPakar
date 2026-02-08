// script.js - JavaScript untuk Sistem Pakar Epilepsi

document.addEventListener('DOMContentLoaded', function() {
    // Get all checkboxes
    const checkboxes = document.querySelectorAll('input[type="checkbox"][name="gejala[]"]');
    const form = document.getElementById('diagnosisForm');
    const submitBtn = form.querySelector('.btn-primary');
    const totalGejala = checkboxes.length; // Total 13 gejala
    
    // Disable submit button on page load
    submitBtn.disabled = true;
    submitBtn.style.opacity = '0.5';
    submitBtn.style.cursor = 'not-allowed';
    
    // Create counter element
    const counterDiv = document.createElement('div');
    counterDiv.id = 'gejalaCounter';
    counterDiv.style.cssText = `
        text-align: center;
        padding: 1rem;
        margin: 1rem 0;
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        border-radius: 0.75rem;
        border: 2px solid #f59e0b;
        font-weight: 600;
        color: #92400e;
        font-size: 1.1rem;
    `;
    counterDiv.innerHTML = `📋 Gejala yang dipilih: <span id="counterNum">0</span>/${totalGejala} (Harus pilih SEMUA untuk diagnosa)`;
    
    // Insert counter before button group
    const buttonGroup = document.querySelector('.button-group');
    buttonGroup.parentNode.insertBefore(counterDiv, buttonGroup);
    
    // Function to check if all symptoms are selected
    function checkAllSelected() {
        const checkedCount = document.querySelectorAll('input[type="checkbox"][name="gejala[]"]:checked').length;
        document.getElementById('counterNum').textContent = checkedCount;
        
        // Update counter color based on progress
        if (checkedCount === 0) {
            counterDiv.style.background = 'linear-gradient(135deg, #fee2e2, #fecaca)';
            counterDiv.style.borderColor = '#ef4444';
        } else if (checkedCount < totalGejala) {
            counterDiv.style.background = 'linear-gradient(135deg, #fef3c7, #fde68a)';
            counterDiv.style.borderColor = '#f59e0b';
        } else {
            counterDiv.style.background = 'linear-gradient(135deg, #d1fae5, #a7f3d0)';
            counterDiv.style.borderColor = '#10b981';
            counterDiv.innerHTML = `✅ Semua gejala dipilih: <span id="counterNum">${checkedCount}</span>/${totalGejala} - Siap diagnosa!`;
        }
        
        // Enable/disable submit button
        if (checkedCount === totalGejala) {
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
            submitBtn.style.cursor = 'pointer';
            submitBtn.style.transform = 'scale(1.02)';
        } else {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.5';
            submitBtn.style.cursor = 'not-allowed';
            submitBtn.style.transform = 'scale(1)';
        }
    }
    
    // Add event listener to each checkbox
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const gejalaId = this.value;
            const cfSelect = document.getElementById('cf_' + gejalaId);
            
            if (this.checked) {
                // Enable CF select when checkbox is checked
                cfSelect.disabled = false;
                cfSelect.style.borderColor = 'var(--primary)';
                
                // Add animation
                cfSelect.parentElement.style.animation = 'fadeInRight 0.3s ease-out';
            } else {
                // Disable CF select when checkbox is unchecked
                cfSelect.disabled = true;
                cfSelect.value = '1.0'; // Reset to default
                cfSelect.style.borderColor = 'var(--border)';
            }
            
            // Check if all symptoms are selected
            checkAllSelected();
        });
    });
    
    // Initial check
    checkAllSelected();
    
    // Form validation
    form.addEventListener('submit', function(e) {
        const checkedCheckboxes = document.querySelectorAll('input[type="checkbox"][name="gejala[]"]:checked');
        
        // Validasi: HARUS semua 13 gejala dipilih
        if (checkedCheckboxes.length < totalGejala) {
            e.preventDefault();
            alert(`⚠️ WAJIB pilih SEMUA ${totalGejala} gejala!\n\nAnda baru memilih ${checkedCheckboxes.length} gejala.\nMasih kurang ${totalGejala - checkedCheckboxes.length} gejala lagi.`);
            
            // Scroll to first unchecked symptom
            const firstUnchecked = document.querySelector('input[type="checkbox"][name="gejala[]"]:not(:checked)');
            if (firstUnchecked) {
                firstUnchecked.closest('.symptom-group').scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstUnchecked.closest('.symptom-group').style.background = '#fee2e2';
                setTimeout(() => {
                    firstUnchecked.closest('.symptom-group').style.background = '';
                }, 2000);
            }
            return false;
        }
        
        // Validate CF values for checked symptoms
        let hasInvalidCF = false;
        checkedCheckboxes.forEach(checkbox => {
            const gejalaId = checkbox.value;
            const cfSelect = document.getElementById('cf_' + gejalaId);
            
            if (cfSelect.value === '0' || cfSelect.value === '') {
                hasInvalidCF = true;
            }
        });
        
        if (hasInvalidCF) {
            e.preventDefault();
            alert('⚠️ Mohon pilih tingkat keyakinan untuk semua gejala yang dipilih!');
            return false;
        }
        
        // Show loading state
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span>⏳</span> Sedang Memproses...';
        submitBtn.disabled = true;
        
        // Allow form to submit
        return true;
    });
    
    // Reset form handler
    form.addEventListener('reset', function() {
        // Reset all CF selects
        const allCfSelects = document.querySelectorAll('.cf-select');
        allCfSelects.forEach(select => {
            select.disabled = true;
            select.value = '1.0';
            select.style.borderColor = 'var(--border)';
        });
        
        // Reset button state
        setTimeout(() => {
            checkAllSelected();
        }, 100);
    });
    
    // Add animation keyframes dynamically
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .btn-primary {
            transition: all 0.3s ease !important;
        }
    `;
    document.head.appendChild(style);
    
    // Add smooth scroll behavior
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add tooltip for CF values
    const cfSelects = document.querySelectorAll('.cf-select');
    cfSelects.forEach(select => {
        select.addEventListener('change', function() {
            const value = parseFloat(this.value);
            let tooltip = '';
            
            if (value === 0.2) {
                tooltip = 'Anda sangat tidak yakin gejala ini ada';
            } else if (value === 0.4) {
                tooltip = 'Anda tidak yakin gejala ini ada';
            } else if (value === 0.6) {
                tooltip = 'Anda cukup yakin gejala ini ada';
            } else if (value === 0.8) {
                tooltip = 'Anda yakin gejala ini ada';
            } else if (value === 1.0) {
                tooltip = 'Anda sangat yakin gejala ini ada';
            }
            
            this.title = tooltip;
        });
    });
});

// Helper function to show notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${type === 'error' ? '#fee2e2' : '#dbeafe'};
        border: 2px solid ${type === 'error' ? '#ef4444' : '#0ea5e9'};
        border-radius: 0.5rem;
        color: ${type === 'error' ? '#991b1b' : '#1e40af'};
        font-weight: 600;
        z-index: 1000;
        animation: slideInRight 0.3s ease-out;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Add animation for notification
const notifStyle = document.createElement('style');
notifStyle.textContent = `
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100%);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideOutRight {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(100%);
        }
    }
`;
document.head.appendChild(notifStyle);