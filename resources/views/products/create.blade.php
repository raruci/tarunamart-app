<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Tambah Barang - TarunaMart</title>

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

.form-card{

background:rgba(255,255,255,.12);

backdrop-filter:blur(15px);

padding:35px;

border-radius:30px;

color:white;

border:1px solid rgba(255,255,255,.2);

box-shadow:
0 8px 32px rgba(0,0,0,.3);

}

.form-control,
.form-select{

height:55px;

border:none;

border-radius:15px;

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

.btn-modern{

height:50px;

border-radius:15px;

font-weight:bold;

}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="form-card">

<div class="text-center mb-4">

<h1>

<i class="fa-solid fa-circle-plus"></i>

Tambah Barang

</h1>

<p class="text-light">

Masukkan data barang baru

</p>

</div>

<form
action="/products"
method="POST"
enctype="multipart/form-data">
@csrf

<div class="row">

<div class="col-md-6 mb-3">

<label>Kode Barang</label>

<input
type="text"
name="kode_barang"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label>Nama Barang</label>

<input
type="text"
name="nama_barang"
class="form-control">

</div>

</div>


<div class="row">

<div class="col-md-4 mb-3">

<label>Kategori</label>

<select
name="kategori"
class="form-select">

<option>Elektronik</option>
<option>Pakaian</option>
<option>Makanan</option>
<option>ATK</option>

</select>

</div>

<div class="col-md-4 mb-3">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control">

</div>

<div class="col-md-4 mb-3">

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control">

</div>

</div>

<div class="row mt-4">

<div class="col-md-6">

<button
type="submit"
class="btn btn-success btn-modern w-100">

<i class="fa-solid fa-floppy-disk"></i>

<div class="col-md-12 mb-3">

<label>Foto Barang</label>

<input
type="file"
name="foto"
class="form-control">

</div>

Simpan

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