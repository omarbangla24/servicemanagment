<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::all();
        return view('pages.services.category.index', compact('categories'));
    }

    public function create()
    {
        return view('pages.services.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        \App\Models\Category::create($request->all());
        \RealRashid\SweetAlert\Facades\Alert::success('Success', 'Category created successfully');
        return redirect()->route('indexCategory');
    }

    public function edit($id)
    {
        $category = \App\Models\Category::findOrFail($id);
        return view('pages.services.category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $category = \App\Models\Category::findOrFail($id);
        $category->update($request->all());
        \RealRashid\SweetAlert\Facades\Alert::success('Success', 'Category updated successfully');
        return redirect()->route('indexCategory');
    }

    public function delete($id)
    {
        $category = \App\Models\Category::findOrFail($id);
        $category->delete();
        \RealRashid\SweetAlert\Facades\Alert::success('Success', 'Category deleted successfully');
        return redirect()->back();
    }
}
