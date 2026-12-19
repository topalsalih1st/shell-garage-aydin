@extends("backend.shared.backend_theme")
@section("title","Ürün Modülü")
@section("subtitle","Yeni Ürün Ekle")
@section("btn_url",url()->previous())
@section("btn_label","Geri Dön")
@section("btn_icon","arrow-left")
@section("content")
    <form action="{{url("/admin/products")}}" method="POST" autocomplate="off" novalidate>
        @csrf
        <div class="row">
            <div class="col-lg-6">
                <div class="mt-2">
                  <x-input label="Ürün adı" placeholder="Ürün adı giriniz." field="name"/>   
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mt-2">
                    <label class="form-label fw-bold">Ürün Kategorisi / Türü</label>
    <select name="category_id" class="form-select" required>
        <option value="">Kategori Seçiniz</option>
        @foreach($categories as $category)
            <option value="{{ $category->category_id ?? $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>
                </div>    
            </div>     
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="mt-2">
                  <x-input label="Ürün fiyatı" placeholder="Fiyat giriniz." field="price"/>   
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mt-2">
                  <x-input label="Eski fiyat" placeholder="Eski fiyat giriniz." field="old_price"/>   
                </div>
            </div>       
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="mt-2">
                  <x-input label="Stok" placeholder="Stok miktarını giriniz." field="stock"/>   
                </div>
            </div>      
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="mt-2">
                  <x-input label="Kısa Açıklama" placeholder="Kısa açıklama giriniz." field="lead"/>   
                </div>
            </div>      
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="mt-2">
                  <x-textarea label="Detaylı Açıklama" placeholder="Detaylı açıklama giriniz." field="description"/>  
                </div>
            </div>      
        </div>
        <div class="row">
            <div class="col-lg-6">
                <x-checkbox field="is_active" label="Aktif Ürün."/>
            </div>     
        <div class="row">
            <div class="col-12">
                <button type="submit" class="btn btn-primary mt-2"><span data-feather="save"></span>KAYDET</button>
            </div>
        </div>    
    </form>
</div> 
</div> </main> </div> </div>
@endsection