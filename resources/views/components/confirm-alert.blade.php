<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\components\confirm-alert.blade.php -->
<div id="confirmAlert" class="fixed inset-0 bg-black bg-opacity-50 z-[60] hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full shadow-2xl transform scale-95 transition-transform duration-200">
        <!-- Alert Icon -->
        <div class="p-6 text-center">
            <div id="alertIcon" class="mx-auto w-16 h-16 rounded-full flex items-center justify-center mb-4">
                <!-- Icon will be injected by JS -->
            </div>
            
            <!-- Title & Message -->
            <h3 id="alertTitle" class="text-xl font-semibold text-gray-900 mb-2">Konfirmasi</h3>
            <p id="alertMessage" class="text-gray-600 mb-6">Apakah Anda yakin?</p>
            
            <!-- Buttons -->
            <div class="flex gap-3">
                <button id="cancelBtn" 
                        class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                    Batal
                </button>
                <button id="confirmBtn" 
                        class="flex-1 px-4 py-3 rounded-lg text-white font-medium transition-colors">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Global Confirm Alert System
window.confirmAlert = {
    show: function(options = {}) {
        const modal = document.getElementById('confirmAlert');
        const icon = document.getElementById('alertIcon');
        const title = document.getElementById('alertTitle');
        const message = document.getElementById('alertMessage');
        const confirmBtn = document.getElementById('confirmBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        
        // Default options
        const config = {
            type: 'warning', // warning, danger, success, info
            title: 'Konfirmasi',
            message: 'Apakah Anda yakin?',
            confirmText: 'Ya, Lanjutkan',
            cancelText: 'Batal',
            onConfirm: () => {},
            onCancel: () => {}
        };
        
        // Merge options
        Object.assign(config, options);
        
        // Set content
        title.textContent = config.title;
        message.textContent = config.message;
        confirmBtn.textContent = config.confirmText;
        cancelBtn.textContent = config.cancelText;
        
        // Set icon and colors based on type
        const types = {
            warning: {
                icon: '⚠️',
                bgColor: 'bg-yellow-100',
                btnColor: 'bg-yellow-500 hover:bg-yellow-600'
            },
            danger: {
                icon: '🗑️',
                bgColor: 'bg-red-100',
                btnColor: 'bg-red-500 hover:bg-red-600'
            },
            success: {
                icon: '✅',
                bgColor: 'bg-green-100',
                btnColor: 'bg-[#2D4F2B] hover:bg-[#1E3A1C]'
            },
            info: {
                icon: 'ℹ️',
                bgColor: 'bg-blue-100',
                btnColor: 'bg-blue-500 hover:bg-blue-600'
            },
            logout: {
                icon: '🚪',
                bgColor: 'bg-[#2D4F2B]',
                btnColor: 'bg-[#2D4F2B] hover:bg-green-900'
            }
        };
        
        const typeConfig = types[config.type] || types.warning;
        
        // Set icon
        icon.innerHTML = `<span class="text-3xl">${typeConfig.icon}</span>`;
        icon.className = `mx-auto w-16 h-16 rounded-full flex items-center justify-center mb-4 ${typeConfig.bgColor}`;
        
        // Set button color
        confirmBtn.className = `flex-1 px-4 py-3 rounded-lg text-white font-medium transition-colors ${typeConfig.btnColor}`;
        
        // Event listeners
        const handleConfirm = () => {
            config.onConfirm();
            this.hide();
        };
        
        const handleCancel = () => {
            config.onCancel();
            this.hide();
        };
        
        // Remove old listeners and add new ones
        confirmBtn.replaceWith(confirmBtn.cloneNode(true));
        cancelBtn.replaceWith(cancelBtn.cloneNode(true));
        
        document.getElementById('confirmBtn').addEventListener('click', handleConfirm);
        document.getElementById('cancelBtn').addEventListener('click', handleCancel);
        
        // Show modal
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.querySelector('.bg-white').classList.remove('scale-95');
            modal.querySelector('.bg-white').classList.add('scale-100');
        }, 10);
    },
    
    hide: function() {
        const modal = document.getElementById('confirmAlert');
        modal.querySelector('.bg-white').classList.add('scale-95');
        modal.querySelector('.bg-white').classList.remove('scale-100');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }
};

// Close when clicking outside
document.getElementById('confirmAlert').addEventListener('click', function(e) {
    if (e.target === this) {
        window.confirmAlert.hide();
    }
});
</script>