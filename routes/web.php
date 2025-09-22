<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Cache;



Route::get('/', function () {

return redirect('/home');
});


Route::get('home', function () {
   
$expirationTime = 3600; 
$products = Cache::remember('products_all', $expirationTime, function () {

      return Product::select('id', 'title', 'short_description', 'price', 'image_path')->inRandomOrder()
        ->take(6)->get();

    });
  

   $expirationTime = 3600; 

    $homepage_categories = Cache::remember('categories_all', $expirationTime, function () {

      return Category::select('id', 'title', 'image_path')->get();
    });
   $user = [];
  

   
$user = auth()->id();
  $cart = session()->get('cart');
    $cart_no = is_array($cart) ? count($cart) : 0;
   
    return view('home', ['products' => $products, 'users' => $user, 'homepage_categories' => $homepage_categories, 'cart_no'=>$cart_no]);
})->name('home');



Route::get('/admin_dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return view('admin_dashboard');
    }
    return redirect()->route('dashboard');
})->middleware(['auth'])->name('admin_dashboard');

// Regular user dashboard route 
Route::get('/dashboard', function () {
   
        if (!auth()->check()) {
        return redirect()->route('login')->with('error', 'You must be logged in to access the dashboard.');
    }

      $user_ordercount = Order::where('user_id', auth()->id())->count();
      $user_transactioncount = 27;
    $user_details = User::where('id', auth()->id())->first();
    $user_address = Address::where('user_id', auth()->id())->get();
      $cart = session()->get('cart');

$cart_no = is_array($cart) ? count($cart) : 0;
    return view('dashboard', ['user_address'=>$user_address,'user_details' => $user_details, 'user_ordercount' =>$user_ordercount,'user_transactioncount'=>$user_transactioncount,'cart_no'=>$cart_no]);
})->middleware(['auth'])->name('dashboard');


Route::get('/user_orders' , function(){
     $user_id = auth()->id();
      $user_order_get = Order::where('user_id', $user_id)->get();
 return view('user_orders', ['user_order_get' => $user_order_get]);
});

Route::get('/user_address' , function(){
     $user_id = auth()->id();
      $user_address_get = Address::where('user_id', $user_id)->get();
 return view('user_address', ['user_address_get' => $user_address_get]);
});


Route::get('/mencart_products' , function(){
    
 $products = Cache::get('products_all') ?? Product::all();
 

 return view('mencart_products', ['products' => $products]);


});





Route::get('/insert_product' , function(){
      $homepage_categories = Category::all();
 return view('/insert_product', ['homepage_categories' => $homepage_categories]);
});




Route::get('/catProducts/{category}' , function(Category $category){
      $cat_prods = Product::where('category' ,$category->id)->get();
 return view('/catProducts', ['cat_prods' =>  $cat_prods]);
});




Route::post('/insertProduct', [UserController::class, 'insert_product']);
Route::post('/insertCategory', [UserController::class, 'insert_category']);

Route::get('/view_categories', function () {
    $categories = Category::all();
    return view('view_categories', ['categories' => $categories]);
});


Route::get('/insert_category', function () {
    $categories = Category::all();
    return view('insert_category', ['categories' => $categories]);
});

Route::get('/homepage_categories', function () {
// $homepage_categories = Category::all();
           $homepage_categories = Cache::get('categories_all') ?? Category::all();


        return view('homepage_categories', ['homepage_categories' => $homepage_categories]);

});

Route::get('/home_products' , function(){
      // $home_products = Product::all();
             $home_products = Cache::get('products_all') ?? Product::all();

     return view('home_products', ['home_products' => $home_products]);

});


Route::get('/view_products' , function(){
   $products = Product::all();
    return view('view_products', ['products' => $products]);
});




Route::get('/productDetails/{product}' , function(Product $product){
        $homepage_categories = Category::all();
        $cart = session()->get('cart');
    $cart_no = is_array($cart) ? count($cart) : 0;
$inCart = isset($cart[$product->id]);
    return view('/productDetails',['product' => $product,'homepage_categories'=>$homepage_categories, 'cart_no'=>$cart_no, 'inCart'=>$inCart ]);
})->name('productDetails');

Route::post('/add_to_cart/{product}' ,[UserController::class, 'addToCart']);

Route::get('/view_cart' ,  function(Request $request){

    $cart = $request->session()->get('cart', []);
$cart = session()->get('cart');
    $cart_no = is_array($cart) ? count($cart) : 0;
    return view('view_cart', ['cart' => $cart, 'cart_no'=>$cart_no]);
})->name('view_cart');


Route::get('/edit_product/{product}', [UserController::class,'editProduct']);
Route::put('/edit_product/{product}', [UserController::class,'updateProduct']);
Route::delete('/delete_product/{product}', [UserController::class,'deleteProduct']);

Route::get('/clear-session', function () {
    session()->flush();
    return 'Session has been cleared!';
});

Route::get('/make_order', function (Request $request) {
    if (!session('cart')) {
        return redirect('/');
    }
   $cart =  $request->session()->get('cart', []);
   $address = Address::where('user_id', auth()->id())->first();
    $user_id = auth()->id();
  $user_address_get = Address::where('user_id', $user_id)->get();
  if (session('order_confirmed')) {
        return redirect()->route('order_confirmation');
    }

$cart = session()->get('cart');
    $cart_no = is_array($cart) ? count($cart) : 0;
  
     
    return view('make_order', ['cart' => $cart, 'user_address_get' => $user_address_get ,'cart_no'=>$cart_no]);
});


Route::post('/insertOrder', [UserController::class, 'insert_order']);

Route::get('/order_confirmation', function (Request $request) {
      $user_order = Order::where('user_id', auth()->id())->latest()->first() ?? null;
 $address = Address::where('user_id', auth()->id())->latest()->first() ?? null;
 $user_order_items = OrderItem::where('order_id', $user_order->id)->get();

  if (!session()->has('order_confirmed')) {
        return redirect('/home'); 
    }

    
    session()->forget('order_confirmed');

    $cart = session()->get('cart');
    $cart_no = is_array($cart) ? count($cart) : 0;
    return view('order_confirmation', ['user_order' => $user_order, 'address' => $address,'user_order_items' => $user_order_items, 'cart_no'=>$cart_no]);
})->name('order_confirmation');;


Route::get('/orderDetails/{order}', function (Order $order) {
      $user_order_items = OrderItem::where('order_id', $order->id)->get();
    return view('orderDetails',['user_order_items' => $user_order_items]);
});

Route::get('/cart_delete/{delete}', function ($id) {
     $cart = session()->get('cart');
     if(isset($cart[$id])){

        unset($cart[$id]);
         session()->put('cart', $cart);
     }
       return redirect()->back()->with('success', 'Item removed from cart');
  
})->name('cart_delete');



Route::get('/bottom_nav', function () {
    $cart = session()->get('cart');
    $cart_no = is_array($cart) ? count($cart) : 0;

    return view('bottom_nav', ['cart_no' => $cart_no]);


})->name('bottom_nav');
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
