<x-layout>
    <x-slot name="title">Products</x-slot>
    <x-slot name="heading">Products</x-slot>
    {{-- <x-slot name="subheading">Test</x-slot> --}}


    <!-- Add Form -->
    <div class="row" id="addContainer" style="display:none;">
        <div class="col-sm-12">
            <div class="card">
                <form class="theme-form" name="addForm" id="addForm" enctype="multipart/form-data">
                    @csrf

                    <div class="card-header">
                        <h4 class="card-title">Add Product</h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 row">

                            <div class="col-md-4">
                                <label class="col-form-label" for="name">Product Name <span
                                        class="text-danger">*</span></label>
                                <input class="form-control" name="name" type="text" placeholder="Enter Product Name">
                                <span class="text-danger is-invalid name_err"></span>
                            </div>

                            <div class="col-md-4">
                                <label class="col-form-label" for="price">Product Price <span
                                        class="text-danger">*</span></label>
                                <input class="form-control" name="price" type="number"
                                    placeholder="Enter Product Price">
                                <span class="text-danger is-invalid price_err"></span>
                            </div>

                            <div class="col-md-12 mt-3">
                                <label class="col-form-label" for="images">Product Images <span
                                        class="text-muted">(Multiple allowed)</span></label>
                                <input class="form-control" id="images" name="images[]" type="file" multiple
                                    accept="image/*">
                                <small class="text-muted">You can select multiple images (JPG, PNG, GIF, WebP - Max 2MB
                                    each)</small>
                                <span class="text-danger is-invalid images_err"></span>
                                <div id="addImagePreview" class="d-flex flex-wrap gap-2 mt-2"></div>
                            </div>

                        </div>

                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" id="addSubmit">Submit</button>
                        <button type="reset" class="btn btn-warning">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    {{-- Edit Form --}}
    <div class="row" id="editContainer" style="display:none;">
        <div class="col">
            <form class="form-horizontal form-bordered" method="post" id="editForm">
                @csrf
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Edit Product</h4>
                    </div>
                    <div class="card-body">
                        <input type="hidden" id="edit_model_id" name="edit_model_id" value="">
                        <div class="mb-3 row">
                            <div class="col-md-4">
                                <label class="col-form-label" for="edit_name">Product Name <span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="edit_name" name="name" type="text"
                                    placeholder="Enter Product Name">
                                <span class="text-danger is-invalid name_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="edit_price">Product Price <span
                                        class="text-danger">*</span></label>
                                <input class="form-control" id="edit_price" name="price" type="number" step="0.01"
                                    min="0" placeholder="Enter Product Price">
                                <span class="text-danger is-invalid price_err"></span>
                            </div>

                            <!-- Existing Images -->
                            <div class="col-md-12 mt-3">
                                <label class="col-form-label">Current Images</label>
                                <div id="existingImagesContainer" class="d-flex flex-wrap gap-2"></div>
                            </div>

                            <!-- New Images -->
                            <div class="col-md-12 mt-3">
                                <label class="col-form-label" for="edit_images">Add New Images <span
                                        class="text-muted">(Multiple allowed)</span></label>
                                <input class="form-control" id="edit_images" name="images[]" type="file" multiple
                                    accept="image/*">
                                <small class="text-muted">You can select multiple images to add (JPG, PNG, GIF, WebP -
                                    Max 2MB each)</small>
                                <span class="text-danger is-invalid images_err"></span>
                                <div id="editImagePreview" class="d-flex flex-wrap gap-2 mt-2"></div>
                            </div>

                        </div>

                    </div>
                    <div class="card-footer">
                        <button class="btn btn-primary" id="editSubmit">Submit</button>
                        <button type="reset" class="btn btn-warning">Reset</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="">
                                <button id="addToTable" class="btn btn-primary">Add <i class="fa fa-plus"></i></button>
                                <button id="btnCancel" class="btn btn-danger" style="display:none;">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="dataTable" class="table table-bordered align-middle" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $index => $product)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if ($product->images->count() > 0)
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach ($product->images as $image)
                                                        <img src="{{ asset('storage/' . $image->image) }}" class="rounded"
                                                            style="width: 40px; height: 40px; object-fit: cover; border: 1px solid #ddd;">
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted"><i class="fa fa-image"></i> No Image</span>
                                            @endif
                                        </td>
                                        <td>{{ $product->name }}</td>
                                        <td>₹{{ number_format($product->price, 2) }}</td>
                                        <td>
                                            <button class="edit-element btn btn-primary btn-sm"
                                                data-id="{{ $product->id }}"><i class="fa fa-edit"></i>
                                                Edit</button>
                                            <button class="rem-element btn btn-danger btn-sm"
                                                data-id="{{ $product->id }}"><i class="fa fa-trash"></i>
                                                Delete</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-layout>

{{-- DataTable Initialization --}}
<script>
    var dataTable;
    $(document).ready(function () {
        dataTable = $('#dataTable').DataTable({
            order: [[2, 'asc']]
        });
    });

    // Reload page to refresh data
    function reloadDataTable() {
        location.reload();
    }
</script>

{{-- Image Preview Scripts --}}
<script>
    var existingImageIds = [];

    $(document).ready(function () {
        // Image preview for Add form
        $('#images').on('change', function () {
            $('#addImagePreview').empty();
            var files = this.files;
            for (var i = 0; i < files.length; i++) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#addImagePreview').append(
                        '<div class="position-relative" style="width: 80px; height: 80px;">' +
                        '<img src="' + e.target.result + '" class="rounded" style="width: 100%; height: 100%; object-fit: cover; border: 2px solid #ddd;">' +
                        '</div>'
                    );
                }
                reader.readAsDataURL(files[i]);
            }
        });

        // Image preview for Edit form
        $('#edit_images').on('change', function () {
            $('#editImagePreview').empty();
            var files = this.files;
            for (var i = 0; i < files.length; i++) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#editImagePreview').append(
                        '<div class="position-relative" style="width: 80px; height: 80px;">' +
                        '<img src="' + e.target.result + '" class="rounded" style="width: 100%; height: 100%; object-fit: cover; border: 2px solid #ddd;">' +
                        '</div>'
                    );
                }
                reader.readAsDataURL(files[i]);
            }
        });

        // Remove existing image
        $(document).on('click', '.remove-existing-image', function (e) {
            e.preventDefault();
            var imageId = $(this).data('image-id');
            existingImageIds = existingImageIds.filter(id => id != imageId);
            $(this).closest('[data-image-id]').fadeOut(300, function () {
                $(this).remove();
            });
        });
    });
</script>

{{-- Add Product --}}
<script>
    $("#addForm").submit(function (e) {
        e.preventDefault();
        $("#addSubmit").prop('disabled', true);

        var formdata = new FormData(this);
        $.ajax({
            url: '{{ route('products.store') }}',
            type: 'POST',
            data: formdata,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $('#preloader').css('opacity', '0.5');
                $('#preloader').css('visibility', 'visible');
            },
            success: function (data) {
                $("#addSubmit").prop('disabled', false);
                if (!data.error) {
                    swal("Successful!", data.success, "success")
                        .then(function () {
                            $('#addForm')[0].reset();
                            $('#addImagePreview').empty();
                            $('#addContainer').slideUp();
                            $('#btnCancel').hide();
                            $('#addToTable').show();
                            reloadDataTable();
                        });
                } else {
                    swal("Error!", data.error, "error");
                }
            },
            statusCode: {
                422: function (responseObject) {
                    $("#addSubmit").prop('disabled', false);
                    resetErrors();
                    printErrMsg(responseObject.responseJSON.errors);
                },
                500: function () {
                    $("#addSubmit").prop('disabled', false);
                    swal("Error!", "Something went wrong please try again", "error");
                }
            },
            complete: function () {
                // Ensure preloader is hidden regardless of success or error
                setTimeout(function () {
                    $('#preloader').css('opacity', '0');
                    $('#preloader').css('visibility', 'hidden');
                }, 300); // Small delay to ensure smooth transition
            },
        });
    });
</script>

{{-- Edit - Load Product Data --}}
<script>
    $(document).on("click", ".edit-element", function (e) {
        e.preventDefault();
        var model_id = $(this).attr("data-id");
        var url = "{{ route('products.edit', ':model_id') }}".replace(':model_id', model_id);

        $.ajax({
            url: url,
            type: 'GET',
            beforeSend: function () {
                $('#preloader').css('opacity', '0.5');
                $('#preloader').css('visibility', 'visible');
            },
            success: function (data) {
                editFormBehaviour();
                if (!data.error) {
                    $("#editForm input[name='edit_model_id']").val(data.product.id);
                    $("#editForm input[name='name']").val(data.product.name);
                    $("#editForm input[name='price']").val(data.product.price);
                    $("#editForm textarea[name='description']").val(data.product.description);

                    existingImageIds = [];
                    $('#existingImagesContainer').empty();
                    $('#editImagePreview').empty();

                    if (data.product.images && data.product.images.length > 0) {
                        data.product.images.forEach(function (image) {
                            existingImageIds.push(image.id);
                            var imageHtml = '<div class="position-relative" style="width: 80px; height: 80px;" data-image-id="' + image.id + '">' +
                                '<img src="' + image.image_url + '" class="rounded" style="width: 100%; height: 100%; object-fit: cover; border: 2px solid #ddd;">' +
                                '<button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 remove-existing-image" data-image-id="' + image.id + '" style="padding: 2px 6px; font-size: 10px;">' +
                                '<i class="fa fa-times"></i></button></div>';
                            $('#existingImagesContainer').append(imageHtml);
                        });
                    } else {
                        $('#existingImagesContainer').html('<span class="text-muted">No images uploaded</span>');
                    }
                } else {
                    swal("Error!", data.error, "error");
                }
            },
            error: function () {
                swal("Error!", "Something went wrong", "error");
            },
            complete: function () {
                $('#preloader').css('opacity', '0');
                $('#preloader').css('visibility', 'hidden');
            },
        });
    });
</script>

{{-- Update Product --}}
<script>
    $("#editForm").submit(function (e) {
        e.preventDefault();
        $("#editSubmit").prop('disabled', true);
        var formdata = new FormData(this);
        formdata.append('_method', 'PUT');

        existingImageIds.forEach(function (id) {
            formdata.append('existing_images[]', id);
        });

        var model_id = $('#edit_model_id').val();
        var url = "{{ route('products.update', ':model_id') }}".replace(':model_id', model_id);

        $.ajax({
            url: url,
            type: 'POST',
            data: formdata,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $('#preloader').css('opacity', '0.5');
                $('#preloader').css('visibility', 'visible');
            },
            success: function (data) {
                $("#editSubmit").prop('disabled', false);
                if (!data.error) {
                    swal("Successful!", data.success, "success")
                        .then(function () {
                            $('#editForm')[0].reset();
                            $('#existingImagesContainer').empty();
                            $('#editImagePreview').empty();
                            $('#editContainer').slideUp();
                            $('#btnCancel').hide();
                            $('#addToTable').show();
                            reloadDataTable();
                        });
                } else {
                    swal("Error!", data.error, "error");
                }
            },
            statusCode: {
                422: function (responseObject) {
                    $("#editSubmit").prop('disabled', false);
                    resetErrors();
                    printErrMsg(responseObject.responseJSON.errors);
                },
                500: function () {
                    $("#editSubmit").prop('disabled', false);
                    swal("Error!", "Something went wrong please try again", "error");
                }
            },
            complete: function () {
                setTimeout(function () {
                    $('#preloader').css('opacity', '0');
                    $('#preloader').css('visibility', 'hidden');
                }, 300);
            },
        });
    });
</script>

{{-- Delete Product --}}
<script>
    $(document).on("click", ".rem-element", function (e) {
        e.preventDefault();
        var model_id = $(this).data("id");
        var url = "{{ route('products.destroy', ':model_id') }}".replace(':model_id', model_id);

        swal({
            title: "Are you sure?",
            text: "This will delete the product and all its images!",
            icon: "warning",
            buttons: ["Cancel", "Delete"],
            dangerMode: true
        }).then(function (willDelete) {
            if (willDelete) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _method: "DELETE",
                        _token: "{{ csrf_token() }}"
                    },
                    beforeSend: function () {
                        $('#preloader').css('opacity', '0.5');
                        $('#preloader').css('visibility', 'visible');
                    },
                    success: function (data) {
                        if (!data.error) {
                            swal("Deleted!", data.success, "success")
                                .then(function () {
                                    reloadDataTable();
                                });
                        } else {
                            swal("Error!", data.error, "error");
                        }
                    },
                    error: function () {
                        swal("Error!", "Something went wrong", "error");
                    },
                    complete: function () {
                        setTimeout(function () {
                            $('#preloader').css('opacity', '0');
                            $('#preloader').css('visibility', 'hidden');
                        }, 300);
                    }
                });
            }
        });
    });
</script>