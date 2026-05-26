<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Barang - TarunaMart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

body{
min-height:100vh;

background:
linear-gradient(
135deg,
#0f172a,
#1e293b,
#4f46e5
);

padding:40px;
}

.edit-card{

background:rgba(255,255,255,.12);

backdrop-filter:blur(15px);

border-radius:30px;

padding:35px;

color:white;

border:1px solid rgba(255,255,255,.2);

box-shadow:
0 8px 32px rgba(0,0,0,.3);

}

.form-control,
.form-select{

height:55px;

border-radius:15px;

border:none;

background:rgba(255,255,255,.15);

color:white;

}

.form-control:focus,
.form-select:focus{

background:rgba(255,255,255,.2);

color:white;

box-shadow:
0 0 15px rgba(99,102,241,.5);

}

.form-label{

font-weight:bold;

}

.btn-modern{

height:50px;

border-radius:15px;

font-weight:bold;

}

.title{

font-weight:bold;
font-size:35px;

}

.subtitle{

color:#d1d5db;

}

.preview-image{

width:140px;
height:140px;

object-fit:cover;

border-radius:15px;

margin-top:15px;

border:3px solid white;

}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="edit-card">

<div class="text-center mb-4">

<h1 class="title">

<i class="fa-solid fa-pen-to-square"></i>

Edit Barang

</h1>

<p class="subtitle">

Perbarui data barang TarunaMart

</p>

</div>


@if($errors->any())

<div class="alert alert-danger">

<ul>

@foreach($errors->all() as $error)

<li>{{$error}}</li>

@endforeach

</ul>

</div>

@endif


<form
action="/products/{{$product->id}}"
method="POST"
enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">

Kode Barang

</label>

<input
type="text"
name="kode_barang"
class="form-control"
value="{{$product->kode_barang}}">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Nama Barang

</label>

<input
type="text"
name="nama_barang"
class="form-control"
value="{{$product->nama_barang}}">

</div>

</div>


<div class="row">

<div class="col-md-4 mb-3">

<label class="form-label">

Kategori

</label>

<select
name="kategori"
class="form-select">

<option value="Elektronik"
{{$product->kategori=="Elektronik" ? 'selected' : ''}}>

Elektronik

</option>

<option value="Pakaian"
{{$product->kategori=="Pakaian" ? 'selected' : ''}}>

Pakaian

</option>

<option value="Makanan"
{{$product->kategori=="Makanan" ? 'selected' : ''}}>

Makanan

</option>

<option value="ATK"
{{$product->kategori=="ATK" ? 'selected' : ''}}>

ATK

</option>

</select>

</div>


<div class="col-md-4 mb-3">

<label class="form-label">

Harga

</label>

<input
type="number"
name="harga"
class="form-control"
value="{{$product->harga}}">

</div>


<div class="col-md-4 mb-3">

<label class="form-label">

Stok

</label>

<input
type="number"
name="stok"
class="form-control"
value="{{$product->stok}}">

</div>

</div>


<div class="mb-4">

<label class="form-label">

Foto Barang

</label>

<input
type="file"
name="foto"
class="form-control">

@if($product->foto)

<div class="text-center">

<img
src="{{asset('storage/'.$product->foto)}}"
class="preview-image">

</div>

@endif

</div>


<div class="row mt-4">

<div class="col-md-6 mb-2">

<button
type="submit"
class="btn btn-success btn-modern w-100">

<i class="fa-solid fa-floppy-disk"></i>

Update Data

</button>

</div>


<div class="col-md-6">

<a
href="/products"
class="btn btn-secondary btn-modern w-100">

<i class="fa-solid fa-arrow-left"></i>

Kembali

</a>

</div>

</div>

</form>

</div>

</div>

</div>

</div>

</body>

</html>