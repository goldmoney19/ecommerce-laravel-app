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
            height: 200px;
            object-fit: cover;
        }

    .caruzelslidePC{

display: ;
    }


     .caruzelslideMOBILE{


        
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
            width: 115px;
            margin-right: 1rem;
            margin-top: 12px;
              border:none;

        }
        .card-item img {
            height: 100px;
            object-fit: cover;
        }



    .caruzelslidePC{
display: block;

    }


     .caruzelslideMOBILE{

        display: none;

    }



    </style>
</head>
<body>
    
 

  <div class="card-container">
        @foreach($homepage_categories as $category)
            <div class="card-item">
                <a href="{{ url('catProducts/' . $category->id) }}" class="text-decoration-none text-dark">
                    <div class="card h-100 shadow-sm border-0" style="color: black; background-color:white;">
                        <img src="{{ asset('images/'.$category->image_path) }}" class="card-img-top" style="object-fit: contain;" alt="{{ $category->title }}">
                        <div class="card-body text-center">
                            <p class="card-title" style="font-size:13px;font-weight:lighter">{{$category->title}}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</body>
</html>