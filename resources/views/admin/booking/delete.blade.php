<div id="delete-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-2xl shadow-2xl p-0 max-w-md w-full mx-4 overflow-hidden">
        <div class="bg-blue-100 px-6 py-4 flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-200 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            </div>
            <h3 class="text-lg font-bold text-blue-800">Konfirmasi Hapus</h3>
        </div>
        <div class="px-6 py-5">
            <p id="delete-message" class="text-gray-600"></p>
        </div>
        <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3">
            <button type="button" onclick="closeDeleteModal()" class="px-5 py-2.5 bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-300 transition">Batal</button>
            <form id="delete-form" method="POST" class="inline">
                @csrf @method('DELETE')
                <button type="submit" class="px-5 py-2.5 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition shadow">Hapus</button>
            </form>
        </div>
    </div>
</div>

<div id="bulk-delete-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-2xl shadow-2xl p-0 max-w-md w-full mx-4 overflow-hidden">
        <div class="bg-blue-100 px-6 py-4 flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-200 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            </div>
            <h3 class="text-lg font-bold text-blue-800">Konfirmasi Hapus</h3>
        </div>
        <div class="px-6 py-5">
            <p id="bulk-delete-message" class="text-gray-600"></p>
        </div>
        <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3">
            <button type="button" onclick="closeBulkDeleteModal()" class="px-5 py-2.5 bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-300 transition">Batal</button>
            <form id="bulk-delete-form" action="{{ route('admin.booking.bulkDestroy') }}" method="POST" class="inline">
                @csrf
                <div id="bulk-ids-container"></div>
                <button type="submit" class="px-5 py-2.5 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition shadow">Hapus</button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function confirmDelete(url, name) {
        document.getElementById('delete-form').action = url;
        document.getElementById('delete-message').textContent = 'Apakah yakin untuk menghapus data "' + name + '"?';
        document.getElementById('delete-modal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('delete-modal').classList.add('hidden');
    }

    const checkAll = document.getElementById('check-all');
    const rowChecks = () => document.querySelectorAll('.row-check');

    function updateBulkBar() {
        const checked = document.querySelectorAll('.row-check:checked');
        document.getElementById('bulk-count').textContent = checked.length;
        document.getElementById('bulk-bar').classList.toggle('hidden', checked.length === 0);
    }

    checkAll?.addEventListener('change', function () {
        rowChecks().forEach(cb => cb.checked = this.checked);
        updateBulkBar();
    });

    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('row-check')) {
            updateBulkBar();
        }
    });

    function confirmBulkDelete() {
        const checked = document.querySelectorAll('.row-check:checked');
        const names = Array.from(checked).map(cb => '"' + cb.dataset.name + '"');
        const nameList = names.length > 3
            ? names.slice(0, 3).join(', ') + ', dan ' + (names.length - 3) + ' lainnya'
            : names.join(' dan ');

        document.getElementById('bulk-delete-message').textContent = 'Apakah yakin untuk menghapus data ' + nameList + '?';

        const container = document.getElementById('bulk-ids-container');
        container.innerHTML = '';

        checked.forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = cb.value;
            container.appendChild(input);
        });

        document.getElementById('bulk-delete-modal').classList.remove('hidden');
    }

    function closeBulkDeleteModal() {
        document.getElementById('bulk-delete-modal').classList.add('hidden');
    }
</script>
@endpush
