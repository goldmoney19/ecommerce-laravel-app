<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Optional: Add custom styles if needed -->
    <style>
        .product-card {
            border: 1px solid rgba(161, 210, 233, 0.5);
            border-radius: 8px;
            padding: 0px;
            margin: 5px;
            text-align: center;
            height:160px;
            background-color:rgba(161, 210, 233, 0.5)
        }

        .navi_cover{

background-color:white;
border:none; 
height:80px
}

.navi_logo{

    color:rgba(255, 255, 255, 1);font-weight:bold
}


.navi_logo img{
margin-top: 80px;
height: 40px;width: 40px;object-fit: cover;background-repeat: no-repeat;margin: auto;display: block;
}


.search{

    margin-left:100px;height:45px;width:27%;padding-left:10px;
             border:3px solid rgba(4, 7, 32, 1);border-radius:5px
}

.search2{

    margin-left:100px;height:45px;width:27%;padding-left:10px;
             border:3px solid rgba(4, 7, 32, 1);border-radius:18px;
             display:none;
}

.search_bttn{

    background-color:rgba(0,0,0,0);border:0.5px solid rgba(0, 0, 0, 0.1);height:50px;display: none;
}

.search_bttn2{

   display: none;
}

.search_imgg{

    height:25px; width:25px;border-radius:12px;
}


.nav_list{
    border-bottom:none;border-right:none;
    width:18%;font-family: Bodoni MT,serif;
}


.nav_list a{

color:black;
            margin-top:2px;
}


.nav_list img{

    height:13px; width:15px;
            margin-right:5px;margin-bottom:5px
}



.nav_ul{

    border:none;width:60%
}


.nav_link_text{

    font-size:13px;text-transform:uppercase;font-weight:bold;
}












@media screen and (max-width:1000px){



    
        .navi_cover{

background-color:white;
border:none; 
height:80px
}

.navi_logo{

    color:rgba(255, 255, 255, 1);font-weight:bold;text-align:left; border:none;
    padding-left:10px;font-size: 17px;
}


.navi_logo img{

height: 20px;width: 20px;object-fit: cover;background-repeat: no-repeat;margin-top: 20px;
}


.search{

    margin-left:100px;height:45px;width:27%;padding-left:10px;
             border:3px solid rgba(4, 7, 32, 1);border-radius:18px;display:none;
}

.search2{

    margin-left:3px;height:38px;width:43%;padding-left:10px;
             border:1px solid pink;border-radius:7px;
             display:block;
}


.search_bttn{
  display: none;
    background-color:rgba(0,0,0,0);border:2px solid rgba(0, 0, 0, 1);height:50px
}

.search_bttn2{
             display:block;
    background-color:rgba(0,0,0,0);border:2px solid white;height:50px
}

.search_imgg{

    height:25px; width:25px;border-radius:12px;
}


.nav_list{
    border-bottom:0.5px dotted white;
    width:78%;
    margin-top: 30px;
    margin-left: 45px;
}


.nav_list a{

color:black;
            margin-top:2px;
}


.nav_list img{

    height:13px; width:15px;
            margin-right:5px;margin-bottom:5px
}


.navbar_collapse{

    border:none;
    background-color: white;
    min-height: 530px;


}
.navbar_toggler{

    border: none;
}

.navbar-toggler:focus {
            /* Removes the blue outline that appears on click/tap */
            box-shadow: none !important;
        }


.nav_ul{

    border:none;width:100%
}



.nav_link_text{

    font-size:12px;text-transform:uppercase;font-weight:bold;
}




}

    </style>
</head>
<body>
<!-- <div class="container-fluid"> -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top navi_cover" style = "">
    
        <a class="navbar-brand navi_logo" href="/" style="" >
            <!-- <img src="{{ asset('asset/newpef2.png') }}" style=""> -->
            <span style="color: black;font-size: 29px;font-family:  Chiller,serif;padding-left: 8px;">Stores</span>
</a>
         <input class="search2" type="text" style="" id="typing-input" placeholder="search"  />
           <button class="search_bttn2 " style="" >
                <img src="{{ asset('asset/search2.png') }}" class="search_imgg">
            </button>

        <button class="navbar-toggler navbar_toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation
">
            <span class="navbar-toggler-icon text-light" ></span>
        </button>

        <!-- <div style="border:2px solid green">
          
         <input type="text" style="margin-left:300px;height:45px;width:27%"   />
         <button><img src="{{ asset('asset/search.png') }}" style="height:13px; width:15px;"></button>
        </div> -->
        <div class="collapse navbar-collapse navbar_collapse" id="navbarNav" style="">
             <input class="search" type="text" style="" id="typing-input" placeholder="search"  />
              <button class="search_bttn " style="" >
                <img src="{{ asset('asset/search2.png') }}" class="search_imgg">
            </button>
            <ul class="navbar-nav ms-auto nav_ul" style="">

                 <li class="nav-item nav_list" style="" >
            <a class="nav-link" href="/" style="">
                 <!-- <img src ="{{ asset('asset/home3.png') }}" style="">  -->
                <span style="" class="nav_link_text">Home</span></a>
        </li>
        <li class="nav-item nav_list" style="" >
            <a class="nav-link" href="/dashboard" style="">
                 <!-- <img src ="{{ asset('asset/dash3.png') }}" style="">  -->
                <span style="" class="nav_link_text">Account</span></a>
        </li>

         <li class="nav-item nav_list" style="" >
            <a class="nav-link" href="/view_cart" style="">
                 <!-- <img src ="{{ asset('asset/cart3.png') }}" style="" >  -->
                <span style="" class="nav_link_text">Cart</span></a>
        </li>
        <li class="nav-item nav_list" style="" >
            <a class="nav-link" href="/home" style="">
                 <!-- <img src ="{{ asset('asset/about.png') }}" style="" >  -->
                <span style="" class="nav_link_text">shop</span>
            </a>
        </li>

        

                @guest
                <li class="nav-item nav_list " class="" >
                    <a class="nav-link" href="{{ route('login') }}" style="color:black;font-size:12px;text-transform:uppercase;font-weight:bold"  >Login</a>
                </li>
                <li class="nav-item nav_list" >
                    <a class="nav-link" href="{{ route('register') }}" style="color:black;font-size:12px;text-transform:uppercase;font-weight:bold" >Register</a>
                </li>
                @endguest
                @auth
                <li class="nav-item dropdown nav_list" style="margin-top: 15px;border:none" >
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" 
                    style="" >
                       <span style="font-size:11px;text-transform:uppercase;font-weight:bold" class="nav_link_text"> {{ Auth::user()->name }}</span>
                    </a>
                    <ul style="background-color:black; color:white;" class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><hr class="dropdown-divider"></li>
                        <li style="background-color:black; color:white;">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item"><span class="text-white">Log Out</span></button>
                            </form>
                        </li>
                    </ul>
                </li>
                @endauth
            </ul>
        </div>
    

</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>


<script>
  const input = document.getElementById('typing-input');
  const placeholderText = "search products...";
  let i = 0;

  function typePlaceholder() {
    if (i <= placeholderText.length) {
      input.setAttribute('placeholder', placeholderText.substring(0, i));
      i++;
      setTimeout(typePlaceholder, 80); // typing speed in ms
    } else {
      // Optional: reset and loop the typing
    i = 0;
      setTimeout(typePlaceholder, 2000); // restart after pause
    }
  }

  // Start the typing effect when page loads
  window.addEventListener('load', typePlaceholder);
</script>

</body>
</html>