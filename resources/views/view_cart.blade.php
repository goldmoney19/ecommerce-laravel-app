<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        
    </title>

<style type="text/css">

    .heading_text{

        font-weight:bold;text-transform: uppercase;font-size: 14px;
    }
    
.cart_row{

    border:none;min-height:350px;margin-top: 40px;font-family: Bodoni MT,serif;
}

.cart_col1{

    border:1px dotted grey;width: ;
}


.cart_col2{

    border:1px dotted grey;width: ;
    height: 400px;
}
.cart_table{
    width: 100%;
}

.cart_table img{
    height:80px;width:80px;
     object-fit: cover;
}




.table_heading{
    color:grey;font-size: 11px;
}

.table_dataTitle{

    color:grey;font-size: 13px;
}

.table_dataPrice{

    font-size: 13px;font-weight:bold
}


.table_dataNaira{

    font-size: 11px;font-weight:bold
}










  @media screen and (max-width:1000px){



       .heading_text{

        font-weight:bold;text-transform: uppercase;font-size: 13px;
    }
    
.cart_row{

    border:none;min-height:350px;margin-top: 40px;
}

.table_cover{

border: 1px dotted grey;
overflow-x: scroll;width: ;

}

.cart_col1{

    border:1px dotted grey;
}

.cart_col2{

    border:none;width: ;
    height: 400px;
}

.cart_table{
    width: 80%;
}

.cart_table img{
    height:30px;width:30px;
    object-fit: cover;
}


.table_heading{
    color:grey;font-size: 11px;
    text-align: center;
}

.table_dataTitle{

    color:grey;font-size: 13px;
}

.table_dataPrice{

    font-size: 11px;font-weight:bold
}


.table_dataNaira{

    font-size: 9px;font-weight:bold
}


  }



</style>



</head>
<body>




 @include('layouts.navigation')
   <br><br>  <br><br>


<div class="container-fluid">
    @if(session('cart'))
    <p style="" class="heading_text">Product Cart</p>



<div class="row cart_row" style="" >

<div class="col-sm-8 cart_col1" style="">

 <div class="table_cover">
   
    


        <table style="" class="table table-bordered table-striped table-responsive cart_table">
            <thead>
                <tr>
                     <td class="table_heading">------</td >
                    <td class="table_heading">ITEM</td >
                     <td class="table_heading">PRICE</td >
                      <td class="table_heading">QTY</td >
                       <td class="table_heading" >TOTAL PRICE</td >
                       <td class="table_heading" >DELETE</td >
                </tr>
            </thead>
            <tbody>
                @foreach(session('cart') as $id => $items)
                    <tr>
                       <td><img src ="{{asset('images/' . $items['image_path'])}}" style = '' /></td> 
                       <td style="line-height: 1" ><span class="table_dataTitle">{{ $items['title'] }}</span></td>
                        <td style="" class="table_dataPrice"><span style="" class="table_dataNaira">NGN </span>{{ number_format($items['price'], 2) }}</td>
                        <td>{{ $items['qty'] }}</td>
                        <td style="font-size: 13px;font-weight:bold"><span class="table_dataNaira">NGN </span>{{number_format($items['price'] *  $items['qty'], 2) }}</td>
        <td ><button class="btn-sm btn btn-outline-danger"><a href ="{{ route('cart_delete', $items['id']) }}" style="text-decoration:none;color:red">delete</a></button></td>

                    </tr>
                @endforeach
            </tbody>
        </table>
        <br>
<a href ="/" style=""><button style="margin-left:10px;box-shadow: 1px 1px 1px 1px grey;" class="btn-sm btn btn-outline-dark">back to shop</button></a>
   <br><br>


</div>
</div>

<div class="col-sm-4 cart_col2" style="">



@include('shipping_grandtotal')

<a href ="/make_order"><button class="btn btn-sm btn-outline-dark" style="float:right;margin-top: 30px;box-shadow: 1px 1px 1px 1px grey;">proceed to checkout</button></a>


    </div>

</div>
 @else
        <p>Your cart is empty.</p>
        <a href ="/" style=""><button style="box-shadow: 1px 1px 1px 1px grey;" class="btn-sm btn btn-dark">back to shop</button></a>
</div>


 @if (session('success'))
    <div class="alert alert-success" id ="alert_success">
        {{ session('success') }}
    </div>

      <script>
        setTimeout(function(){
           var alert = document.getElementById('alert_success');

        if(alert){

        alert.style.display = 'none';
        }
        },4000);
       
    </script>
    @endif
 
    @endif


 @include('bottom_nav')
</body>
</html>
