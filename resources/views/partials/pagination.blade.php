@if ($paginator->hasPages())
    <div class="custom-pagination">
        {{-- Ringkasan Informasi Data --}}
        <div class="pagination-info">
            Menampilkan
            <span class="pagination-bold">{{ $paginator->firstItem() ?? 0 }}</span>
            sampai
            <span class="pagination-bold">{{ $paginator->lastItem() ?? 0 }}</span>
            dari
            <span class="pagination-bold">{{ $paginator->total() }}</span>
            data pengguna
        </div>

        {{-- Navigasi Tombol Pagination --}}
        <nav class="pagination-nav" role="navigation" aria-label="Navigasi Halaman">
            {{-- Tombol Previous (Sebelumnya) --}}
            @if ($paginator->onFirstPage())
                <span class="page-btn page-btn-disabled" aria-disabled="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="page-btn" aria-label="Halaman Sebelumnya">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    Previous
                </a>
            @endif

            {{-- Angka-angka Nomor Halaman --}}
            <div class="page-numbers">
                @foreach ($elements as $element)
                    {{-- Titik Tiga Pemisah (Separator) --}}
                    @if (is_string($element))
                        <span class="page-number page-dots" aria-disabled="true">{{ $element }}</span>
                    @endif

                    {{-- Daftar Link Halaman --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="page-number page-number-active" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="page-number" aria-label="Ke Halaman {{ $page }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            {{-- Tombol Next (Berikutnya) --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="page-btn" aria-label="Halaman Berikutnya">
                    Next
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </a>
            @else
                <span class="page-btn page-btn-disabled" aria-disabled="true">
                    Next
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
            @endif
        </nav>
    </div>
@endif
