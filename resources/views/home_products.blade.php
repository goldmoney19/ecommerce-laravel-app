<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>


.card-container {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 1rem;
            border:none;
            
        }
        .card-item {
            flex: 0 0 auto;
            width: 400px;
            margin-right: 1rem;
             border:none;
             margin-top: 12px;

        }
        .card-item img {
            height: 100px;
            object-fit: cover;
        }

    .caruzelslidePC{

display: none;
    }


     .caruzelslideMOBILE{


    	font-family: Bodoni MT,serif;
    }


        @media screen and (max-width:1000px){

  .card-container {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 1rem;

           

        }
        .card-item {
            flex: 0 0 auto;
            width: 150px;
            margin-right: 1rem;
            margin-top: 12px;
        }
        .card-item img {
            height: 100px;
            object-fit: cover;
        }



    .caruzelslidePC{
display: block;

    }

    .homeproduct_img{
        height:150px;width:150px;object-fit:contain;display:block;margin:auto;margin-top:15px
    }


     .caruzelslideMOBILE{

    	display: none;

    }




        }

</style>


</head>
<body>


<div class="row caruzelslidePC">
<div class="col-12">
  <div class="card-container ">
         @foreach($products as $product)

        <div class="col-6 col-sm-6 col-md-5 col-lg-3 mb-4" style="text-align:center;  border: none;min-height:240px;width:210px">
            <a href="{{ url('productDetails/' . $product->id) }}" class="text-decoration-none text-dark">
             
         
              <div class="">
                    <img src="{{ asset('images/'.$product->image_path) }}" class="img-fluid homeproduct_img" 
                    style=""
                     alt="{{ $product->title }}" >
                     <br>
                    <span style="text-align:center;margin-top:60px,font-weight:normal;font-size:17px;color:black">{{$product->title}}</span>
                     <p style="text-align:center;margin-top:0px;font-weight:normal;font-size:13px;color:black;font-family: PMingLiU-ExtB,serif;line-height: 1;">{{$product->short_description}}</p>
                       <p style="text-align:center;margin-top:0px;font-weight:bold;font-size:13px;color:black;"><span style="font-size:11px">NGN</span> {{number_format($product->price, 2)}}</p>
                        <button style="background-color:rgba(0, 0, 0, 1); color:white;border:1px solid white;
                                    border-radius:6px;width:130px;height:40px"><img src= "{{ asset('asset/cart3.png') }}" style="float:left;
                                    height:14px; width:15px;margin-top:10px"><p style="font-size:14px;padding-top:6px">Add to cart</p></button>
                    
                    
       
</div>
            </a>
            </div>
        @endforeach
    </div>
</div>

</div>


    
<div class="row caruzelslideMOBILE" style="border:none;background-color:rgba(255, 255, 255, 0.85); min-height:225px;border-radius:12px; ">
               @foreach($products as $product)

        <div class="col-6 col-sm-6 col-md-5 col-lg-3 mb-4" style="text-align:center;border:none;min-height:240px">
            <a href="{{ url('productDetails/' . $product->id) }}" class="text-decoration-none text-dark">
             
         
              <div class="">
                    <img src="{{ asset('images/'.$product->image_path) }}" class="img-fluid" 
                    style="height:150px;width:150px;object-fit:cover;display:block;margin:auto;margin-top:15px"
                     alt="{{ $product->title }}" >
                     <br>
                    <span style="text-align:center;margin-top:60px,font-weight:normal;font-size:17px;color:black">{{$product->title}}</span>
                     <p style="text-align:center;margin-top:0px;font-weight:normal;font-size:13px;color:black;font-family: PMingLiU-ExtB,serif;line-height: 1;">{{$product->short_description}}</p>
                       <p style="text-align:center;margin-top:0px;font-weight:bold;font-size:13px;color:black;"><span style="font-size:11px">NGN</span> {{number_format($product->price, 2)}}</p>
                        <button style="background-color:rgba(0, 0, 0, 1); color:white;border:1px solid white;
                                    border-radius:6px;width:130px;height:40px"><img src= "{{ asset('asset/cart3.png') }}" style="float:left;
                                    height:14px; width:15px;margin-top:10px"><p style="font-size:14px;padding-top:6px">Add to cart</p></button>
                    
                    
       
</div>
            </a>
            </div>
        @endforeach
        </div> 
</body>
</html>