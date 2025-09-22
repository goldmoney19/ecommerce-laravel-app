<div>
      @php
   $grandTotal = 0;
    @endphp
                 @foreach(session('cart') as $id => $items)
                
                   
                    @php

                    $grandTotal += $items['price'] * $items['qty']
                    @endphp
                @endforeach


 <div style="background-color:rgba(207, 226, 194, 1);margin-top: 21px;border-radius: 11px;height: 130px;">
    <!-- <p style="padding-left:40px;font-size: 12px;font-weight: bold;padding-top: 10px;">SUMMARY</p> -->
        <p style="text-align: center;font-size: 12px;padding-right: 20px;padding-top: 10px;"> <span style="font-weight: bold;">SUBTOTAL</span> : <span style="font-size:11px">NGN</span> ${{number_format($grandTotal, 2)}} </p>
         
           <p style="text-align: center;font-size: 12px;padding-right: 20px;"> <span style="font-weight: bold;">SHIPPING & HANDLING</span> : <span style="font-size:11px">NGN </span>{{ number_format(4000, 2)}}</p>
        <p style="text-align: center;font-size: 12px;padding-right: 20px;padding-bottom: 10px;"> <span style="font-weight: bold;">GRAND TOTAL</span> : <span style="font-size:11px">NGN</span> 

        {{number_format($grandTotal + 4000, 2)}} </p>
</div>


</div>