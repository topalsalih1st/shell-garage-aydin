<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shell Garage Aydın | Randevu Oluştur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4 p-md-5">
                    
                <form action="{{ route('appointments.store') }}" method="POST" id="appointmentForm">
                    @csrf
                       <div class="row g-4">
                          <div class="col-md-6">
                          <label class="form-label fw-bold">Yapılacak İşlem</label>
                          <select name="service_id" id="service_id" class="form-select" required>
                            <option value="">İşlem Seçiniz...</option>
                            @foreach($services as $service)
                               <option value="{{ $service->id }}">{{ $service->name }}</option>
                            @endforeach
                           </select>
                       </div>

                       <div class="col-md-6">
                          <label class="form-label fw-bold">Randevu Tarihi</label>
                          <input type="date" name="appointment_date_input" id="appointment_date"  class="form-control" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required>
                       </div>

        <div class="col-12 mt-4">
            <h5 class="text-danger fw-bold"><i class="fas fa-clock me-2"></i> Müsait Saatler</h5>
            <div id="slots_container" class="d-flex flex-wrap gap-2 mt-3 p-3 bg-light rounded border border-dashed border-secondary">
                <p class="text-muted mb-0">Lütfen önce hizmet ve tarih seçiniz...</p>
            </div>
            <input type="hidden" name="start_time" id="selected_time_input" required>
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-bold">Plaka</label>
            <input type="text" name="plate_number" class="form-control text-uppercase" required>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Araç Marka / Model</label>
            <input type="text" name="vehicle_model" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Ad Soyad</label>
            <input type="text" name="customer_name" class="form-control" required>
        </div>
        <div class="col-md-12">
            <label class="form-label small fw-bold">Telefon</label>
            <input type="text" name="customer_phone" class="form-control" required>
        </div>
        <div class="col-md-12 mt-3">
           <label class="form-label small fw-bold">Eklemek İstedikleriniz (Opsiyonel)</label>
           <textarea name="note" class="form-control shadow-sm" rows="3" placeholder="Aracınızla ilgili belirtmek istediğiniz özel bir durum var mı?"></textarea>
        </div>
    </div>

    <div class="mt-5 text-center">
        <button type="submit" class="btn btn-danger btn-lg w-100 rounded-pill fw-bold">
            RANDEVUYU TAMAMLA
        </button>
    </div>
</form>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>   
$(document).ready(function() {
    $('#service_id, #appointment_date').on('change', function() {
        var sId = $('#service_id').val();
        var date = $('#appointment_date').val();

        if (sId && date) {
            $('#slots_container').html('Sorgulanıyor...');
            $.ajax({
                url: "{{ url('/randevu/musait-saatler') }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    service_id: sId,
                    appointment_date_input: date // Yeni isimle gönderiyoruz
                },
                success: function(data) {
                    var html = '';
                    data.forEach(function(slot) {
                        html += '<button type="button" class="btn btn-outline-dark time-slot fw-bold" data-time="'+slot+'">'+slot+'</button>';
                    });
                    $('#slots_container').html(html || 'Dolu.');
                }
            });
        }
    });

    $(document).on('click', '.time-slot', function() {
        $('.time-slot').removeClass('btn-danger text-white').addClass('btn-outline-dark');
        $(this).removeClass('btn-outline-dark').addClass('btn-danger text-white');
        $('#selected_time_input').val($(this).data('time'));
    });

    $('#appointmentForm').on('submit', function(e) {
        e.preventDefault();
        if (!$('#selected_time_input').val()) {
            alert('Saat seçiniz!'); return;
        }

        Swal.fire({
            title: 'Başarılı!',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false,
            willClose: () => {
                document.getElementById('appointmentForm').submit();
            }
        });
    });
});
</script>

<style>
    .time-slot { min-width: 90px; margin: 5px; }
    .border-dashed { border-style: dashed !important; }
</style>

</body>
</html>