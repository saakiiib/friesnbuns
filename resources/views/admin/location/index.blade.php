@extends('admin.pages.master')
@section('title', 'Locations')
@section('content')

    <div class="container-fluid" id="newBtnSection">
        <div class="row mb-3">
            <div class="col-auto">
                <button type="button" class="btn btn-primary" id="newBtn">Add New Location</button>
            </div>
        </div>
    </div>

    <div class="container-fluid" id="addThisFormContainer">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1" id="cardTitle">Add New Location</h4>
                    </div>
                    <div class="card-body">
                        <form id="createThisForm">
                            @csrf
                            <input type="hidden" id="codeid" name="codeid">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Location Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" id="city" name="city">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control" id="address" name="address">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Postcode</label>
                                    <input type="text" class="form-control" id="postcode" name="postcode">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="phone" name="phone">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Google Maps URL (Find Us link)</label>
                                    <input type="text" class="form-control" id="map_url" name="map_url" placeholder="https://www.google.com/maps/search/?api=1&query=...">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Opening Hours (one line per day)</label>
                                    <textarea class="form-control" id="opening_hours" name="opening_hours" rows="3"></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Location Image (upload)</label>
                                    <input type="file" class="form-control" id="image" accept="image/*" onchange="previewImage(event, '#preview-image')">
                                    <img id="preview-image" src="#" alt="" class="img-thumbnail rounded mt-3" style="max-width: 300px; display: none;">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Or Image URL</label>
                                    <input type="text" class="form-control" id="image_url" name="image_url" placeholder="https://...">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" min="0" class="form-control" id="sort_order" name="sort_order" value="0">
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_halal" name="is_halal">
                                        <label class="form-check-label" for="is_halal">Halal</label>
                                    </div>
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
            <div class="card-header"><h4 class="card-title mb-0">Locations</h4></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="locationTable" class="table table-bordered table-striped">
                        <thead>
                            <tr><th>Sl</th><th>Name</th><th>City</th><th>Phone</th><th>Halal</th><th>Status</th><th>Action</th></tr>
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
            $('#locationTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                ajax: "{{ route('location.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'city', name: 'city' },
                    { data: 'phone', name: 'phone' },
                    { data: 'halal', name: 'halal', orderable: false, searchable: false },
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

            var url = "{{ URL::to('/admin/location') }}";
            var upurl = "{{ URL::to('/admin/location-update') }}";

            function buildFormData(isUpdate) {
                var fd = new FormData();
                fd.append("name", $("#name").val());
                fd.append("address", $("#address").val());
                fd.append("city", $("#city").val());
                fd.append("postcode", $("#postcode").val());
                fd.append("phone", $("#phone").val());
                fd.append("email", $("#email").val());
                fd.append("map_url", $("#map_url").val());
                fd.append("opening_hours", $("#opening_hours").val());
                fd.append("description", $("#description").val());
                fd.append("image_url", $("#image_url").val());
                fd.append("sort_order", $("#sort_order").val());
                fd.append("is_halal", $("#is_halal").is(':checked') ? 1 : 0);
                var img = document.getElementById('image');
                if (img.files && img.files[0]) fd.append("image", img.files[0]);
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
                        reloadTable('#locationTable');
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
                $("#address").val(data.address);
                $("#city").val(data.city);
                $("#postcode").val(data.postcode);
                $("#phone").val(data.phone);
                $("#email").val(data.email);
                $("#map_url").val(data.map_url);
                $("#opening_hours").val(data.opening_hours);
                $("#description").val(data.description);
                $("#sort_order").val(data.sort_order);
                $("#is_halal").prop('checked', data.is_halal == 1);
                $("#codeid").val(data.id);
                $("#addBtn").val('Update').html('Update');
                $("#addThisFormContainer").show(300);
                $("#newBtn").hide(100);

                var preview = document.getElementById('preview-image');
                if (data.image) {
                    preview.src = data.image.indexOf('http') === 0 ? data.image : "{{ url('/') }}" + data.image;
                    preview.style.display = 'block';
                    $("#image_url").val(data.image.indexOf('http') === 0 ? data.image : '');
                } else {
                    preview.src = "#"; preview.style.display = 'none'; $("#image_url").val('');
                }
            }

            function clearform() {
                $('#createThisForm')[0].reset();
                $("#addBtn").val('Create').html('Create');
                $('#preview-image').attr('src', '#').hide();
                $("#cardTitle").text('Add New Location');
            }
        });
    </script>
@endsection
