<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>TarunaMart Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

body{

background:#f1f5f9;
padding:30px;

}

.dashboard{

background:white;
padding:30px;
border-radius:30px;

box-shadow:
0px 10px 30px rgba(0,0,0,.1);

}

.top-card{

border:none;
border-radius:25px;

padding:25px;

color:white;

transition:.4s;

}

.top-card:hover{

transform:translateY(-8px);

}

.table{

border-radius:20px;
overflow:hidden;

}

.product-image{

width:70px;
height:70px;

object-fit:cover;

border-radius:15px;

border:2px solid #ddd;

}

.action-btn{

display:flex;
gap:5px;

}

</style>

</head>

<body>

<div class="container">

<div class="dashboard">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h1 class="fw-bold">

<i class="fa-solid fa-store"></i>
TarunaMart

</h1>

<p class="text-muted">

Sistem Manajemen Barang Modern

</p>

</div>

<a
href="/products/create"
class="btn btn-primary">

<i class="fa-solid fa-plus"></i>

Tambah Barang

</a>

</div>


<div class="row mb-4">

<div class="col-md-4 mb-3">

<div
class="top-card"
style="background:#3b82f6;">

<h5>Total Barang</h5>

<h2>

{{$products->count()}}

</h2>

</div>

</div>


<div class="col-md-4 mb-3">

<div
class="top-card"
style="background:#22c55e;">

<h5>Kategori</h5>

<h2>

4

</h2>

</div>

</div>


<div class="col-md-4 mb-3">

<div
class="top-card"
style="background:#f59e0b;">

<h5>Status</h5>

<h2>

Aktif

</h2>

</div>

</div>

</div>


<div class="table-responsive">

<table class="table table-hover align-middle">

<thead class="table-dark">

<tr>

<th>Foto</th>
<th>Kode</th>
<th>Nama</th>
<th>Kategori</th>
<th>Harga</th>
<th>Stok</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

@foreach($products as $p)

<tr>

<td>

@if($p->foto)

<img
src="{{asset('storage/'.$p->foto)}}"
class="product-image">

@else

<img
src="https://via.placeholder.com/70"
class="product-image">

@endif

</td>

<td>

{{$p->kode_barang}}

</td>

<td>

{{$p->nama_barang}}

</td>

<td>

<span class="badge bg-primary">

{{$p->kategori}}

</span>

</td>

<td>

Rp {{number_format($p->harga,0,",",".")}}

</td>

<td>

{{$p->stok}}

</td>

<td>

<div class="action-btn">

<a
href="/products/{{$p->id}}/edit"
class="btn btn-warning btn-sm">

<i class="fa-solid fa-pen"></i>

</a>


<form
action="/products/{{$p->id}}"
method="POST">

@csrf
@method('DELETE')

<button
type="submit"
onclick="return confirm('Yakin ingin menghapus?')"
class="btn btn-danger btn-sm">

<i class="fa-solid fa-trash"></i>

</button>

</form>

</div>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

</body>

</html>