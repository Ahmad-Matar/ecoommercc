<?php
namespace App\Http\Controllers;
use App\Models\{Order,OrderItem,Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class OrderController extends Controller {
 public function checkout(){ $cart=session('cart',[]); if(!$cart) return redirect()->route('cart.index'); return view('store.checkout',['cart'=>$cart,'total'=>$this->total($cart)]); }
 private function total($cart){return collect($cart)->sum(fn($x)=>$x['price']*$x['quantity']);}
 public function place(Request $request){
  $data=$request->validate(['customer_name'=>'required|string|max:120','phone'=>'required|string|max:40','email'=>'nullable|email|max:150','address'=>'required|string|max:1000','notes'=>'nullable|string|max:1000']);
  $cart=session('cart',[]); if(!$cart) return redirect()->route('cart.index');
  $order=DB::transaction(function() use($cart,$data){
   $total=0; $products=[];
   foreach($cart as $id=>$item){$p=Product::lockForUpdate()->findOrFail($id); if(!$p->is_active || $p->stock<$item['quantity']) throw \Illuminate\Validation\ValidationException::withMessages(['cart'=>'Stock changed. Please review your cart.']); $products[]=[$p,$item]; $total += $p->price*$item['quantity'];}
   $order=Order::create($data+['total'=>$total,'status'=>'pending','payment_method'=>'cash_on_delivery']);
   foreach($products as [$p,$item]){OrderItem::create(['order_id'=>$order->id,'product_id'=>$p->id,'product_name'=>$p->name,'quantity'=>$item['quantity'],'unit_price'=>$p->price,'line_total'=>$p->price*$item['quantity']]); $p->decrement('stock',$item['quantity']);}
   return $order;
  });
  session()->forget('cart'); return redirect()->route('orders.success',$order);
 }
 public function success(Order $order){return view('store.success',compact('order'));}
}
