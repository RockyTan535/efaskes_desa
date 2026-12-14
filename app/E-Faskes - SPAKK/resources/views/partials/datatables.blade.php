@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
@endpush

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
    <script>
        // The Indonesian table text is set here once, so the pages do not repeat it
        $.extend(true, $.fn.dataTable.defaults, {
            language: { url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json' }
        });
    </script>
@endpush
