@extends("backend.shared.backend_theme")
@section("title", "Randevu Modülü [Toplam Randevu= ". $totalAppointments . "]")
@section("subtitle","Gelen Randevular")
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
                <th scope="col">Müşteri Adı</th>
                <th scope="col">Plaka / Araç</th>
                <th scope="col">Hizmet</th>
                <th scope="col">Tarih</th>
                <th scope="col">İşlemler</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $app)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $app->customer_name }}</td>
                    <td>
                        <strong>{{ strtoupper($app->plate_number) }}</strong> <br>
                        <small>{{ $app->vehicle_make }} {{ $app->vehicle_model }}</small>
                    </td>
                    <td>{{ $app->service->name ?? 'Hizmet Belirtilmedi' }}</td>
                    <td>{{ \Carbon\Carbon::parse($app->appointment_date)->format('d.m.Y') }} {{ $app->start_time }}</td>
                    <td>
                        <ul class="nav float-start">
                            <li class="nav-item">
                                <a href="javascript:void(0)" 
   class="nav-link text-primary btn-detail-view" 
   data-name="{{ $app->customer_name }}"
   data-phone="{{ $app->customer_phone }}"
   data-vehicle="{{ $app->vehicle_make }} {{ $app->vehicle_model }}"
   data-plate="{{ strtoupper($app->plate_number) }}"
   data-service="{{ $app->service->name ?? 'Belirtilmedi' }}"
   data-time="{{ \Carbon\Carbon::parse($app->appointment_date)->format('d.m.Y') }} - {{ $app->start_time }}"
   data-note="{{ $app->note ?? 'Not bırakılmamış.' }}">
    <span data-feather="edit"></span> Detay
</a>
                            </li>
                            <li class="nav-item">
                                <!-- Silme Formu -->
                                <form action="{{ route('admin.appointments.destroy', $app->id) }}" method="POST" id="delete-form-{{ $app->id }}" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>

                                <!-- Silme Butonu -->
                                <a href="javascript:void(0)" class="nav-link text-danger btn-delete-appointment" data-id="{{ $app->id }}">
                                    <span data-feather="trash-2"></span> Sil
                                </a>
                            </li>
                        </ul>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Henüz bir randevu kaydı bulunamadı.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        $(document).ready(function() {
            $('.btn-detail-view').on('click', function() {
    // Butondaki dataları oku
    let name = $(this).data('name');
    let phone = $(this).data('phone');
    let vehicle = $(this).data('vehicle');
    let plate = $(this).data('plate');
    let service = $(this).data('service');
    let time = $(this).data('time');
    let note = $(this).data('note');

    // Modal içindeki yerlerine yaz
    $('#detay_customer_name').text(name);
    $('#detay_customer_phone').text(phone);
    $('#detay_vehicle').text(vehicle);
    $('#detay_plate').text(plate);
    $('#detay_service').text(service);
    $('#detay_time').text(time);
    $('#detay_note').text(note);

    // Modalı aç
    $('#appointmentDetailModal').modal('show');
});
            // Feather ikonlarını başlat (İkonlar görünmüyorsa bu çözer)
            if (typeof feather !== 'undefined') {
                feather.replace();
            }

            // Silme butonuna tıklandığında
            $('.btn-delete-appointment').on('click', function(e) {
                e.preventDefault();
                let appointmentId = $(this).data('id');
                
                Swal.fire({
                    title: 'Emin misiniz?',
                    text: "Bu randevu kaydı kalıcı olarak silinecektir!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e31b23', // Shell Kırmızısı
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Evet, Sil!',
                    cancelButtonText: 'Vazgeç',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Onay verilirse ilgili gizli formu gönder
                        $('#delete-form-' + appointmentId).submit();
                    }
                });
            });
        });
    </script>

    <style>
        .nav-link { cursor: pointer; }
        .table td { vertical-align: middle; }
    </style>
<!-- Randevu Detay Modalı -->
<div class="modal fade" id="appointmentDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header bg-danger text-white" style="border-radius: 20px 20px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fas fa-info-circle me-2"></i> Randevu Detayları</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="small text-muted d-block">Müşteri Adı</label>
                        <strong id="detay_customer_name" class="fs-5">-</strong>
                    </div>
                    <div class="col-6">
                        <label class="small text-muted d-block">Telefon</label>
                        <strong id="detay_customer_phone" class="fs-5">-</strong>
                    </div>
                    <hr class="my-2">
                    <div class="col-6">
                        <label class="small text-muted d-block">Araç Marka / Model</label>
                        <strong id="detay_vehicle">-</strong>
                    </div>
                    <div class="col-6">
                        <label class="small text-muted d-block">Plaka</label>
                        <strong id="detay_plate" class="text-uppercase text-danger">-</strong>
                    </div>
                    <div class="col-12">
                        <label class="small text-muted d-block">Hizmet</label>
                        <strong id="detay_service">-</strong>
                    </div>
                    <div class="col-12 bg-light p-3 rounded-3">
                        <label class="small text-muted d-block"><i class="fas fa-calendar-alt me-1"></i> Randevu Zamanı</label>
                        <strong id="detay_time" class="text-dark">-</strong>
                    </div>
                    <div class="col-12 mt-3">
                        <label class="small text-muted d-block"><i class="fas fa-comment-dots me-1"></i> Müşteri Notu</label>
                        <div id="detay_note" class="p-2 border rounded small italic text-secondary" style="min-height: 50px;">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Kapat</button>
            </div>
        </div>
    </div>
</div>
@endsection