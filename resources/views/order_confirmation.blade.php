<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <title>Document</title>

    <style>
        
        .dash_row{

            border:2px solid red;height:260px;
            background-color:;font-family: Bodoni MT,serif;
        }

        .dash_col{
            border:none;height:260px
        }

        .dashlink_cover{

            border-top:2px solid grey
        }

        .dashlink_title{
            color:black;padding-top:11px;font-size:13px
        }



.dash_col2{

    border:none;height:260px
}


.accountInfo_title{

border-bottom:1px dotted grey;text-align:center
}

.accountName{

    font-size:13px;padding:0px;margin:0px;
}


.accountEmail{

    font-size:13px;
}


.edit_infoBttn{

    font-size:7px;height:24px;border:1px solid black
}


.changePassBttn{

    font-size:10px;height:27px;border:none
}

.analytic_title{

    border-bottom:1px dotted grey;text-align:center
}

.totlOrders_tot_trans_title{

text-align:center;font-size:23px;font-weight:bold

}



           @media screen and (max-width:1000px){

     
      
         .dash_row{

            border:2px solid red;min-height:850px
        }

        .dash_col{
            border:1px dotted grey;
            display:block;
        }

        .dashlink_cover{

            border-top:2px solid grey
        }

        .dashlink_title{
            color:black;padding-top:11px;font-size:13px
        }



.dash_col2{

    border:none;
}


.accountInfo_title{

border-bottom:1px dotted grey;text-align:center
}

.accountName{

    font-size:13px;padding:0px;margin:0px;
}


.accountEmail{

    font-size:13px;
}


.edit_infoBttn{

    font-size:10px;height:27px;border:1px solid black
}


.changePassBttn{

    font-size:10px;height:27px;border:1px solid black
}

.analytic_title{

    border-bottom:1px dotted grey;text-align:center
}

.totlOrders_tot_trans_title{

text-align:center;font-size:23px;font-weight:bold

}





       }


    </style>
</head>
<body style="background-color:rgba(240, 236, 248, 1);">


      @include('layouts.navigation')
  <br><br>  <br><br>
        <div class ='container-fluid' style="width:95%;font-family: Bodoni MT,serif;">
              @if (session('success'))
    <div class="alert alert-success" id="alert_success">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(function(){
           var alert = document.getElementById('alert_success');

        if(alert){

        alert.style.display = 'none';
        }
        },3500);
       
    </script>
@endif
        <h5 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight text-center">
            {{ __('Thank you for your purchase ') }}

        </h5>
        <p class="text-center" style="font-size: 17px">Your order number is: <span style="font-weight: bold;font-size: 17px">{{ $user_order->ref }} </span></p>
        <p class="text-center">We'll email you an order confirmation with details and tracking info</p>
        <!-- <button class="show_menu" style="" id="show_menu">menu</button> -->
        <div style="clear:right;"></div>
          <div class = "row Dash_row" style="border:none">


    <div class="col-sm-4 Dash_col" style="">
        <p style="" class="accountInfo_title">SHIPPING ADDRESS</p>
      
      
          
        <div class="row" style="border:none;height: 230px;margin-top: 20px;width: 100%;margin:auto">
           
   <div class="col-lg-12" style="border:1px dotted grey;height: 200px;text-align: center;padding-top: 60px;">
     @if($address)

       <p class="accountName" >{{ $address->fullname }}</p>
        <p class="accountName" >{{ $address->home_address }}</p>
                <p class="accountName">{{ $address->tel}}</p>

 @endif

   </div>

  
</div>
        

</div>

 <div class="col-sm-4 Dash_col" style="">
    <p style="" class="accountInfo_title">DETAILS </p>

    <div class="billing_address" style="height:200px;margin-top:20px;border:1px dotted grey;text-align: center;padding-top: 60px;">

    @if($user_order)

 <p class="accountName" >REF: {{ $user_order->ref }}</p>
        <p class="accountName" >DATE: {{ $user_order->created_at }}</p>
 <p class="accountName" >STATUS: {{ $user_order->status }}</p>



    @endif
      
        </div>
       
        

</div>

    <div class ="col-sm-4 dash_col2" style="">
<div class="row" style="border:none;height: 290px;">
   <div class="col-lg-12" style="border:none;height: 290px;">
<p style="" class="accountInfo_title">PAYMENT METHOD</p>
      



<div class="billing_address" style="height:200px;margin-top:20px;border:1px dotted grey;text-align: center;padding-top: 60px;">

  @if($user_order)
  
       
        <p class="accountName" >{{ $user_order->method }}</p>

       
<div>
    

    @if($user_order->method == 'PAY WITH BANK TRANSFER')

        <div style="margin-top: 40px;">
             <p class="accountName" >Account Name: Store for perfume</p>
             <br>
        <p class="accountName" >Bank Name: Zenith Bank</p>
                     <br>

                <p class="accountName">Account No: {098765654867</p>



        </div>

    @endif

</div>
       

       
       
    @else
        <p>No user details available.</p>
    @endif


    </div>



   </div>

   
</div>
        </div>

     
    </div>


    <div class="row" style="border:0.3px dotted black;height:350px;margin-top:0px;">
        
<div class="col-sm-12" style="border:none;height:400px;margin:auto; margin-top: 30px;">
        
     @php
   $grandTotal = 0;
    @endphp

@if($user_order_items)
        <table class="table table-bordered table-striped" style="width:100%;border-radius: 11px;font-family: Bodoni MT,serif;">
            <thead style="">
                <tr>
                     
                    <td style="font-size: 13px;padding-top: 10px;">PRODUCT NAME</td>
                     <td style="font-size: 13px;padding-top: 10px;">PRICE</td>
                      <td style="font-size: 13px;padding-top: 10px;">QTY</td>
                       <td style="font-size: 13px;padding-top: 10px;">SUB TOTAL</td>
                </tr>
            </thead>
            <tbody>
                @foreach($user_order_items as $id => $items)
                    <tr>
                       <!-- <td><img src ="{{asset('images/' . $items['image_path'])}}" style = 'height:35px;width:35px;' /></td>  -->
        <td style="font-size: 14px;color:grey">{{ $items['title'] }}</td>
         <td style="font-size: 14px;font-weight:bold"><span style="font-size:11px">NGN</span> {{ number_format($items['price'],2 )}}</td>
         <td style="font-size: 14px">{{ $items['qty'] }}</td>

  <td style="font-size: 14px;font-weight:bold"><span style="font-size:11px">NGN</span> {{ number_format($items['price'] *  $items['qty'], 2)}}</td>
                    </tr>
                     @php

                    $grandTotal += $items['price'] * $items['qty']
                    @endphp
                @endforeach
              
            </tbody>
        </table>
         
         <div style="background-color:rgba(207, 226, 194, 1);margin-top: 3px;border-radius: 11px;font-family: Bodoni MT,serif;">
        <p style="text-align: right;font-size: 12px;padding-right: 20px;padding-top: 10px;"> <span style="font-weight: bold;">SUBTOTAL</span> : <span style="font-size:11px">NGN</span> ${{number_format($grandTotal, 2)}} </p>
         
           <p style="text-align: right;font-size: 12px;padding-right: 20px;"> <span style="font-weight: bold;">SHIPPING & HANDLING</span> : <span style="font-size:11px">NGN</span> 0.00 </p>
        <p style="text-align: right;font-size: 12px;padding-right: 20px;padding-bottom: 10px;"> <span style="font-weight: bold;">GRAND TOTAL</span> : <span style="font-size:11px">NGN</span> {{number_format($grandTotal, 2)}} </p>
</div>
      
<div>
    @if($user_order->method == 'PAY WITH PAYSTACK')

    <button style="float:right;font-family: Bodoni MT,serif;">Pay with Paystack</button>

    @elseif($user_order->method == 'PAYMENT ON DELIVERY' )

        <button class="btn btn-sm btn-outline-dark" style="float:right"><a href='/home' style="text-decoration:none; color: black;font-family: Bodoni MT,serif;">Continue Shopping</a></button>


    @endif

</div> 
    @else
        <p>Your cart is empty.</p>
    @endif

    </div>

    </div>

 
<script>
    // // Clear cart after 8 seconds (user has time to see confirmation)
    // setTimeout(function() {
    //     window.location.href = "/user_orders";
    // }, 15000);
</script>

 @include('bottom_nav')
    
</body>
</html>
 


 