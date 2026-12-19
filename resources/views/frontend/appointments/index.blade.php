@extends('frontend.home.main_master')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Servis Randevularım</h4>
            <p class="text-muted small mb-0">Oluşturduğunuz tüm araç bakım ve servis randevularınızı buradan takip edebilirsiniz.</p>
        </div>
        <a href="{{ route('appointments.create') }}" class="btn btn-warning text-dark fw-bold px-3">
            <i class="fa-solid fa-calendar-plus me-1"></i> Yeni Randevu Al
        </a>
    </div>

    @if($appointments->isEmpty())
        <div class="bg-white p-5 rounded-3 border text-center shadow-sm">
            <i class="fa-regular fa-calendar-xmark fs-1 text-muted mb-3 d-block"></i>
            <h5 class="fw-bold text-dark">Henüz Bir Randevunuz Yok</h5>
            <p class="text-muted small">Periyodik bakım veya arıza onarımı için hemen randevu oluşturabilirsiniz.</p>
            <a href="{{ route('appointment.create') }}" class="btn btn-warning fw-bold text-dark">Hemen Randevu Al</a>
        </div>
    @else
        <div class="row g-3">
            @foreach($appointments as $item)
                @php
                    $status = mb_strtolower($item->status ?? 'onaylandı');
                    $badgeClass = match($status) {
                        'onaylandı', 'confirmed' => 'bg-success text-white',
                        'iptal edildi', 'cancelled' => 'bg-danger text-white',
                        'tamamlandı', 'completed' => 'bg-secondary text-white',
                        default => 'bg-warning text-dark',
                    };
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="bg-white p-4 rounded-3 border h-100 shadow-sm d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge {{ $badgeClass }} px-3 py-2 rounded-pill small">
                                    {{ ucfirst($item->status ?? 'Kayıt Alındı') }}
                                </span>
                                <small class="text-muted fw-bold">
                                    <i class="fa-solid fa-hashtag"></i> {{ $item->plate_number ?? 'Randevu' }}
                                </small>
                            </div>

                            <h6 class="fw-bold text-dark mb-2">
                                <i class="fa-solid fa-wrench text-warning me-2"></i>
                                {{ $item->service->name ?? 'Servis Bakım Hizmeti' }}
                            </h6>

                            <div class="text-muted small mb-2">
                                <i class="fa-solid fa-car me-2"></i>
                                <strong>Araç:</strong> 
                                {{ $item->vehicle_make != 'Belirtilmedi' ? $item->vehicle_make : '' }} 
                                {{ $item->vehicle_model ?? '' }}
                                @if(!empty($item->plate_number))
                                    ({{ $item->plate_number }})
                                @endif
                            </div>

                            <div class="text-muted small mb-2">
                               <i class="fa-regular fa-calendar me-2"></i>
                              <strong>Tarih:</strong> 
                               {{ \Carbon\Carbon::parse($item->appointment_date)->format('d.m.Y') }}
                               @if(!empty($item->start_time))
                                 - <span class="fw-bold text-dark"><i class="fa-regular fa-clock ms-1 me-1"></i>{{ substr($item->start_time, 0, 5) }}</span>
                               @endif
                            </div>
                            

                            @if(!empty($item->note))
                                <div class="bg-light p-2 rounded small text-secondary mt-2">
                                    <strong>Not:</strong> {{ Str::limit($item->note, 80) }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection