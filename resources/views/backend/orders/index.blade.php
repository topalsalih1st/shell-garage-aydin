@extends("backend.shared.backend_theme")
@section("title", "Sipariş Modülü [Toplam Sipariş= " . $totalOrders . "]")
@section("subtitle", "Gelen Siparişler")
@section("content")

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('swal_success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Başarılı!',
            text: "{{ session('swal_success') }}",
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true 
        });
    </script>
    @endif

    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th scope="col">Sıra No</th>
                <th scope="col">Sipariş Kodu</th>
                <th scope="col">Müşteri Adı</th>
                <th scope="col">Toplam Tutar</th>
                <th scope="col">Ödeme Tipi</th>
                <th scope="col">Durum</th>
                <th scope="col">Tarih</th>
                <th scope="col">İşlemler</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <strong class="text-dark">#{{ $order->code ?? $order->order_id }}</strong>
                    </td>
                    <td>
                        <strong>{{ $order->customer_name ?? 'Bilinmeyen Müşteri' }}</strong><br>
                        <small class="text-muted">{{ $order->customer_email ?? '' }}</small>
                    </td>
                    <td>
                        <strong class="text-danger">
                            {{ number_format($order->total_amount ?? $order->total_price ?? 0, 2, ',', '.') }} TL
                        </strong>
                    </td>
                    <td>{{ ucfirst($order->payment_method ?? 'Kredi Kartı') }}</td>
                    <td>
                        @php
                            $status = strtolower($order->status ?? 'pending');
                            $badgeClass = match($status) {
                                'completed', 'teslim edildi' => 'bg-success',
                                'shipped', 'kargoda'         => 'bg-info text-dark',
                                'cancelled', 'iptal'         => 'bg-danger',
                                'processing', 'hazırlanıyor' => 'bg-primary',
                                default                      => 'bg-warning text-dark',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">
                            {{ ucfirst($order->status ?? 'Beklemede') }}
                        </span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d.m.Y H:i') }}</td>
                    <td>
                        @php
                            $addressParts = [];
                            if (!empty($order->open_address)) {
                                $addressParts[] = $order->open_address;
                            }
                            if (!empty($order->neighborhood)) {
                                $addressParts[] = $order->neighborhood . ' Mah.';
                            }
                            if (!empty($order->district) && !empty($order->city)) {
                                $addressParts[] = $order->district . ' / ' . $order->city;
                            } elseif (!empty($order->city)) {
                                $addressParts[] = $order->city;
                            }
                            if (!empty($order->zipcode)) {
                                $addressParts[] = '(' . $order->zipcode . ')';
                            }

                            $deliveryAddress = !empty($addressParts) ? implode(' ', $addressParts) : 'Adres bilgisi bulunamadı.';
                        @endphp

                        <ul class="nav float-start">
                            <li class="nav-item">
                                <a href="javascript:void(0)" 
                                   class="nav-link text-primary btn-order-detail p-1" 
                                   data-id="{{ $order->order_id }}"
                                   data-orderno="#{{ $order->order_number ?? $order->order_id }}"
                                   data-name="{{ $order->customer_name ?? 'Bilinmeyen Müşteri' }}"
                                   data-phone="{{ $order->customer_phone ?? ($order->phone ?? 'Belirtilmedi') }}"
                                   data-email="{{ $order->customer_email ?? '-' }}"
                                   data-total="{{ number_format($order->total_amount ?? $order->total_price ?? 0, 2, ',', '.') }} TL"
                                   data-payment="{{ ucfirst($order->payment_method ?? 'Kredi Kartı') }}"
                                   data-status="{{ $order->status ?? 'Beklemede' }}"
                                   data-time="{{ \Carbon\Carbon::parse($order->created_at)->format('d.m.Y H:i') }}"
                                   data-address="{{ $deliveryAddress }}">
                                    <span data-feather="eye"></span> Detay
                                </a>
                            </li>
                            <li class="nav-item">
                                <!-- Silme Formu -->
                                <form action="{{ route('admin.orders.destroy', $order->order_id) }}" method="POST" id="delete-order-form-{{ $order->order_id }}" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>

                                <!-- Silme Butonu -->
                                <a href="javascript:void(0)" class="nav-link text-danger btn-delete-order p-1" data-id="{{ $order->order_id }}">
                                    <span data-feather="trash-2"></span> Sil
                                </a>
                            </li>
                        </ul>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">Henüz kayıtlı bir sipariş bulunamadı.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <style>
        .nav-link { cursor: pointer; }
        .table td { vertical-align: middle; }
    </style>

    <!-- Sipariş Detay Modalı -->
    <div class="modal fade" id="orderDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-header bg-danger text-white" style="border-radius: 20px 20px 0 0;">
                    <h5 class="modal-title fw-bold"><i class="fas fa-receipt me-2"></i> Sipariş Detayları (<span id="modal_order_no"></span>)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small text-muted d-block">Müşteri Adı</label>
                            <strong id="modal_customer_name" class="fs-6 text-dark">-</strong>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted d-block">Telefon</label>
                            <strong id="modal_customer_phone" class="fs-6 text-dark">-</strong>
                        </div>
                        <hr class="my-2">
                        <div class="col-md-6">
                            <label class="small text-muted d-block">Ödeme Yöntemi</label>
                            <strong id="modal_payment_method" class="text-dark">-</strong>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted d-block">Toplam Tutar</label>
                            <strong id="modal_total_amount" class="text-danger fs-5">-</strong>
                        </div>
                        <div class="col-12 bg-light p-3 rounded-3">
                            <label class="small text-muted d-block"><i class="fas fa-clock me-1"></i> Sipariş Tarihi</label>
                            <strong id="modal_order_time" class="text-dark">-</strong>
                        </div>
                        <div class="col-12">
                            <label class="small text-muted d-block"><i class="fas fa-map-marker-alt me-1"></i> Teslimat Adresi</label>
                            <div id="modal_order_address" class="p-2 border rounded small bg-white text-secondary" style="min-height: 48px;">-</div>
                        </div>

                        <!-- Sipariş Edilen Ürünler Tablosu -->
                        <div class="col-12 mt-2">
                            <label class="small text-muted d-block fw-bold mb-2">
                                <i class="fas fa-boxes me-1"></i> Sipariş Edilen Ürünler
                            </label>
                            <div class="table-responsive border rounded-3 p-1">
                                <table class="table table-sm table-borderless align-middle mb-0">
                                    <thead class="table-light border-bottom">
                                        <tr>
                                            <th class="ps-2">Ürün</th>
                                            <th class="text-center">Adet</th>
                                            <th class="text-end">Birim Fiyat</th>
                                            <th class="text-end pe-2">Tutar</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modal_order_items_body">
                                        <tr>
                                            <td colspan="4" class="text-center py-2 text-muted small">Ürünler yükleniyor...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Durum Güncelleme Formu -->
                        <div class="col-12 mt-3 pt-3 border-top">
                            <form id="orderStatusForm" method="POST" action="">
                                @csrf
                                <label class="small text-muted d-block mb-1 fw-bold">Sipariş Durumunu Güncelle</label>
                                <div class="input-group">
                                    <select name="status" id="modal_order_status_select" class="form-select form-select-sm">
                                        <option value="Beklemede">Beklemede</option>
                                        <option value="Hazırlanıyor">Hazırlanıyor</option>
                                        <option value="Kargoda">Kargoda</option>
                                        <option value="Teslim Edildi">Teslim Edildi</option>
                                        <option value="İptal Edildi">İptal Edildi</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-danger px-4">Kaydet</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Kapat</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Feather ikonları
            if (typeof feather !== 'undefined') {
                feather.replace();
            }

            // Detay Butonu
            $('.btn-order-detail').on('click', function() {
                let orderId = $(this).data('id');
                let orderNo = $(this).data('orderno');
                let name = $(this).data('name');
                let phone = $(this).data('phone');
                let total = $(this).data('total');
                let payment = $(this).data('payment');
                let status = $(this).data('status');
                let time = $(this).data('time');
                let address = $(this).data('address');

                $('#modal_order_no').text(orderNo);
                $('#modal_customer_name').text(name);
                $('#modal_customer_phone').text(phone);
                $('#modal_total_amount').text(total);
                $('#modal_payment_method').text(payment);
                $('#modal_order_time').text(time);
                $('#modal_order_address').text(address);
                $('#modal_order_status_select').val(status);

                // Durum Formu URL (/admin/orders/... olarak güncellendi)
                $('#orderStatusForm').attr('action', '/admin/orders/' + orderId + '/status');

                // Ürün listesini AJAX ile çekme (/admin/orders/... olarak güncellendi)
                $('#modal_order_items_body').html('<tr><td colspan="4" class="text-center py-2 text-muted small">Ürünler yükleniyor...</td></tr>');

                $.ajax({
                    url: '/admin/orders/' + orderId + '/items',
                    type: 'GET',
                    dataType: 'json',
                    success: function(items) {
                        let rowsHtml = '';
                        if (items.length > 0) {
                            items.forEach(function(item) {
                                let price = parseFloat(item.price || item.unit_price || 0).toLocaleString('tr-TR', { minimumFractionDigits: 2 });
                                let subtotal = parseFloat((item.price || item.unit_price || 0) * (item.quantity || 1)).toLocaleString('tr-TR', { minimumFractionDigits: 2 });
                                let productName = item.product_name || item.name || 'Ürün Adı Belirtilmedi';

                                rowsHtml += `
                                    <tr class="border-bottom">
                                        <td class="ps-2 fw-semibold small text-dark">${productName}</td>
                                        <td class="text-center small">${item.quantity || 1}</td>
                                        <td class="text-end small">${price} TL</td>
                                        <td class="text-end pe-2 fw-bold text-danger small">${subtotal} TL</td>
                                    </tr>
                                `;
                            });
                        } else {
                            rowsHtml = '<tr><td colspan="4" class="text-center py-2 text-muted small">Siparişe ait ürün detayı bulunamadı.</td></tr>';
                        }
                        $('#modal_order_items_body').html(rowsHtml);
                    },
                    error: function() {
                        $('#modal_order_items_body').html('<tr><td colspan="4" class="text-center text-danger py-2 small">Ürünler yüklenirken bir sorun oluştu.</td></tr>');
                    }
                });

                $('#orderDetailModal').modal('show');
            });

            // Sipariş Silme Butonu (SweetAlert2)
            $('.btn-delete-order').on('click', function(e) {
                e.preventDefault();
                let orderId = $(this).data('id');
                
                Swal.fire({
                    title: 'Emin misiniz?',
                    text: "Bu sipariş kaydı kalıcı olarak silinecektir!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e31b23',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Evet, Sil!',
                    cancelButtonText: 'Vazgeç',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#delete-order-form-' + orderId).submit();
                    }
                });
            });
        });
    </script>
@endsection