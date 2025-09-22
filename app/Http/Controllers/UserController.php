<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Order;
use App\Models\Address;
use App\Models\OrderItem;
use App\Models\Category;



use Illuminate\Http\Request;

class UserController extends Controller
{
   
    public function insert_product(Request $request){

    
       

     $request->validate([

        'title' => 'required',
        'cat' => 'required',
       'short_description' => 'required',
        'description' => 'required',
      'price' => ['required', 'numeric'] ,
            'image' => ['required', 'mimes:jpg,png,jpeg','max:10048' ] ,

]);


   $newImageName = time() . '-' . $request->title . '.' . $request->image->extension();
    
   $request->image->move(public_path('images'), $newImageName);
    
     



      Product::create([
              'title' => $request->input('title'),
              'category' => $request->input('cat'),
              'short_description' => $request->input('short_description'),
              'description' => $request->input('description'),
              'price' => $request->input('price'),
              'image_path' => $newImageName 

      ]);
           Cache::forget('products_all');
          return redirect('/view_products');

       } 



    public function editProduct(Product $product){
          
        return view('edit_product', ['product' => $product]);


       }



       public function updateProduct(Product $product, Request $request){
 $incomingData = $request->validate([
        'edit_title' => 'required',
        'short_description' => 'required',
        'description' => 'required',
        'price' => 'required'
    ]);

      $product->update($incomingData);
     return  redirect('/view_product');

       }



       public function deleteProduct(Product $product){

                  $product->delete();

                  return redirect('/view_product');
       }




        public function insert_category(Request $request){

     $request->validate([

        'title' => 'required',
      'image' => ['required', 'mimes:jpg,png,jpeg','max:5048' ] ,

]);


   $categoryImageName = time() . '-' . $request->title . '.' . $request->image->extension();
    
   $request->image->move(public_path('images'), $categoryImageName);
    
    

      Category::create([
              'title' => $request->input('title'),
            
              'image_path' => $categoryImageName 

      ]);

      
     Cache::forget('categories_all');
          return redirect('/view_categories');

       } 



           public function addToCart(Product $product, Request $request){
         
                       $user = auth()->id();
                      if(!$user){
  return redirect('/login')->with('error', 'You must be logged in to add items to your cart.');

                      }
               $cart = $request->session()->get('cart', []);
                //  Log::info('Cart before update:', $cart);
               $productId = $product->id;

               if(isset($cart[$productId])){

                $cart[$productId]['quantity'] += (int) $request->quantity;


               }else{

                $cart[$productId] = [
                    'id' => $product->id,
                        'title' => $product->title,
                        'price' => $product->price,
                        'qty' => (int) $request->quantity,
                         'image_path' => $product->image_path,

                ];
               }
 

     $cartt = $request->session()->put('cart' , $cart);
    //  Log::info('Cart after update:', $cart);

         return redirect(url()->previous() . '#related')->with('success', 'Product added to cart successfully!');

    
// return redirect()->back('#related')->with('success', 'Product added to cart successfully!');

       }




       
 public function insert_order(Request $request){

      
   $user = auth()->id();
  if(!$user){

     return redirect('/login')->with('error', 'You must be logged in to place an order.');

    
                     

  }



               
                $orderData =  $request->validate([
                  'fullname'=> 'required',
                 'home_address'=> 'required',
                   'tel'=> ['required', 'numeric'],
                   'grand_total' => ['required'],
                'method' => ['required'],

                       ]);

                        $order =  Order::create([
               'user_id' =>  $user,
              'ref' => 'ORD-' . strtoupper(uniqid()),
              // 'grand_total' => 465,
             'grand_total' => str_replace(',', '', $request->input('grand_total')),
              'method' => $request->input('method')
               
              
  

      ]);

                        $bill_address = Address::create([

                        'user_id' =>  $user,
              'fullname' => $request->input('fullname'),
              'home_address' => $request->input('home_address'),
              'tel' => $request->input('tel'),

                        ]);

                    $cart =  $request->session()->get('cart', []);      
                     
                      if (empty($cart)) {
    return redirect('/cart')->with('error', 'Your cart is empty.');
}

                     foreach($cart as $id =>$item){




                     if (!isset($item['title'], $item['price'], $item['qty'])) {
        return redirect('/cart')->with('error', 'Cart items are missing required fields.');
    }

                     $item_price = str_replace(',', '', $item['price']);
                     
             
                         OrderItem::create([
               'order_id' => $order->id, 
                'title' => $item['title'],
                'price' => str_replace(',', '', $item['price']),
                'qty' => $item['qty']
              
              
  

      ]);
    }

           $request->session()->forget('cart');
            session(['order_confirmed' => true]);
           return redirect('/order_confirmation')->with('success', 'order placed successfully');


       }




}
