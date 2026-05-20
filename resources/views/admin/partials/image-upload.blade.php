{{-- Drag & Drop Image Upload Component --}}
{{-- Usage: @include('admin.partials.image-upload', ['id' => 'gambar', 'name' => 'gambar', 'current' => $model->gambar ?? null, 'required' => true, 'shape' => 'rect']) --}}
@php
    $id = $id ?? 'gambar';
    $name = $name ?? 'gambar';
    $current = $current ?? null;
    $required = $required ?? false;
    $shape = $shape ?? 'rect'; // 'rect' or 'circle'
    $previewClass = $shape === 'circle' ? 'w-24 h-24 rounded-full' : 'w-48 h-36 rounded-xl';
@endphp

<div>
    <label class="block text-sm font-medium text-gray-700 mb-2">{{ $label ?? 'Gambar' }} {{ $required ? '*' : '' }}</label>

    {{-- Preview --}}
    <img id="preview_{{ $id }}" src="{{ $current }}" alt="Preview"
         class="{{ $previewClass }} object-cover mb-3 {{ $current ? '' : 'hidden' }} border border-gray-200">

    {{-- Drop Zone --}}
    <div id="dropzone_{{ $id }}"
         class="relative border-2 border-dashed border-gray-300 rounded-xl p-6 text-center transition-all duration-200 hover:border-primary-400 hover:bg-primary-50/30 cursor-pointer">
        <div id="dropzone_content_{{ $id }}" class="pointer-events-none">
            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-sm text-gray-600 font-medium">Seret & lepas gambar di sini</p>
            <p class="text-xs text-gray-400 mt-1">atau klik untuk memilih file</p>
            <p class="text-xs text-gray-400 mt-1">JPG, PNG, GIF, WebP · Max 5MB</p>
        </div>
        <input id="input_{{ $id }}" type="file" name="{{ $name }}" accept="image/*"
               {{ $required && !$current ? 'required' : '' }}
               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
    </div>

    <p id="filename_{{ $id }}" class="text-xs text-primary-600 mt-2 hidden"></p>
    @error($name) <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

@push('scripts')
<script>
(function() {
    const dropzone = document.getElementById('dropzone_{{ $id }}');
    const input = document.getElementById('input_{{ $id }}');
    const preview = document.getElementById('preview_{{ $id }}');
    const filename = document.getElementById('filename_{{ $id }}');

    if (!dropzone || !input) return;

    function handleFile(file) {
        if (!file || !file.type.startsWith('image/')) return;
        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran file terlalu besar. Maksimal 5MB.');
            return;
        }
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        filename.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
        filename.classList.remove('hidden');
        dropzone.classList.add('border-primary-500', 'bg-primary-50/50');
        dropzone.classList.remove('border-gray-300');
    }

    input.addEventListener('change', function() {
        if (this.files && this.files[0]) handleFile(this.files[0]);
    });

    ['dragenter', 'dragover'].forEach(evt => {
        dropzone.addEventListener(evt, function(e) {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('border-primary-500', 'bg-primary-50');
            dropzone.classList.remove('border-gray-300');
        });
    });

    ['dragleave', 'drop'].forEach(evt => {
        dropzone.addEventListener(evt, function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (evt === 'dragleave') {
                dropzone.classList.remove('border-primary-500', 'bg-primary-50');
                dropzone.classList.add('border-gray-300');
            }
        });
    });

    dropzone.addEventListener('drop', function(e) {
        const dt = e.dataTransfer;
        if (dt.files && dt.files[0]) {
            input.files = dt.files;
            handleFile(dt.files[0]);
        }
    });
})();
</script>
@endpush
