@extends('layouts.public')

@section('title', 'Perizinan - PT Berkah Karya Mansyur')

@section('content')

    @php
        $pdfUrl = filled($dataCompany?->perizinan ?? null) ? route('perizinan.file') : null;
    @endphp

    {{-- HERO --}}
    <section class="hero-shell text-white py-20 overflow-hidden" style="background-image: linear-gradient(120deg, rgba(8, 35, 63, 0.4), rgba(13, 52, 95, 0.4)), url('{{ asset('img/perizinan.png') }}'); background-size: cover; background-position: center;">
        <div class="particles-container"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="inline-block px-4 py-1.5 bg-accent-yellow/20 text-accent-yellow rounded-full text-sm font-medium mb-4 animate-fade-in">Perizinan</span>
            <h1 class="text-4xl lg:text-5xl font-extrabold mt-2 mb-4 animate-fade-in-up">Dokumen Perizinan Perusahaan</h1>
            <p class="text-primary-200 max-w-2xl mx-auto text-lg animate-fade-in-up animation-delay-200">Informasi legalitas resmi PT Berkah Karya Mansyur untuk kebutuhan verifikasi dan kerja sama</p>
        </div>
    </section>

    <section class="py-16 bg-gray-50/75">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 md:p-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-3">Ringkasan Perizinan</h2>
                <p class="text-gray-600 leading-relaxed">
                    Dokumen perizinan ini disediakan sebagai referensi resmi untuk mitra, vendor, dan calon klien.
                    Silakan meninjau dokumen berikut secara langsung.
                </p>

                <div class="mt-6 rounded-2xl overflow-hidden border border-primary-900/40 shadow-sm bg-primary-900 p-3">
                    <div id="pdfViewer" class="pdf-viewer" data-pdf-url="{{ $pdfUrl ?? '' }}">
                        <div class="pdf-loading">{{ $pdfUrl ? 'Memuat dokumen perizinan...' : 'Dokumen perizinan belum tersedia.' }}</div>
                    </div>
                </div>

                <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <p class="text-xs text-gray-500">Dokumen ditampilkan untuk keperluan informasi dan verifikasi mitra.</p>
                    @if($pdfUrl)
                        <a href="{{ $pdfUrl }}" target="_blank" rel="noopener" class="text-xs font-semibold text-primary-700 hover:text-primary-900">Buka dokumen di tab baru</a>
                    @else
                        <span class="text-xs text-gray-500">Dokumen belum tersedia.</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.min.js"></script>
    <script>
        (function () {
            const container = document.getElementById('pdfViewer');
            const pdfUrl = container.dataset.pdfUrl;
            const loadingEl = container.querySelector('.pdf-loading');
            const workerUrl = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.worker.min.js';
            let pdfDoc = null;
            let resizeTimer = null;
            let isRendering = false;

            if (!container || !window.pdfjsLib) {
                if (loadingEl) {
                    loadingEl.textContent = 'PDF viewer gagal dimuat. Silakan buka dokumen di tab baru.';
                }
                return;
            }

            if (!pdfUrl) {
                setLoadingText('Dokumen perizinan belum tersedia.');
                return;
            }

            window.pdfjsLib.GlobalWorkerOptions.workerSrc = workerUrl;

            function setLoadingText(message) {
                if (loadingEl) {
                    loadingEl.textContent = message;
                }
            }

            function clearViewer() {
                container.innerHTML = '';
                if (loadingEl) {
                    container.appendChild(loadingEl);
                }
            }

            function getScale(page) {
                const viewport = page.getViewport({ scale: 1 });
                const containerWidth = Math.max(container.clientWidth - 24, 280);
                return containerWidth / viewport.width;
            }

            async function renderPage(pageNumber) {
                const page = await pdfDoc.getPage(pageNumber);
                const viewport = page.getViewport({ scale: getScale(page) });
                const canvas = document.createElement('canvas');
                canvas.className = 'pdf-canvas';
                const context = canvas.getContext('2d');

                canvas.width = viewport.width;
                canvas.height = viewport.height;

                await page.render({ canvasContext: context, viewport }).promise;
                container.appendChild(canvas);
            }

            async function renderAllPages() {
                if (!pdfDoc || isRendering) {
                    return;
                }
                isRendering = true;
                container.innerHTML = '';

                for (let i = 1; i <= pdfDoc.numPages; i += 1) {
                    await renderPage(i);
                }

                isRendering = false;
            }

            window.pdfjsLib.getDocument(pdfUrl).promise
                .then(function (pdf) {
                    pdfDoc = pdf;
                    renderAllPages();
                })
                .catch(function () {
                    clearViewer();
                    setLoadingText('Dokumen gagal dimuat. Silakan buka di tab baru.');
                });

            window.addEventListener('resize', function () {
                if (!pdfDoc) {
                    return;
                }
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function () {
                    renderAllPages();
                }, 250);
            });
        })();
    </script>

@endsection
