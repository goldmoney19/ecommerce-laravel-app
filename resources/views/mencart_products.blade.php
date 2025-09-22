<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>


	<div class="row" style="background-color:rgba(255, 255, 255, 0.2); ">
        @foreach($products as $product)
        <div class="col-6 col-sm-6 col-md-5 col-lg-2 mb-4" style="text-align:center;border:none;min-height:240px">
            <a href="productDetails/{{$product->id}}" class="text-decoration-none text-dark">
              <div class="">
                    <img src="{{ asset('images/'.$product->image_path) }}" class="img-fluid" 
                    style="h
                    eight:150px;width:150px;object-fit:cover;display:block;margin:auto;" alt="{{ $product->title }}"
                     onerror="this.onerror=null;this.src='https://placehold.co/150x150/e0e0e0/ffffff?text=No+Image';">
                     <br>
                    <span class=""  style="font-weight:bold;text-align:center;color:black;text-transform: uppercase;font-size:15px">{{$product->title}}</span>
                    <br>
                    <span class="" style="text-align:center;padding-top:0px;color:black;text-transform: uppercase">{{$product->short_description}}</span>
                    <br>
                    <span class="fw-bold" style="text-align:center;color:black">NGN {{number_format($product->price,2)}}</span>
</div>
            </a>
            </div>
        @endforeach
        </div>

</body>
</html>