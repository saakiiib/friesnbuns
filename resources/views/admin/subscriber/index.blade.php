@extends('admin.pages.master')
@section('title', 'Newsletter Subscribers')
@section('content')

    <div class="container-fluid" id="contentContainer">
        <div class="card">
            <div class="card-header"><h4 class="card-title mb-0">Newsletter Subscribers</h4></div>
            <div class="card-body">
                <p class="text-muted small mb-3">People who signed up via the FNB Club forms on the website. Toggle to activate / deactivate a subscriber.</p>
                <div class="table-responsive">
                    <table id="subscriberTable" class="table table-bordered table-striped">
                        <thead>
                            <tr><th>Sl</th><th>Email</th><th>Subscribed On</th><th>Status</th><th>Action</th></tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(function () { initUI(); });

        $(document).ready(function() {
            $('#subscriberTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                ajax: "{{ route('subscriber.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'email', name: 'email' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'status', name: 'status', orderable: false, searchable: false },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            // Subscribers have no edit form — remove the Edit item from the dropdown.
                            return $('<div>').html(data).find('.editBtn').closest('li').remove().end().html();
                        }
                    }
                ]
            });
        });
    </script>
@endsection
