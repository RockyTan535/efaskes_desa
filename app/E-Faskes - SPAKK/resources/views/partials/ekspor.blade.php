{{--
    PDF and Excel buttons for the admin list pages. Shown in the admin panel only.
    Usage: @include('partials.ekspor', ['set' => 'pengguna'])
    Optional 'filter': map of "#input-id" => "query-name". The current value of each input
    is added to the download link, so the file matches what is on screen.
--}}
@if (request()->routeIs('admin.*'))
    <div class="mb-3 text-right" data-ekspor-bar>
        <span class="text-muted small mr-1">Unduh daftar:</span>
        <a href="{{ route('admin.ekspor', ['set' => $set, 'format' => 'pdf']) }}"
           class="btn btn-outline-danger btn-sm" data-ekspor data-filter='@json($filter ?? [])'>
            <i class="fas fa-file-pdf"></i> PDF
        </a>
        <a href="{{ route('admin.ekspor', ['set' => $set, 'format' => 'xlsx']) }}"
           class="btn btn-outline-success btn-sm" data-ekspor data-filter='@json($filter ?? [])'>
            <i class="fas fa-file-excel"></i> Excel
        </a>
    </div>

    @once
        @push('scripts')
        <script>
        $(document).on('click', 'a[data-ekspor]', function () {
            var url = new URL(this.href, window.location.origin);
            var map = $(this).data('filter') || {};
            $.each(map, function (selector, name) {
                var nilai = $(selector).val();
                if (nilai) { url.searchParams.set(name, nilai); } else { url.searchParams.delete(name); }
            });
            this.href = url.toString();
        });
        </script>
        @endpush
    @endonce
@endif
