<x-layout>
    <x-slot name="title">Carts</x-slot>
    <x-slot name="heading">Carts</x-slot>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <h5 class="card-title mb-0">All Cart Items</h5>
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
                                    <th>User</th>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Added At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($carts as $index => $cart)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if ($cart->product && $cart->product->images->count() > 0)
                                                <img src="{{ asset('storage/' . $cart->product->images->first()->image) }}"
                                                    class="rounded"
                                                    style="width: 40px; height: 40px; object-fit: cover; border: 1px solid #ddd;">
                                            @else
                                                <span class="text-muted"><i class="fa fa-image"></i> No Image</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $cart->user ? $cart->user->name : 'N/A' }}</strong><br>
                                                <small
                                                    class="text-muted">{{ $cart->user ? $cart->user->email : 'N/A' }}</small>
                                            </div>
                                        </td>
                                        <td>{{ $cart->product ? $cart->product->name : 'N/A' }}</td>
                                        <td>₹{{ $cart->product ? number_format($cart->product->price, 2) : '0.00' }}
                                        </td>
                                        <td><span class="badge bg-primary">{{ $cart->quantity }}</span></td>
                                        <td>
                                            <strong>₹{{ $cart->product ? number_format($cart->product->price * $cart->quantity, 2) : '0.00' }}</strong>
                                        </td>
                                        <td>{{ $cart->created_at ? $cart->created_at->format('d M Y, h:i A') : 'N/A' }}
                                        </td>
                                        <td>
                                            <button class="rem-element btn btn-danger btn-sm"
                                                data-id="{{ $cart->id }}"><i class="fa fa-trash"></i>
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
            order: [[0, 'desc']]
        });
    });

    function reloadDataTable() {
        location.reload();
    }
</script>

{{-- Delete Cart Item --}}
<script>
    $(document).on("click", ".rem-element", function (e) {
        e.preventDefault();
        var model_id = $(this).data("id");
        var url = "{{ route('carts.destroy', ':model_id') }}".replace(':model_id', model_id);

        swal({
            title: "Are you sure?",
            text: "This will remove this item from the cart!",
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