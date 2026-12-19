@extends("backend.shared.backend_theme")
@section("title","Kullanıcı Modülü")
@section("subtitle","şifre Değiştir")
@section("btn_url",url()->previous())
@section("btn_label","Geri Dön")
@section("btn_icon","arrow-left")
@section("content")
    <form action="{{url("/admin/users/$user->user_id/change-password")}}" method="POST" novalidate>
       @csrf
       <div class="row">
            <div class="col-lg-6">
                <div class="mt-2">
                  <x-input label="Şifre" placeholder="Şifre giriniz." field="password" type="password" />   
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mt-2">
                    <x-input label="Şifre Tekrarı" placeholder="Şifrenizi tekrar giriniz." field="password_confirmation" type="password" />
                </div>       
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <button type="submit" class="btn btn-success mt-2">KAYDET</button>
            </div>
        </div>    
    </form>
@endsection    
