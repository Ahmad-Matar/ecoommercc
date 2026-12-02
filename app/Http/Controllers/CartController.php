<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
class CartController extends Controller {
 public function index(){return view('store.cart',['cart'=>session('cart',[])]);}
 public function add(Product $product, Request $request){
  if(!$product->is_active || $product->stock<1) return back()->with('error','This product is unavailable.');
  $cart=session('cart',[]); $id=$product->id; $qty=(int)($cart[$id]['quantity']??0)+max(1,(int)$request->input('quantity',1));
  if($qty>$product->stock) return back()->with('error','Requested quantity exceeds available stock.');
  $cart[$id]=['name'=>$product->name,'name_ar'=>$product->name_ar,'price'=>(float)$product->price,'image'=>$product->image,'quantity'=>$qty];
  session(['cart'=>$cart]); return back()->with('success','Product added to cart.');
 }
 public function update(Product $product, Request $request){
  $qty=max(1,(int)$request->quantity); $cart=session('cart',[]);
  if(isset($cart[$product->id])) { if($qty>$product->stock) return back()->with('error','Not enough stock.'); $cart[$product->id]['quantity']=$qty; session(['cart'=>$cart]); }
  return back();
 }
 public function remove(Product $product){$cart=session('cart',[]); unset($cart[$product->id]); session(['cart'=>$cart]); return back();}
}
