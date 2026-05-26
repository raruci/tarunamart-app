<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view(
            'products.index',
            compact('products')
        );
    }


    public function create()
    {
        return view('products.create');
    }


    public function store(Request $request)
    {

        $request->validate([

            'kode_barang'=>'required|unique:products',

            'nama_barang'=>'required',

            'kategori'=>'required',

            'harga'=>'required|numeric',

            'stok'=>'required|numeric',

            'foto'=>'nullable|image|mimes:jpg,jpeg,png|max:2048'

        ]);


        $data = $request->except('foto');


        if($request->hasFile('foto'))
        {

            $data['foto'] = $request
            ->file('foto')
            ->store(
                'products',
                'public'
            );

        }


        Product::create($data);

        return redirect('/products')
        ->with(
            'success',
            'Data berhasil ditambahkan'
        );
    }


    public function edit(Product $product)
    {

        return view(
            'products.edit',
            compact('product')
        );

    }


    public function update(
        Request $request,
        Product $product
    )
    {

        $request->validate([

            'kode_barang'=>'required',

            'nama_barang'=>'required',

            'kategori'=>'required',

            'harga'=>'required|numeric',

            'stok'=>'required|numeric',

            'foto'=>'nullable|image|mimes:jpg,jpeg,png|max:2048'

        ]);


        $data = $request->except('foto');


        if($request->hasFile('foto'))
        {

            if(
                $product->foto &&
                Storage::disk('public')
                ->exists($product->foto)
            )
            {

                Storage::disk('public')
                ->delete($product->foto);

            }


            $data['foto'] = $request
            ->file('foto')
            ->store(
                'products',
                'public'
            );

        }


        $product->update($data);


        return redirect('/products')
        ->with(
            'success',
            'Data berhasil diperbarui'
        );

    }


    public function destroy(Product $product)
    {

        if(
            $product->foto &&
            Storage::disk('public')
            ->exists($product->foto)
        )
        {

            Storage::disk('public')
            ->delete($product->foto);

        }


        $product->delete();

        return redirect('/products')
        ->with(
            'success',
            'Data berhasil dihapus'
        );

    }
}