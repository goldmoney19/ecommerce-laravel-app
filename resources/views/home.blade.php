  <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
 <title>Document</title>

<style>



.card-container {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: scroll;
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


     .karuzel_banner_row{

      margin-top:0px;height:356px;border:none
     }

     .karuzel_banner_coleft{

     border:none;object-fit:cover;height:355px;overflow: hidden;
     }

     .karuzel_cloeftimg{

height:100%;width:100%;object-fit: cover;
     }

.karuzel_banner_coright{

    border:none;object-fit:cover;height:358px
     }


.karuzel_banner_coright img{

height:100%;width:100%;object-fit: cover;     }


.trending_items{

  color:black; font-size:15px; font-weight:bold;
 text-align:left;padding-left:110px;font-family: Bodoni MT,serif;
}
     
     
.trending_itemsrow{

  margin-top:40px;
}



.homeproductCol2{

 margin-top:30px
}

.homeproductCol2 img{

 height:100%;width:100%;object-fit: cover;
}
     
.menspefRow{

  background-color:rgba(255, 255, 255, 0.2);margin-top: 0px; border:none;min-height:400px;box-shadow:1px 1px black;border-radius:12px
}

.menspefCol1{

  border: none;margin-top:30px
}

.menspefloopCol{

  text-align:center;border:none;min-height:240px
}

.menspefloopCol img{

height:150px;width:150px;object-fit:cover;display:block;margin:auto;
}

.menspef_heading{


      color:black; font-size:15px; font-weight:bold;
 text-align:left;padding-left:110px;font-family: Bodoni MT,serif;
     }



.menspefTitle{

  font-weight:bold;text-align:center;color:black;text-transform: uppercase;font-size:15px;font-family: Bodoni MT,serif;
}

.menspefshortDesc{
   font-weight: lighter;
  text-align:center;padding-top:0px;color:grey;text-transform: uppercase;font-size:2px;font-family: PMingLiU-ExtB,serif;line-height: 0.5;
}

.menspefPrice{

  text-align:center;color:black;
}

.menspefCol2{

  margin-top:30px
}


.menspefcol2 img{

  height:100%;width:100%;object-fit: cover;
}



.shopby_category{

  color:black; font-size:15px; font-weight:bold; 
text-align:left;padding-left:110px;font-family: Bodoni MT,serif;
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




           .karuzel_banner_row{

      margin-top:5px;height:170px;border:none
     }

     .karuzel_banner_coleft{

     border:none;object-fit:cover;height:155px;overflow: hidden;
     }

     .karuzel_cloeftimg{

height:100%;width:100%;background-size: cover;
     }

.karuzel_banner_coright{
    display:none;
    border:none;object-fit:cover;height:155px
     }


.karuzel_banner_coright img{

height:100%;width:100%;object-fit: cover;     }


     .trending_items{

  color:black; font-size:13px; font-weight:bold;
 text-align:left;padding-left:11px;margin-top: -12px;
}
     
.homeproductCol2{

 margin-top:30px
}
     



.homeproductCol2 img{

 height:100%;width:100%;object-fit: cover;
}
     

     .menspefRow{

  background-color:rgba(255, 255, 255, 0.2);margin-top: 0px; border:none;min-height:400px;box-shadow:1px 1px black;border-radius:12px
}





.menspefCol1{

  border: none;margin-top:30px
}

.menspefloopCol{

  text-align:center;border:none;min-height:240px
}

.menspefloopCol img{

height:150px;width:150px;object-fit:cover;display:block;margin:auto;
}


.menspef_heading{


      color:black; font-size:13px; font-weight:bold;
 text-align:left;padding-left:13px;font-family: Bodoni MT,serif;
     }


.menspefTitle{

  font-weight:bold;text-align:center;color:black;text-transform: uppercase;font-size:15px
}

.menspefshortDesc{

  text-align:center;padding-top:0px;color:black;text-transform: uppercase;font-size:11px;
}

.menspefPrice{

  text-align:center;color:black
}

.menspefCol2{

  margin-top:30px
}


.menspefcol2 img{

  height:100%;width:100%;object-fit: cover;
}

.shopby_category{

  color:black; font-size:13px; font-weight:bold; 
text-align:left;padding-left:13px;font-family: Bodoni MT,serif;
}




        }


      </style>
</head>
<body>
  
  @include('layouts.navigation')

  
   <br>
     
<div class="container-fluid container_border"style="margin-top: 60px;font-family: Bodoni MT,serif;" >




  <div class="card-container">
        @foreach($homepage_categories as $category)
            <div class="card-item">
                <a href="{{ url('catProducts/' . $category->id) }}" class="text-decoration-none text-dark">
                    <div class="card shadow-sm border-1" style="height:50px;color: black; background-color:white;">
                        <!-- <img src="{{ asset('images/'.$category->image_path) }}" class="card-img-top" alt="{{ $category->title }}"> -->
                        <div class="card-body text-center">
                            <p class="card-title" style="font-size:13px;font-weight:lighter;">{{$category->title}}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>











   <!--  <div class="row" style = "height:50px; border:none;margin-top:10px">
         @foreach($homepage_categories as $categories)
       <div class="col-sm-6 col-lg-2" style ="border:1px solid rgba(214, 16, 59, 1);background-color:rgba(214, 16, 59, 1);border-radius:3px;" > 
        <a href="catProducts/{{$categories->id}}" class="text-decoration-none text-dark">
             <button class="btn " style ="border:1px solid white;color:white;margin:auto;display:block;
             margin-top:3.5px;width:70%">{{$categories->title}}</button></a>
    </div>
      @endforeach
     <br>
</div> -->



    <div class="row karuzel_banner_row" style =''> 

<div class="col-sm-9 karuzel_banner_coleft"  style ='' >

  <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img class="d-block w-100 karuzel_cloeftimg" src="{{ asset('asset/banner4.webp') }}" alt="First slide" style=";">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100 karuzel_cloeftimg" src="{{ asset('asset/banner5.jpg') }}" alt="Second slide" style="">
    </div>
    
  </div>
  
</div>

<!-- <img src="{{ asset('asset/banner2.jpg') }}" style="height:100%;width:100%;object-fit: cover;" class="img-fluid"> -->
</div>

<div class="col-sm-3 karuzel_banner_coright"  style ='' >

 <div id="carouselExampleControls" class="carousel slide carousel-fade" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img class="d-block w-100" src="{{ asset('asset/menPef2.jpg') }}" alt="First slide" 
style=""
      >
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="{{ asset('asset/menPef.jpg') }}" alt="Second slide"
style=""
      >
    </div>
    
  </div>
  
</div>

</div>


</div>


<div class ="trending_itemsrow" style="">
<div class ="col-sm-12">

<p style="" class="trending_items">TRENDING ITEMS</p>
</div>

</div>



 <div class="container">
    <div class="row" style="background-color:rgba(255, 255, 255, 0.2);margin-top: 0px; border:none;min-height:400px;box-shadow:1px 1px 1px black;border-radius:6px">


     <div class="col-sm-8" style="border: none;margin-top:10px">
       @include('home_products')


        </div>

<div class="col-sm-4 homeproductCol2" style="">
 



 <div class="container">
 <img class="d-block w-100" src="{{ asset('asset/menPef.jpg') }}" alt="First slide" style="">

</div>
 
      </div>
</div>





    </div>

       <div class ="row" style="margin-top:70px">
<div class ="col-sm-12">

<p style="" class="shopby_category">SHOP BY CATEGORY</p>
</div>

</div>

<div class="container">
 @include('homepage_categories')
</div>
 <br>


<div class ="row" style="margin-top:65px">
<div class ="col-sm-12">

<p style="" class="menspef_heading">MENS PERFUME</p>
</div>

</div>



 <div class="container">
    <div class="row menspefRow" style="">


     <div class="col-sm-8 menPefCol1" style="">
       

 <div class="row" style="background-color:rgba(255, 255, 255, 0.2); ">
        @foreach($products as $product)
        <div class="col-6 col-sm-6 col-md-5 col-lg-3 mb-4 menspefloopCol" style="">
            <a href="productDetails/{{$product->id}}" class="text-decoration-none text-dark">
              <div class="">
                    <img src="{{ asset('images/'.$product->image_path) }}" class="img-fluid" 
                    style="object-fit: contain;"
                     alt="{{ $product->title }}"
                    

                     >
                     <br>
                    <span class="menspefTitle"  style="">{{$product->title}}</span>
                    <br>
                    <span class="menspefshortDes" style=" font-weight: lighter;
  text-align:center;padding-top:0px;color:black;text-transform: lowercase;font-size:15px;font-family: PMingLiU-ExtB,serif;line-height: 01;">{{$product->short_description}}</span>
                    <br>
                    <span class="fw-bold menspefPrice" style="font-size: 14px"><span style="font-size: 10px">NGN</span> {{number_format($product->price,2)}}</span>
                     <button style="background-color:rgba(0, 0, 0, 1); color:white;border:1px solid white;
                                    border-radius:6px;width:130px;height:40px"><img src= "{{ asset('asset/cart3.png') }}" style="float:left;
                                    height:14px; width:15px;margin-top:10px"><p style="font-size:14px;padding-top:6px">Add to cart</p></button>
</div>
            </a>
            </div>
        @endforeach
        </div>
        </div>

<div class="col-sm-4 menspefCol2" style="">
   <img class="d-block w-100" src="{{ asset('asset/menPef2.jpg') }}" alt="First slide" style="">

      </div>
</div>





    </div>
</div>

 @include('bottom_nav')



</body>
</html>


