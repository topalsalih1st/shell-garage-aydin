@extends("backend.shared.backend_theme")
@section("title","Ürün Modülü")
@section("subtitle","Ürünler")
@section("btn_url",url("/admin/products/create"))
@section("btn_label","Yeni Ekle")
@section("btn_icon","plus")
@section("content")
   <table class="table table-striped table-sm"> 
    <thead> 
      <tr> 
        <th scope="col">Sıra No</th> 
        <th scope="col">Ürün Adı</th>
        <th scope="col">Kategori</th>
        <th scope="col">Fiyat</th>
        <th scope="col">Eski Fiyat</th>
        <th scope="col">Stok</th>
        <th scope="col">Durum</th>
        <th scope="col">İşlemler</th> 
      </tr> 
    </thead> 
    <tbody> 
    @if(count($products) > 0)
      @foreach($products as $product)
    <tr id="{{ $product->product_id }}"> 
      <td>{{$loop->iteration}}</td> 
      <td>{{$product->name}}</td> 
      <td>{{$product->category?->name ?? 'Kategorisiz'}}</td>
      <td>{{$product->price}}</td>
      <td>{{$product->old_price}}</td>
      <td>{{$product->stock}}</td>
      <td>
      @if($product->is_active==1)
      <span class="badge text-bg-success">Aktif</span>
      @else
      <span class="badge text-bg-danger">Pasif</span>
      @endif

    </td>
      <td>
        <ul class="nav float-start">
          <li class="nav-item">
            <a class="nav-link text-black" href="{{url("/admin/products/$product->product_id/edit")}}">
              <span data-feather="edit"></span>
              Güncelle
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link list-item-delete text-black" href="{{url("/admin/products/$product->product_id")}}">
              <span data-feather="trash-2"></span>
              Sil
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-black" href="{{url("/admin/products/$product->product_id/images")}}" >
              <span data-feather="image"></span>
              Fotoğraflar
            </a>
          </li>
        </ul>
      </td>
    </tr>
      @endforeach
    @else
    <tr> 
      <td colspan="7">
        <p class="text-center">Herhangi bir kayıt bulunamadı.</p>
      </td> 
    </tr>
    @endif    
  </tbody> 
    </table>
@endsection
