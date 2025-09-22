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
    height: 1200px;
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
        <div class ='container-fluid' style="width:95%;font-family: Bodoni MT,serif;">
        <h6 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight text-left">
            {{ __('Dashboard') }}
        </h6>
         @if (session('success'))
    <div class="alert alert-success" id="alert_success">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(function(){
           var alert = document.getElementById('alert_success');

        if(alert){

        alert.style.display = 'none';
        }
        },3000);
       
    </script>
@endif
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

             
             <div style="" class="dashlink_cover">
        <a href ="/user_address"  style="text-decoration:none">
            <p style = "" class="dashlink_title">Logout</p></a>
            </div>
        <br>
          <br>

        

</div>

    <div class ="col-sm-10 dash_col2" style="">
<div class="row">
   <div class="col-lg-3" style = "">
<p style="" class="accountInfo_title">Account Information</p>
<p style="border-bottom: 0.5px dotted grey;text-align: center;font-size: 13px;">Contact Information</p>
        @if($user_details)
        <p class="accountName">{{ $user_details->name }}</p>
        <p class="accountEmail">{{ $user_details->email }}</p>
        <br>
        <button class="btn btn-sm edit_infoBttn" style="border:1px solid black">Edit</button>
        <button class="btn btn-sm changePassBttn" style="border:1px solid black">Change Password</button>
    @else
        <p>No user details available.</p>
    @endif
    <br>



<div class="billing_address" style="border:none;height:150px;margin-top:50px;overflow-y: scroll;border:1px dotted grey">
<p style="border-bottom: 0.5px dotted grey;text-align: center;font-size: 13px;">Default Shipping Address</p>
  @foreach($user_address as $add)
 
        <p class="accountName" >{{  $add['fullname'] }}</p>
        <p class="accountName" >{{  $add['home_address'] }}</p>
                <p class="accountName">{{  $add['tel']}}</p>

        <br>
        <button class="btn btn-sm edit_infoBttn" style="border:1px solid black">delete</button>
      
    @endforeach
        


    </div>
   </div>

    <div class="col-lg-9">
<p class= "analytic_title">Analytics</p>

<div class="row">
  
   <div class="col-6 col-sm-6" style="border-bottom:1px dotted black;border-left:1px dotted grey">
     <p style="text-align:center">Total orders</p>
<p class="totlOrders_tot_trans_title">{{$user_ordercount}}</p>
</div>

 <div class="col-6 col-sm-6" style="border-bottom:1px dotted black">
     <p style="text-align:center">Total Transactions</p>
<p class="totlOrders_tot_trans_title">1</p>
</div>


</div>


<div class="row" style="border-left:1px dotted grey;min-height:250px">
  
   <div class="col-sm-6" style="border:none">
    <br>
    <canvas id="activityChart" width="250" height="250"></canvas>
 <script>
        const ctx = document.getElementById('activityChart').getContext('2d');
        const activityChart = new Chart(ctx, {
            type: 'doughnut', // or 'pie'
            data: {
                labels: ['Orders', 'Transactions'],
                datasets: [{
                    label: 'User Activity',
                    data: [{{  $user_ordercount }}, {{  $user_transactioncount }}],
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 99, 132, 0.7)'
                    ],
                    borderColor: [
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 99, 132, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    title: {
                        display: true,
                        text: 'Orders vs Transactions'
                    }
                }
            }
        });
    </script>

</div>

 <div class="col-sm-6" style="border:none">
 <br>

    <canvas id="activityGraph" width="400" height="200"></canvas>

    <script>
        const ctxbar = document.getElementById('activityGraph').getContext('2d');
        const activityGraph = new Chart(ctxbar, {
            type: 'line', // Change to 'bar' for line chart
            data: {
                labels: ['Orders', 'Transactions'],
                datasets: [{
                    label: 'Count',
                    data: [{{  $user_ordercount }}, {{  $user_transactioncount}}],
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(153, 102, 255, 0.6)'
                    ],
                    borderColor: [
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Total Count'
                        }
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Orders and Transactions Overview'
                    },
                    legend: {
                        display: true
                    }
                }
            }
        });
    </script>

</div>

 
</div>

   </div>
</div>
        </div>
    </div>
  
      <div class="col-sm-12 dash_menu" id="dash_menu">
           <div style="" class="dashlink_cover">
 <a href ="{{ route('dashboard') }}" style="text-decoration:none;">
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
 
