@extends("backend.shared.backend_theme")
@section("title","Ürün Modülü")
@section("subtitle","Yeni Ürün Ekle")
@section("btn_url",url()->previous())
@section("btn_label","Geri Dön")
@section("btn_icon","arrow-left")
@section("content")
    <form action="{{url("/admin/products/$product->product_id")}}" method="POST" autocomplate="off" novalidate>
        @csrf
        @method("PUT")
        <input type="hidden" name="product_id" value="{{$product->product_id}}">
        <div class="row">
            <div class="col-lg-6">
                <div class="mt-2">
                   <x-input label="Ürün adı" placeholder="Ürün adı giriniz." field="name" value="{{$product->name}}"/>
                </div>
            </div>
            <div class="col-lg-6">
                <div class=""mt-2>
                    <label for="category_id" class="form-label">Kategori seçiniz</label>
                    <select name="category_id" id="category_id" class="form-control">
                        <option value="-1">Seçiniz</option>
                        @foreach($categories as $category)
                            <option value="{{$category->category_id }}" {{$product->category_id == $category->category_id ? "selected" : ""}}>{{$category->name}}</option>
                        @endforeach
                    </select>
                    @error("category_id")
                    <span class="text-danger">{{$message}}</span>
                    @enderror    
                </div>
            </div>
        </div>        
        <div class="row">
            <div class="col-lg-6">
                <div class="mt-2">
                    <x-input label="Ürün fiyatı" placeholder="Fiyat giriniz." field="price" value="{{$product->price}}"/>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mt-2">
                    <x-input label="Eski fiyat" placeholder="Eski fiyat giriniz." field="old_price" value="{{$product->old_price}}"/>
                </div>
            </div>        
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="mt-2">
                    <x-input label="Stok" placeholder="Stok miktarını giriniz." field="stock" value="{{$product->stock}}"/>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="mt-2">
                    <x-input label="Kısa açıklama" placeholder="Kısa açıklama giriniz." field="lead" value="{{$product->lead}}"/>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="mt-2">
                    <x-input label="Detaylı açıklama" placeholder="Detaylı açıklama giriniz." field="description" value="{{$product->description}}"/>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <x-checkbox field="is_active" label="Aktif ürün" checked="{{$product->is_active == 1}}"/>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <button type="submit" class="btn btn-primary mt-2"><span data-feather="save"></span>> KAYDET</button>
            </div>
        </div>                  
    </form>
@endsection    
