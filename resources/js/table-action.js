// Table Actions Handler
class TableActions {
    constructor() {
        this.init();
    }

    init() {
        // Checkbox functionality
        this.initCheckboxes();
        
        // Action button handlers
        this.initActionButtons();
        
        // Bulk actions
        this.initBulkActions();
    }

    initCheckboxes() {
        const selectAllCheckbox = document.getElementById('select-all');
        const rowCheckboxes = document.querySelectorAll('.row-checkbox');

        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function () {
                rowCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });
        }

        rowCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = checkedBoxes.length === rowCheckboxes.length;
                    selectAllCheckbox.indeterminate = checkedBoxes.length > 0 && checkedBoxes.length < rowCheckboxes.length;
                }
            });
        });
    }

    initActionButtons() {
        // Handle dynamic action buttons (jika ada yang pakai JavaScript)
        document.addEventListener('click', function(e) {
            if (e.target.closest('.dt-action')) {
                const btn = e.target.closest('.dt-action');
                const action = btn.dataset.action;
                const id = btn.dataset.id;
                const entity = btn.dataset.entity;
                
                switch(action) {
                    case 'view':
                        window.location.href = `/admin/${entity}/${id}`;
                        break;
                    case 'edit':
                        window.location.href = `/admin/${entity}/${id}/edit`;
                        break;
                }
            }
        });
    }

    initBulkActions() {
        // Bulk delete functionality
        window.bulkDeleteSelected = () => {
            const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
            
            if (checkedBoxes.length === 0) {
                window.confirmAlert.show({
                    type: 'info',
                    title: 'Tidak Ada Pilihan',
                    message: 'Silakan pilih item yang ingin dihapus terlebih dahulu.',
                    confirmText: 'OK',
                    cancelText: '',
                    onConfirm: () => {}
                });
                return;
            }

            const confirmText = checkedBoxes.length === 1 ? 
                'Yakin ingin menghapus 1 item yang dipilih?' : 
                `Yakin ingin menghapus ${checkedBoxes.length} item yang dipilih?`;

            window.confirmAlert.show({
                type: 'danger',
                title: 'Hapus Multiple Item',
                message: confirmText + '\n\nData yang dihapus tidak dapat dikembalikan!',
                confirmText: 'Ya, Hapus Semua!',
                cancelText: 'Batal',
                onConfirm: () => {
                    // Submit bulk delete form
                    console.log('Bulk delete confirmed');
                }
            });
        };
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    new TableActions();
});