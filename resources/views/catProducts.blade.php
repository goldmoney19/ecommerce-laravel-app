<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

     @include('layouts.navigation')

<br><br><br>
     <br>
     <div class="container-fluid">
    <p style="">Category products</p>


      
 


          <div class="row" style="background-color:rgba(255, 255, 255, 0.2); ">
       @foreach($cat_prods as $catprods)
        <div class="col-6 col-sm-6 col-md-5 col-lg-2 mb-4" style="text-align:center;border:none;min-height:240px">
            <a href="{{ url('/productDetails/'.$catprods->id) }}" class="text-decoration-none text-dark">
              <div class="">
                    <img src="{{ asset('images/'.$catprods->image_path) }}" class="img-fluid" 
                    style="height:150px;width:150px;object-fit:cover;display:block;margin:auto;" alt="{{ $catprods->title }}"
                     onerror="this.onerror=null;this.src='https://placehold.co/150x150/e0e0e0/ffffff?text=No+Image';">
                     <br>
                    <span class=""  style="font-weight:bold;text-align:center;color:black;text-transform: uppercase;font-size:15px">{{$catprods->title}}</span>
                    <br>
                    <span class="" style="text-align:center;padding-top:0px;color:black;text-transform: uppercase">{{$catprods->short_description}}</span>
                    <br>
                    <span class="fw-bold" style="text-align:center;color:black">NGN {{number_format($catprods->price,2)}}</span>
</div>
            </a>
            </div>
        @endforeach
        </div>
</div>
</body>
</html>