<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>

    <style>

     .product_detailsRow{
        border: none;min-height: 600px;font-family: Bodoni MT,serif;
     }

   .details_headerText{

    padding-top: 110px;padding-left: 30px;font-weight: bold;
   }

.imageDiv{
border: 2px solid white;background-color:white;height: 100%;margin-top: 20px;width: 90%;margin: auto; box-shadow: 1px 1px 1px 1px grey;

}

.detailsImage{
border: none;background-color:white;height: 350px;margin-top: 20px;width: 350px;margin: auto; display: block;object-fit: contain;

}





.descDiv{

    border: none;background-color:white;height: 100%;margin-top: 20px;width: 90%;margin: auto;padding-top: 30px; box-shadow: 1px 1px 1px 1px grey;padding: 15px;
}

.desc_col{

   border: none;
}


.desc_col1{

   border:none;
}

.desc_col3{

   border:none;
}




.descDivTitle{

   
font-weight: bold;text-transform: uppercase;font-size: 14px
}


.descDiv .naira{
font-size:13px;color:purple

}

.descDiv_desc{

   
font-size:13px;color:black;font-family: PMingLiU-ExtB,serif;line-height: 1.5;

}







.infoDiv{

    border:  1px solid white;background-color:white;height: 100%;margin-top: 20px;width: 90%;margin: auto; box-shadow: 1px 1px 1px 1px grey;
}


.infoDiv .imgg{

   
height:60px;width: 60%;margin: auto;display: block;margin-top: 80px;object-fit: contain;
}

.infoDiv .icon{

   
height:15px;width: 15px;margin-left: 30px;font-family: PMingLiU-ExtB,serif;line-height: 1;

}


.icon_text{

    text-align: center;padding-left: 0px;font-family: PMingLiU-ExtB,serif;line-height: 1;font-size: 14px;
}

.related{

font-size: 14px;
font-weight: bold;
}





             @media screen and (max-width:1000px){



          .product_detailsRow{
        border: none;min-height: 900px;
     }

   .details_headerText{

    padding-top: 110px;padding-left: 30px;font-weight: bold;
   }

.imageDiv{
border: 2px solid white;background-color:white;height: 100%;margin-top: 20px;width: 100%;margin: auto; box-shadow: 1px 1px 1px 1px grey;

}

.detailsImage{
border: none;background-color:white;height: 350px;margin-top: 20px;width: 100%;margin: auto; display: block;object-fit: contain;

}


.desc_col{

   border: none;
   margin-top: ;
}


.desc_col1{

   border: none;
}

.desc_col3{
min-height: 300px;
   border: none;
}




.descDiv{

    border: none;background-color:white;height: 100%;margin-top: 20px;width: 100%;margin: auto;padding-top: 0px; box-shadow: 1px 1px 1px 1px grey;padding: 15px;
}

.descDivTitle{

   
font-weight: bold;text-transform: uppercase;font-size: 25px;color: black;
}


.descDiv .naira{
font-size:11px;color:black

}

.descDiv_desc{

   
font-size:13px;color:black;font-family: PMingLiU-ExtB,serif;line-height: 1.5;

}







.infoDiv{

    border:  1p solid white;background-color:white;height: 100%;margin-top: 20px;width: 100%;margin: auto; box-shadow: 1px 1px 1px 1px grey;
}


.infoDiv .imgg{

   
height:40px;width: 60%;margin: auto;display: block;margin-top: 60px;object-fit: contain;
}

.infoDiv .icon{

   
height:15px;width: 15px;margin-left: 30px;

}


.icon_text{

   text-align: center;padding-right: 0px;font-weight: ;
}

.related{

font-size: 13px;
font-weight: bold;
    
}





             }


    </style>
</head>
<body style="background-color:rgba(230, 222, 229, 1)">



    @include('layouts.navigation')
    

    

    <div class="container-fluid" style="border: none;">

<div class="row product_detailsRow" style="" >

    <p style="" class="details_headerText">PRODUCT DETAILS</p>




        <div class="col-sm-4 desc_col1" style="">

          
        
        <div class="imageDiv" style="">

            <img src = "{{asset('images/' . $product->image_path)}}" style = '' class="detailsImage"  />

        </div>

   

</div>

 <div class="col-sm-5 desc_col" style="" >

   
        <div class="descDiv" style="">

<p  style="" class="descDivTitle"> {{$product->title}}</p>
 <p style="color:black"><span style="" class="naira"> NGN </span>{{number_format($product->price,2)}}</p>
 <br> 
<p style="font-size: 15px" class="descDiv_desc"> {{$product->description}}</p>


    @if ($inCart)
        <!-- Display a disabled button or a message if the item is in the cart -->
        <button class="btn btn-lg btn-success" disabled>Item In Cart</button>
    @else
        <!-- Show the "Add to Cart" button if the item is not in the cart -->
        <form id="addToCartForm" action="{{ url('/add_to_cart/' . $product->id) }}" method='POST'>
            @csrf
            <label style="font-size:13px;font-weight:bold">QTY</label>
            <input type='number' name="quantity" value='1' min='1' class="form-control" style="width:40%;border:4px solid pink">
            <br>
            <input id="addToCartButton" class="btn btn-lg btn-outline-dark" type="submit" value="Add cart" />
        </form>
    @endif
  <!-- 
   
   <form action = "{{ url('/add_to_cart/' . $product->id) }}" method ='POST' id="addToCartForm">
    @csrf
    <label style="font-size:13px;font-weight:bold">QTY</label>
 <input type ='number' name = "quantity" value = '1' min = '1' class="form-control" style="width:40%;border:4px solid pink">
 <br>
 <input class="btn btn-lg btn-outline-dark " type = "submit" value ="Add cart" id="addToCartButton" />
</form> -->

</div>
 
  

</div>

 <div class="col-sm-3 desc_col3" >


        <div class="infoDiv" style="">

<img src="{{ asset('asset/delivery4.png') }}" style="" class="imgg">
<br>

<div>
  <!-- <img src="{{ asset('asset/banner3.jpg') }}" class="icon"> -->
    <p style="" class="icon_text">accept payment online</p>
</div>
<div style="clear:both;"></div>
<div>
  <!-- <img src="{{ asset('asset/delivery.png') }}" class="icon"> -->
    <p style="" class="icon_text">Same day delivery</p>
</div>
<div style="clear:both;"></div>

<div>
  <!-- <img src="{{ asset('asset/banner3.jpg') }}" class="icon"> -->
    <p style="" class="icon_text">Original products</p>
</div>
<div style="clear:both;"></div>

<div>
  <!-- <img src="{{ asset('asset/banner3.jpg') }}" class="icon"> -->
    <p style="" class="icon_text">accept payment online</p>
</div>

</div>



</div>
        
       

</div><br>
<br>
    <p style="font-family: Bodoni MT,serif;" class="related">RELATED CATEGORIES</p>

    <br>
<div class="row" id="related">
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





        document.addEventListener('DOMContentLoaded,' function(){


     const form = document.getElementById('addToCartForm');

        const button =  document.getElementById('addToCartButton');
   if(form && button){

     form.addEventListener('submit', function(){

               button.setAttribute('disabled', 'disabled');

                  button.value = 'Adding to cart';

        })



   }

       



        })

      
       
    </script>
@endif
    
   <div class="col-sm-12">
    
    @include('homepage_categories');
</div>
</div>

</div>

  @include('bottom_nav')

  


</body>
</html>