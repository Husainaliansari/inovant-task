<x-layout>
    <x-slot name="title">Orders</x-slot>
    <x-slot name="heading">Orders</x-slot>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <h5 class="card-title mb-0">All Orders</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="dataTable" class="table table-bordered align-middle" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Ordered At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $index => $order)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong class="text-primary">{{ $order->order_number }}</strong></td>
                                        <td>
                                            <div>
                                                <strong>{{ $order->user ? $order->user->name : 'N/A' }}</strong><br>
                                                <small
                                                    class="text-muted">{{ $order->user ? $order->user->email : 'N/A' }}</small>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-info">{{ $order->items->count() }}
                                                item(s)</span></td>
                                        <td><strong>₹{{ number_format($order->total_amount, 2) }}</strong></td>
                                        <td>
                                            @php
                                                $badgeColors = [
                                                    'pending' => 'warning',
                                                    'processing' => 'info',
                                                    'completed' => 'success',
                                                    'cancelled' => 'danger',
                                                ];
                                                $badgeColor = $badgeColors[$order->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $badgeColor }}">{{ ucfirst($order->status) }}</span>
                                        </td>
                                        <td>{{ $order->created_at ? $order->created_at->format('d M Y, h:i A') : 'N/A' }}
                                        </td>
                                        <td>
                                            <button class="view-order btn btn-info btn-sm me-1"
                                                data-id="{{ $order->id }}"><i class="fa fa-eye"></i>
                                                View</button>
                                            <button class="update-status btn btn-warning btn-sm" data-id="{{ $order->id }}"
                                                data-status="{{ $order->status }}"><i class="fa fa-edit"></i>
                                                Status</button>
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

    {{-- Order Detail Modal --}}
    <div class="modal fade" id="orderDetailModal" tabindex="-1" aria-labelledby="orderDetailModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderDetailModalLabel">Order Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="orderDetailBody">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Update Status Modal --}}
    <div class="modal fade" id="updateStatusModal" tabindex="-1" aria-labelledby="updateStatusModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateStatusModalLabel">Update Order Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="status_order_id" value="">
                    <div class="mb-3">
                        <label for="order_status" class="form-label">Status</label>
                        <select class="form-select" id="order_status">
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveStatusBtn">Save Changes</button>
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

{{-- View Order Details --}}
<script>
    $(document).on("click", ".view-order", function (e) {
        e.preventDefault();
        var model_id = $(this).data("id");
        var url = "{{ route('orders.show', ':model_id') }}".replace(':model_id', model_id);

        $('#orderDetailBody').html(
            '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>'
        );

        var modal = new bootstrap.Modal(document.getElementById('orderDetailModal'));
        modal.show();

        $.ajax({
            url: url,
            type: 'GET',
            success: function (data) {
                var order = data.order;
                var html = '';

                // Order info
                html += '<div class="row mb-3">';
                html += '<div class="col-md-6">';
                html += '<p><strong>Order #:</strong> <span class="text-primary">' + order.order_number + '</span></p>';
                html += '<p><strong>Customer:</strong> ' + (order.user ? order.user.name : 'N/A') + '</p>';
                html += '<p><strong>Email:</strong> ' + (order.user ? order.user.email : 'N/A') + '</p>';
                html += '</div>';
                html += '<div class="col-md-6">';

                var badgeColors = { pending: 'warning', processing: 'info', completed: 'success', cancelled: 'danger' };
                var badgeColor = badgeColors[order.status] || 'secondary';
                html += '<p><strong>Status:</strong> <span class="badge bg-' + badgeColor + '">' + order.status.charAt(0).toUpperCase() + order.status.slice(1) + '</span></p>';
                html += '<p><strong>Total:</strong> <strong>₹' + parseFloat(order.total_amount).toFixed(2) + '</strong></p>';

                var orderDate = new Date(order.created_at);
                html += '<p><strong>Ordered At:</strong> ' + orderDate.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) + '</p>';
                html += '</div>';
                html += '</div>';

                if (order.shipping_address) {
                    html += '<p><strong>Shipping Address:</strong> ' + order.shipping_address + '</p>';
                }
                if (order.notes) {
                    html += '<p><strong>Notes:</strong> ' + order.notes + '</p>';
                }

                html += '<hr>';

                // Order items table
                html += '<h6>Order Items</h6>';
                html += '<div class="table-responsive">';
                html += '<table class="table table-bordered table-sm">';
                html += '<thead><tr><th>Image</th><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>';
                html += '<tbody>';

                if (order.items && order.items.length > 0) {
                    order.items.forEach(function (item) {
                        html += '<tr>';

                        // Product image
                        if (item.product && item.product.images && item.product.images.length > 0) {
                            html += '<td><img src="' + item.product.images[0].url + '" class="rounded" style="width:40px;height:40px;object-fit:cover;"></td>';
                        } else {
                            html += '<td><span class="text-muted"><i class="fa fa-image"></i></span></td>';
                        }

                        html += '<td>' + (item.product ? item.product.name : 'N/A') + '</td>';
                        html += '<td>₹' + parseFloat(item.price).toFixed(2) + '</td>';
                        html += '<td>' + item.quantity + '</td>';
                        html += '<td><strong>₹' + parseFloat(item.subtotal).toFixed(2) + '</strong></td>';
                        html += '</tr>';
                    });
                } else {
                    html += '<tr><td colspan="5" class="text-center text-muted">No items</td></tr>';
                }

                html += '</tbody>';
                html += '<tfoot><tr><th colspan="4" class="text-end">Grand Total:</th><th>₹' + parseFloat(order.total_amount).toFixed(2) + '</th></tr></tfoot>';
                html += '</table></div>';

                $('#orderDetailBody').html(html);
            },
            error: function () {
                $('#orderDetailBody').html('<div class="text-center text-danger py-4">Failed to load order details.</div>');
            }
        });
    });
</script>

{{-- Update Order Status --}}
<script>
    $(document).on("click", ".update-status", function (e) {
        e.preventDefault();
        var model_id = $(this).data("id");
        var currentStatus = $(this).data("status");

        $('#status_order_id').val(model_id);
        $('#order_status').val(currentStatus);

        var modal = new bootstrap.Modal(document.getElementById('updateStatusModal'));
        modal.show();
    });

    $('#saveStatusBtn').click(function () {
        var model_id = $('#status_order_id').val();
        var status = $('#order_status').val();
        var url = "{{ route('orders.updateStatus', ':model_id') }}".replace(':model_id', model_id);

        $.ajax({
            url: url,
            type: 'PATCH',
            data: {
                status: status,
                _token: "{{ csrf_token() }}"
            },
            beforeSend: function () {
                $('#saveStatusBtn').prop('disabled', true).text('Saving...');
            },
            success: function (data) {
                bootstrap.Modal.getInstance(document.getElementById('updateStatusModal')).hide();
                swal("Success!", data.success, "success")
                    .then(function () {
                        reloadDataTable();
                    });
            },
            error: function () {
                swal("Error!", "Something went wrong", "error");
            },
            complete: function () {
                $('#saveStatusBtn').prop('disabled', false).text('Save Changes');
            }
        });
    });
</script>