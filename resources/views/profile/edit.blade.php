 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <title>Document</title>

    <style>
        
        .dash_row{

            border:none;min-height:450px
        }

        .dash_col{
            border:1px dotted grey
        }

        .dashlink_cover{

            border-top:2px solid grey
        }

        .dashlink_title{
            color:black;padding-top:11px;font-size:13px
        }



.dash_col2{

    border:1px dotted grey;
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

    font-size:7px;height:24px;border:1px solid black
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

.show_menu{
    display: none;
    float:right
}



.dash_menu{

display: none;

}







           @media screen and (max-width:1000px){

     
      
         .dash_row{

            border:none;min-height:450px
        }

        .dash_col{
            border:1px dotted grey;
            display:none;
        }

        .dashlink_cover{

            border-top:2px solid grey
        }

        .dashlink_title{
            color:black;padding-top:11px;font-size:13px
        }



.dash_col2{

    border:1px dotted grey;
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



.show_menu{
    display: block;
    float:right;
    margin-top: -30px;
    background-color:rgba(255, 255, 255, 1);
   border: 1px dotted black;
    
}


.dash_menu{

display: none;
position:absolute;
top:122px;
left:0px;
border:1px solid black;
width: 100%;
background-color: white;

}


       }


    </style>
</head>
<body>


      @include('layouts.navigation')
  <br><br>  <br><br>
        <div class ='container-fluid' style="width:95%">
        <h6 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight text-left">
            {{ __('Account Details') }}
        </h6>
        <button class="show_menu" style="" id="show_menu">menu</button>
        <div style="clear:right;">
          <div class = "row Dash_row" style="">

    <div class="col-sm-2 Dash_col" style="">
          <br>
           <div style="" class="dashlink_cover">
 <a href ="{{ route('admin_dashboard') }}" style="text-decoration:none;">
    <p style = "" class="dashlink_title">Dashboard</p>
</a>
</div>

          <div style="" class="dashlink_cover">
 <a href ="{{ route('profile.edit') }}" style="text-decoration:none;">
    <p style = "" class="dashlink_title">Account</p>
</a>
</div>

        <div style="" class="dashlink_cover">
        <a href ="/user_orders"  style="text-decoration:none">
            <p style = "" class="dashlink_title">My orders</p></a>
            </div>


           <div style="" class="dashlink_cover">
        <a href ="/user_address"  style="text-decoration:none">
            <p style = "" class="dashlink_title">Billing Address</p></a>
            </div>

            
        <br>
          <br>

        

</div>

    <div class ="col-sm-10 dash_col2" style="">
<div class="row" style="border:none;height: 430px;">
   <div class="col-lg-4" style="border:none;height: 420px;">
<p style="" class="accountInfo_title">PROFILE INFORMATION</p>
      



<div class="billing_address" style="border:none;height:320px;margin-top:50px;overflow-y: scroll;border:1px dotted grey">

    <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>


    </div>
   </div>

    <div class="col-lg-4" style="border:none;height: 420px;">
<p style="" class="accountInfo_title">UPDATE PASSWORD</p>
      



<div class="billing_address" style="border:none;height:320px;margin-top:50px;overflow-y: scroll;border:1px dotted grey">

   <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>



    </div>
   </div>

    <div class="col-lg-4" style="border:none;height: 420px;">
<p style="" class="accountInfo_title">DELETE ACCOUNT</p>
      



<div class="billing_address" style="border:none;height:320px;margin-top:50px;overflow-y: scroll;border:1px dotted grey">

   <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>


    </div>
   </div>

   
</div>
        </div>
    </div>
   

      <div class="col-sm-12 dash_menu" id="dash_menu">
           <div style="" class="dashlink_cover">
 <a href ="{{ route('admin_dashboard') }}" style="text-decoration:none;">
    <p style = "" class="dashlink_title">Dashboard</p>
</a>
</div>

          <div style="" class="dashlink_cover">
 <a href ="{{ route('profile.edit') }}" style="text-decoration:none;">
    <p style = "" class="dashlink_title">Account</p>
</a>
</div>

        <div style="" class="dashlink_cover">
        <a href ="/user_orders"  style="text-decoration:none">
            <p style = "" class="dashlink_title">My orders</p></a>
            </div>

              <div style="" class="dashlink_cover">
        <a href ="/user_address"  style="text-decoration:none">
            <p style = "" class="dashlink_title">Billing Address</p></a>
            </div>

             <div style="" class="dashlink_cover">
        <a href ="#"  style="text-decoration:none">
            <p style = "" class="dashlink_title">My Transactions</p></a>
            </div>

          </div>

<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>

<script type="text/javascript">
    


$(document).ready(function(argument){

   let display = $('#dash_menu');


   $('#show_menu').click(function(){

   display.slideToggle(500);

   })

   })
</script>

 @include('bottom_nav')
    
</body>
</html>
 



