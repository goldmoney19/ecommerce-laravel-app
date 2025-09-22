<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>

	<style>

		.bottm_navRow{
       font-family: Bodoni MT,serif;

			height:60px;border:none; background-color: rgba(255, 255, 255, 0);text-align: left;position: fixed; bottom: 0px;width: 100%;left:12px;z-index: 10;
		}

		.bottm_navCol{
          display: none;
			height:48px;border:none
		}

		.bottm_navCol img{

			height:15px;width: 15px;margin-top: 5px;display: block;margin:auto;margin-top: 15px;
		}



		

    @media screen and (max-width:1000px){




     .bottm_navRow{

			height:45px;border:none; background-color: rgba(0, 0, 0, 0.95);text-align: left;position: fixed; bottom: 0px;width: 100%;left:12px;z-index: 10;
		}

		.bottm_navCol{

			height:48px;border:none;
			display: block;
		}

		.bottm_navCol img{

			height:15px;width: 15px;display: block;margin:auto;margin-top: 10px;
		}






    }

	</style>
</head>
<body>




</div>
    
    <div class="row bottm_navRow" style="">

            <div class="col-3 bottm_navCol" style="">
        
        
<a href="/"><img src="{{ asset('asset/home2.png') }}" style="" ></a>
<a href="/"  style="text-decoration:none;color: white;"><p style="text-align:center;font-weight:normal;font-size:13px"> Home</p></a>

    </div>
    <div class="col-3 bottm_navCol" style="">
        <a href="/dashboard"><img src="{{ asset('asset/profile_img.jpg') }}" style="" ></a>
        
        <a href="/dashboard" style="text-decoration:none;color: white;"><p style="font-size:13px;font-weight: normal;text-align: center;">Account</p></a>

    </div>
    <div class="col-3 bottm_navCol" style="">
         <a href="/view_cart"><img src="{{ asset('asset/cart3.png') }}" style="" ></a>
        
    <a href="/view_cart" style="text-decoration:none;color: white;"> <p style="font-size:13px;font-weight: normal;text-align: center;">Cart<span>
    	
    	@if($cart_no)

    	<span style="color:white">({{$cart_no}})</span>

    	@endif
    </span></p></a>

    </div>
 <div class="col-3 bottm_navCol" style="">
         <a href="/"><img src="{{ asset('asset/dash3.png') }}" style="" ></a>
       <p style="font-size:13px;font-weight: normal;text-align: center;color: white;">Shop</p>

    </div>



    </div>
</body>
</html>