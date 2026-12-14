@extends('admin.pages.master')
@section('title', 'Testimonials')
@section('content')

    <div class="container-fluid" id="newBtnSection">
        <div class="row mb-3">
            <div class="col-auto">
                <button type="button" class="btn btn-primary" id="newBtn">Add New Testimonial</button>
            </div>
        </div>
    </div>

    <div class="container-fluid" id="addThisFormContainer">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1" id="cardTitle">Add New Testimonial</h4>
                    </div>
                    <div class="card-body">
                        <form id="createThisForm">
                            @csrf
                            <input type="hidden" id="codeid" name="codeid">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Customer Name</label>
                                    <input type="text" class="form-control" id="name" name="name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Location Name (e.g. Manchester)</label>
                                    <input type="text" class="form-control" id="location_name" name="location_name">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Quote <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="quote" name="quote" rows="3"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Rating (1–5)</label>
                                    <select class="form-control" id="rating" name="rating">
                                        <option value="5">5 stars</option>
                                        <option value="4">4 stars</option>
                                        <option value="3">3 stars</option>
                                        <option value="2">2 stars</option>
                                        <option value="1">1 star</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" min="0" class="form-control" id="sort_order" name="sort_order" value="0">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-end">
                        <button type="submit" id="addBtn" class="btn btn-primary">Create</button>
                        <button type="button" id="FormCloseBtn" class="btn btn-light">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid" id="contentContainer">
        <div class="card">
            <div class="card-header"><h4 class="card-title mb-0">Testimonials</h4></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="testimonialTable" class="table table-bordered table-striped">
                        <thead>
                            <tr><th>Sl</th><th>Name</th><th>Location</th><th>Quote</th><th>Rating</th><th>Status</th><th>Action</th></tr>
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
            $('#testimonialTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                ajax: "{{ route('testimonial.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'location_name', name: 'location_name' },
                    { data: 'quote', name: 'quote' },
                    { data: 'rating', name: 'rating' },
                    { data: 'status', name: 'status', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });

            $("#addThisFormContainer").hide();
            $("#newBtn").click(function() {
                clearform();
                $("#newBtn").hide(100);
                $("#addThisFormContainer").show(300);
            });

            $("#FormCloseBtn").click(function() {
                $("#addThisFormContainer").hide(200);
                $("#newBtn").show(100);
                clearform();
            });

            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

            var url = "{{ URL::to('/admin/testimonial') }}";
            var upurl = "{{ URL::to('/admin/testimonial-update') }}";

            function buildFormData(isUpdate) {
                var fd = new FormData();
                fd.append("name", $("#name").val());
                fd.append("location_name", $("#location_name").val());
                fd.append("quote", $("#quote").val());
                fd.append("rating", $("#rating").val());
                fd.append("sort_order", $("#sort_order").val());
                if (isUpdate) fd.append("codeid", $("#codeid").val());
                return fd;
            }

            function submitForm(isUpdate) {
                $.ajax({
                    url: isUpdate ? upurl : url,
                    method: "POST",
                    contentType: false,
                    processData: false,
                    data: buildFormData(isUpdate),
                    success: function(d) {
                        showSuccess(d.message);
                        $("#addThisFormContainer").slideUp(300);
                        setTimeout(() => { $("#newBtn").show(200); }, 300);
                        reloadTable('#testimonialTable');
                        clearform();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            showError(Object.values(xhr.responseJSON.errors)[0][0]);
                        } else {
                            showError(xhr.responseJSON?.message ?? "Something went wrong!");
                        }
                        console.error(xhr.responseText);
                    }
                });
            }

            $("#addBtn").click(function() {
                if ($(this).val() == 'Create') submitForm(false);
                if ($(this).val() == 'Update') submitForm(true);
            });

            $("#contentContainer").on('click', '.editBtn', function() {
                $("#cardTitle").text('Update this data');
                var codeid = $(this).attr('rid');
                $.get(url + '/' + codeid + '/edit', {}, function(d) { populateForm(d); });
            });

            function populateForm(data) {
                $("#name").val(data.name);
                $("#location_name").val(data.location_name);
                $("#quote").val(data.quote);
                $("#rating").val(data.rating || 5);
                $("#sort_order").val(data.sort_order);
                $("#codeid").val(data.id);
                $("#addBtn").val('Update').html('Update');
                $("#addThisFormContainer").show(300);
                $("#newBtn").hide(100);
            }

            function clearform() {
                $('#createThisForm')[0].reset();
                $("#addBtn").val('Create').html('Create');
                $("#cardTitle").text('Add New Testimonial');
            }
        });
    </script>
@endsection
