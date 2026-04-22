<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categories;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Categories::all();
        $user = Auth::user();
        if($user->role === 'admin'){
            return view('DashboardAdmin.Categories.index',compact('categories'));
        }
        else{
            return redirect()->intended(route('beranda.index'));
        }
    }
    public function create()
    {
        return view('DashboardAdmin.Categories.Create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories|max:255'
        ]);
        Categories::create($request->all());

        return redirect ()->route ('categories.index')->with ('success','kategori berhasil ditambahkan');
    }
    public function edit(Categories  $category)
    {
        return view ('DashboardAdmin.Categories.Edit',compact ('category'));
    }
    public function update (Request $request, Categories $category)
    {
        $request ->validate([
        'name' => 'required|max:255|unique:categories,name,'. $category ->id
    ]);
        $category->update($request->all());
        return redirect ()->route('categories.index')->with('success','kategori berhasil diperbarui.');
    }
    public function destroy(Categories $category)
    {
        $category ->delete();
        return redirect()->route('categories.index')->with ('success','kategori berhasil dihapus.');
    }
}



