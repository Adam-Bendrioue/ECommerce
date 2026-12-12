<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class CategoryController extends Controller
{
    public function index() { return view('categories.index',['categories'=>Category::withCount('products')->orderBy('name')->get()]); }
    public function create() { return view('categories.create',['category'=>new Category]); }
    public function store(Request $request)
    {
        Category::create($this->validated($request));
        return redirect()->route('categories.index')->with('success','Catégorie ajoutée.');
    }
    public function show(Category $category) { return redirect()->route('categories.products',$category); }
    public function edit(Category $category) { return view('categories.edit',compact('category')); }
    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request,$category));
        return redirect()->route('categories.index')->with('success','Catégorie modifiée.');
    }
    public function destroy(Category $category)
    {
        if ($category->products()->exists()) return back()->withErrors(['category'=>'Supprimez ou déplacez les produits avant cette catégorie.']);
        $category->delete();
        return back()->with('success','Catégorie supprimée.');
    }
    private function validated(Request $request, ?Category $category=null): array
    {
        $unique=Rule::unique('categories','name');
        if ($category) $unique->ignore($category);
        return $request->validate(['name'=>['required','string','max:255',$unique],'description'=>'nullable|string']);
    }
}
