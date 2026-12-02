<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
class StoreController extends Controller {
 public function index(Request $request) {
  $q = Product::where('is_active', true);
  if ($request->filled('q')) $q->where(function($w) use ($request){$w->where('name','like','%'.$request->q.'%')->orWhere('name_ar','like','%'.$request->q.'%');});
  if ($request->filled('category')) $q->where('category',$request->category);
  return view('store.index',['products'=>$q->latest()->paginate(12),'categories'=>Product::where('is_active',true)->distinct()->pluck('category')]);
 }
 public function show(Product $product){ abort_unless($product->is_active,404); return view('store.show',compact('product')); }
 public function language($locale){ if(!in_array($locale,['en','ar'])) abort(404); session(['locale'=>$locale]); return back(); }
}
