<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->validate([
            'q'=>'nullable|string|max:100','category'=>'nullable|integer',
            'family'=>'nullable|in:Smartphones,Ordinateurs,Montres',
            'brand'=>'nullable|string|max:100','min_price'=>'nullable|numeric|min:0',
            'max_price'=>'nullable|numeric|min:0','sort'=>'nullable|in:price_asc,price_desc,newest',
            'sale'=>'nullable|in:1',
        ]);
        if (isset($search['min_price'],$search['max_price']) && $search['min_price'] > $search['max_price']) {
            return redirect()->route('products.index')->withErrors(['max_price'=>'Le prix maximum doit dépasser le minimum.']);
        }
        $query = Product::with('category')->withCount('reviews')->withAvg('reviews','rating')
            ->when($search['q'] ?? null, fn ($q,$s) => $q->where(fn($inner)=>$inner->where('name','like','%'.$s.'%')->orWhereHas('category',fn($c)=>$c->where('name','like','%'.$s.'%'))))
            ->when($search['category'] ?? null, fn ($q,$id) => $q->where('category_id',$id))
            ->when($search['family'] ?? null, fn ($q,$family) => $q->whereHas('category',fn ($c)=>$c->where('name','like',$family.' · %')))
            ->when($search['brand'] ?? null, fn ($q,$brand) => $q->whereHas('category',fn ($c)=>$c->where('name','like','% · '.$brand)))
            ->when(isset($search['min_price']), fn ($q)=>$q->where('price','>=',$search['min_price']))
            ->when(isset($search['max_price']), fn ($q)=>$q->where('price','<=',$search['max_price']))
            ->when($search['sale'] ?? null, fn ($q)=>$q->whereColumn('compare_at_price','>','price'));
        match ($search['sort'] ?? '') {
            'price_asc' => $query->orderBy('price'), 'price_desc' => $query->orderByDesc('price'),
            'newest' => $query->latest('created_at')->orderByDesc('id'), default => $query->orderBy('id'),
        };
        $products=$query->orderBy('id')->paginate(12)->withQueryString();
        $categories=Category::orderBy('name')->get();
        $brands=$categories->map(fn ($c)=>explode(' · ', $c->name, 2)[1] ?? null)->filter()->unique()->sort()->values();
        return view('products.index', compact('products','categories','brands'));
    }
    public function byCategory(Category $category)
    {
        $products = $category->products()->with('category')->withCount('reviews')->withAvg('reviews','rating')->orderBy('id')->paginate(12);
        return view('products.by-category', compact('category','products'));
    }
    public function show(Product $product) {
        $product->load('category')->loadCount('reviews')->loadAvg('reviews','rating');
        $similar=Product::with('category')->withCount('reviews')->withAvg('reviews','rating')->where('category_id',$product->category_id)->where('id','!=',$product->id)->limit(3)->get();
        $reviews=$product->reviews()->with('user')->latest()->paginate(10);
        $canReview=auth()->check() && auth()->user()->orders()->whereIn('status',['confirmed','shipped'])->whereHas('items',fn($q)=>$q->where('product_id',$product->id))->exists();
        $myReview=auth()->check() ? $product->reviews()->where('user_id',auth()->id())->first() : null;
        return view('products.show',compact('product','similar','reviews','canReview','myReview'));
    }
    public function create()
    {
        Gate::authorize('create', Product::class);
        return view('products.create',['product'=>new Product,'categories'=>Category::orderBy('name')->get()]);
    }
    public function store(Request $request)
    {
        Gate::authorize('create', Product::class);
        Product::create($this->validated($request));
        return redirect()->route('products.index')->with('success','Produit ajouté.');
    }
    public function edit(Product $product)
    {
        Gate::authorize('update', $product);
        return view('products.edit',['product'=>$product,'categories'=>Category::orderBy('name')->get()]);
    }
    public function update(Request $request, Product $product)
    {
        Gate::authorize('update', $product);
        $product->update($this->validated($request));
        return redirect()->route('products.show',$product)->with('success','Produit modifié.');
    }
    public function destroy(Product $product)
    {
        Gate::authorize('delete', $product);
        $product->delete();
        return redirect()->route('products.index')->with('success','Produit supprimé.');
    }
    private function validated(Request $request): array
    {
        return $request->validate(['name'=>'required|string|max:255','description'=>'nullable|string','price'=>'required|numeric|min:0|max:99999999.99','stock'=>'nullable|integer|min:0|max:1000000','compare_at_price'=>'nullable|numeric|gt:price|max:99999999.99','category_id'=>'required|exists:categories,id','image'=>['nullable', 'string', Rule::in(array_keys(json_decode(file_get_contents(public_path('images/products/sources.json')), true))) ]]);
    }
}
