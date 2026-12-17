@once
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/css/vendors/dataTables.bootstrap5.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('assets/admin/js/datatable/datatables/dataTables.bootstrap5.js') }}"></script>
<script src="{{ asset('assets/admin/js/cms-listing.js') }}"></script>
@endpush
@endonce
