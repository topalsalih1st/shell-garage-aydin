@extends('frontend.home.main_master')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 text-center">
            <div class="card border-0 shadow-sm p-5" style="border-radius: 12px;">
                <div class="mb-4">
                    <i class="fa-solid fa-circle-check text-success" style="font-size: 70px;"></i>
                </div>
                <h3 class="fw-bold text-dark mb-2">Siparişiniz Başarıyla Alındı!</h3>
                <p class="text-muted mb-4">
                    Siparişiniz işleme alındı. Hazırlandığında ve kargoya verildiğinde sizi bilgilendireceğiz.
                </p>

                <div class="bg-light p-3 rounded mb-4 border">
                    <span class="text-muted small d-block">Sipariş Numaranız:</span>
                    <span class="fs-4 fw-bold text-danger">{{ $order->code }}</span>
                </div>

                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ url('/') }}" class="btn btn-outline-dark px-4 py-2 fw-semibold" style="border-radius: 8px;">
                        Alışverişe Devam Et
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection