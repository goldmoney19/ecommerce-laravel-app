


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

  @include('layouts.navigation')
    <p>order</p>

   





<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <title>Document</title>

    <style>
        
        .dash_row{
font-family: Bodoni MT,serif;
            border:none;min-height:450px
        }

        .dash_col{
            border:1px dotted grey
        }

        .dashlink_cover{

            border-top:none
        }

        .dashlink_title{
            color:black;padding-top:11px;font-size:13px
        }

           .shipping_address{
            border-bottom: 0.5px dotted grey;text-align: center;font-size: 13px;text-transform: uppercase;
           }

.dash_col2{

    border:1px dotted grey;
}



.method_col{


   border:none;
}


.paymentMethodLabel{

    font-size: 13px;text-transform: uppercase;
}

.accountInfo_title{

border-bottom:1px dotted grey;text-align:center
}

.accountName{

    font-size:13px;padding:0px;margin:0px;
}


.analytic_title{

    border-bottom:1px dotted grey;text-align:center
}

.totlOrders_tot_trans_title{

text-align:center;font-size:23px;font-weight:bold

}



.orderSummaryRow{

    border-left:1px dotted grey;min-height:250px
}

.orderSummaryCol{

  border:none;
}












           @media screen and (max-width:1000px){

     
      
         .dash_row{

            border:none;min-height:450px
        }

        .dash_col{
            border:1px dotted black;
            display:block;
        }

        .dashlink_cover{

            border-top:none
        }

 .dashlink_title{
            color:black;padding-top:11px;font-size:13px;
        }

 .shipping_address{
            border-bottom: 0.5px dotted grey;text-align: center;font-size: 13px;text-transform: uppercase;
           }



.dash_col2{

    border:1px dotted black;
}

.method_col{

     height: 250px;
   border:none;
}

.paymentMethodLabel{

    font-size: 13px;text-transform: uppercase;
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


.orderSummaryRow{

    border-left:1px dotted grey;min-height:250px
}

.orderSummaryCol{

  border:none;
  height: 500px;
}



       }


    </style>
</head>
<body>


      @include('layouts.navigation')
  <br><br>  <br><br>
        <div class ='container-fluid' style="width:95%">
        <h6 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight text-left" style="font-size: 14px;font-family: Bodoni MT,serif;
">
            {{ __('CHECKOUT') }}
            <br>
            <br>
        </h6>
            <form action = "/insertOrder" method = "POST">
              @csrf
          <div class = "row Dash_row" style="">

    <div class="col-sm-4 Dash_col" style="">
        <p style="" class="shipping_address">Shipping address</p>
        
          <br>

        

            <div style="" class="dashlink_cover">


                <!-- @if($user_address_get)
  @foreach($user_address_get as $add)
<div class="col-sm-4 billing_address" style="border:none;height:170px;margin-top:10px;border:1px dotted grey">

 
        <p class="accountName" >{{ $add->fullname }}</p>
        <p class="accountName" >{{ $add->home_address }}</p>
                <p class="accountName">{{ $add->tel}}</p>

        <br>
        <button class="btn btn-sm edit_infoBttn" style="border:1px solid black">delete</button>
    


    </div>

       @endforeach
    @else
        <p>No user details available.</p>
    @endif
 -->

      
  @php
   $grandTotal = 0;
    @endphp
                 @foreach(session('cart') as $id => $items)
                
                   
                    @php

                    $grandTotal += $items['price'] * $items['qty']
                    @endphp
                @endforeach

        <input type = "text" name = "fullname"  placeholder = "fullname "  class="form-control" required />
        <br>
            <input type = "text" name = "home_address" placeholder ="home address" class="form-control" required />
               <br>


  <input type = "number" name = "tel"  placeholder = " tel no" class="form-control" required />
<br>
     <input type = "hidden" name = "grand_total" placeholder ="grand total"
     value="{{number_format($grandTotal, 2)}}" class="form-control"
     required 
     /> 
  <br>




</div>
                   
        
     
           

          
        <br>
          <br>

        

</div>

    <div class ="col-sm-8 dash_col2" style="">
<div class="row">
   <div class="col-lg-4 method_col" style = "">
<p style="" class="accountInfo_title">Payment Method</p>

     
       <br>
   

<input type="radio" id="transfer" name="method" value="PAY WITH BANK TRANSFER" required>
<label for="transfer" style="" class="paymentMethodLabel">pay with bank transfer</label><br><br>
<input type="radio" id="paystack" name="method" value="PAY WITH PAYSTACK" required>
<label for="paystack" class="paymentMethodLabel">pay with paystack</label><br><br>
<input type="radio" id="delivery" name="method" value="PAYMENT ON DELIVERY" required>
<label for="delivery" style="" class="paymentMethodLabel">Pay on delivery</label>


 





   </div>

    <div class="col-lg-8" style="border:none">
<p class= "analytic_title" style="font-size:13px;text-transform: uppercase;">Order Summary</p>



<div class="row orderSummaryRow" style="" >
  
  

 <div class="col-sm-12 orderSummaryCol" style="">
 <br>

   <div>
    @php
   $grandTotal = 0;
    @endphp

@if(session('cart'))
        <table style="width:100%;margin-left: 0px;background-color:rgba(207, 226, 194, 1);border-radius: 11px;height:120px;" class="table table-bordered table-striped">
            <thead>
                <tr>
                     <td style="font-size: 12px;padding-top: 10px;color: grey;">------</td>
                    <td style="font-size: 12px;padding-top: 10px;color: grey;">PRODUCT NAME</td>
                     <td style="font-size: 12px;padding-top: 10px;color: grey;">PRICE</td>
                      <td style="font-size: 12px;padding-top: 10px;color: grey;">QTY</td>
                       <td style="font-size: 12px;padding-top: 10px;color: grey;">SUB TOTAL</td>
                </tr>
            </thead>
            <tbody>
                @foreach(session('cart') as $id => $items)
                
                    <tr>
                       <td><img src ="{{asset('images/' . $items['image_path'])}}" style = 'object-fit:cover;height:35px;width:35px;' /></td> 
        <td style="font-size: 14px;color:grey;">{{ $items['title'] }}</td>
         <td style="font-size: 13px;font-weight:bold"><span style="font-size: 12px;font-weight:bold">NGN</span> {{ number_format($items['price'],2 )}}</td>
         <td style="font-size: 14px">{{ $items['qty'] }}</td>
  <td style="font-size: 13px;font-weight:bold"><span style="font-size: 12px;font-weight:bold">NGN</span> {{ number_format($items['price'] *  $items['qty'], 2)}}</td>
                    </tr>
                    @php

                    $grandTotal += $items['price'] * $items['qty']
                    @endphp
                @endforeach
            </tbody>
        </table>


      
      @include('shipping_grandtotal')
      

 <br> 


    @else
        <p>Your cart is empty.</p>
    @endif

 <a href ="/insertOrder" style=""><button style="box-shadow: 1px 1px 1px 1px grey;float: right;" class="btn-sm btn btn-dark">Submit order</button></a>
 <div style="clear: both;"></div>
</div>


</div>

 
</div>

   </div>
  


</div>
 </form>
        </div>
    </div>
  
    

 @include('bottom_nav')




    
</body>
</html>
 

</body>
</html>
