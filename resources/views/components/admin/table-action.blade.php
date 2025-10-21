@php
    $itemId = $item->id;

    $itemName = data_get($item, 'translations.0.nama') ??
                data_get($item, 'nama') ??
                data_get($item, 'judul') ??
                data_get($item, 'title') ?? 'item ini';
@endphp

<!-- ✅ Fix: Remove flex, keep standard td styling -->
<td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
    <!-- ✅ Add wrapper div dengan proper spacing -->
    <div class="flex items-center justify-center space-x-2">
        @foreach($actions as $action)
            @php
                $actionType = $action['type'] ?? 'button';
            @endphp

            @if($actionType === 'status_update')
                {{-- Status Update Actions - NEW --}}
                @if($action['status'] === 'lunas' && $item->status !== 'lunas')
                    <button onclick="updateTransaksiStatus({{ $itemId }}, 'lunas')"
                            class="{{ $action['class'] }} inline-flex items-center justify-center"
                            title="{{ $action['title'] }}">
                        {!! $action['icon'] !!}
                    </button>
                @elseif($action['status'] === 'canceled' && $item->status !== 'canceled')
                    <button onclick="updateTransaksiStatus({{ $itemId }}, 'canceled')"
                            class="{{ $action['class'] }} inline-flex items-center justify-center"
                            title="{{ $action['title'] }}">
                        {!! $action['icon'] !!}
                    </button>
                @endif

            @elseif($actionType === 'view')
                <!-- ✅ View - Fixed Route -->
                <a href="{{ route($action['route'] ?? 'admin.'.$entityName.'.show', $itemId) }}"
                   class="{{ $action['class'] }} inline-flex items-center justify-center"
                   title="{{ $action['title'] }}">
                    {!! $action['icon'] !!}
                </a>

            @elseif($actionType === 'edit')
                <!-- ✅ Edit - Fixed Route -->
                <a href="{{ route($action['route'] ?? 'admin.'.$entityName.'.edit', $itemId) }}"
                   class="{{ $action['class'] }} inline-flex items-center justify-center"
                   title="{{ $action['title'] }}">
                    {!! $action['icon'] !!}
                </a>

            @elseif($actionType === 'delete')
                <!-- ✅ Delete - Use Confirm Alert Component -->
                <button class="{{ $action['class'] }} delete-btn inline-flex items-center justify-center"
                        title="{{ $action['title'] }}"
                        data-id="{{ $itemId }}"
                        data-name="{{ $itemName }}"
                        data-entity="{{ $entityName }}"
                        data-delete-url="{{ route($action['delete_route'] ?? 'admin.'.$entityName.'.destroy', $itemId) }}">
                    {!! $action['icon'] !!}
                </button>
            @endif
        @endforeach
    </div>
</td>

<!-- ✅ Delete Handler Script - Use Alert Component -->
<script>
document.addEventListener('click', function(e) {
    if (e.target.closest('.delete-btn')) {
        const btn = e.target.closest('.delete-btn');
        const id = btn.dataset.id;
        const name = btn.dataset.name;
        const entity = btn.dataset.entity;
        const deleteUrl = btn.dataset.deleteUrl;

        const entityTitle = entity.charAt(0).toUpperCase() + entity.slice(1);

        // ✅ Use Confirm Alert Component
        window.confirmAlert.show({
            type: 'danger',
            title: `Hapus ${entityTitle}`,
            message: `Yakin ingin menghapus "${name}"? Data yang dihapus tidak dapat dikembalikan!`,
            confirmText: 'Ya, Hapus!',
            cancelText: 'Batal',
            onConfirm: () => {
                // Create and submit form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;
                form.style.display = 'none';

                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);

                // Add DELETE method
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                form.appendChild(methodField);

                document.body.appendChild(form);
                form.submit();
            },
            onCancel: () => {
                console.log('Delete cancelled');
            }
        });
    }
});
</script>
