<?php
namespace App\Http\Controllers;
use App\Models\{Order,Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class AdminController extends Controller {
 public function login(){return view('admin.login');}
 public function authenticate(Request $r){
  $r->validate(['email'=>'required|email','password'=>'required']);
  if($r->email===env('ADMIN_EMAIL','admin@store.test') && Hash::check($r->password,env('ADMIN_PASSWORD_HASH',Hash::make('ChangeMe123!')))){
   $r->session()->regenerate(); session(['is_admin'=>true]); return redirect()->route('admin.dashboard');
  }
  return back()->withErrors(['email'=>'Invalid admin credentials.']);
 }
 public function logout(){session()->forget('is_admin'); return redirect()->route('admin.login');}
 public function dashboard(){return view('admin.dashboard',['products'=>Product::count(),'orders'=>Order::count(),'sales'=>Order::where('status','!=','cancelled')->sum('total'),'recent'=>Order::latest()->take(6)->get()]);}
 public function products(){return view('admin.products',['products'=>Product::latest()->paginate(15)]);}
 public function storeProduct(Request $r){
  $d=$r->validate(['name'=>'required|string|max:180','name_ar'=>'nullable|string|max:180','description'=>'nullable|string','description_ar'=>'nullable|string','price'=>'required|numeric|min:0','stock'=>'required|integer|min:0','category'=>'required|string|max:100','image'=>'nullable|url','slug'=>'nullable|string|max:200']);
  $d['slug']=$d['slug']?:\Illuminate\Support\Str::slug($d['name']).'-'.uniqid(); $d['is_active']=true; Product::create($d); return back()->with('success','Product created.');
 }
 public function deleteProduct(Product $product){$product->delete();return back()->with('success','Product deleted.');}
 public function orders(){return view('admin.orders',['orders'=>Order::with('items')->latest()->paginate(20)]);}
 public function updateOrder(Request $r,Order $order){$r->validate(['status'=>'required|in:pending,processing,shipped,completed,cancelled']);$order->update(['status'=>$r->status]);return back();}
}
