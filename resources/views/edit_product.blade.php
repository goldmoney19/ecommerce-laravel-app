
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>edit product</p>

    <form method='POST' action='/edit_product/{{$product->id}}' >
@csrf
@method('PUT')
<input type = 'text' name = 'edit_title' value ='{{$product->title}}'>
<br><br>
<input type = 'text' name = 'short_description' value ='{{$product->short_description}}'>
<br><br>
<input type = 'text' name = 'description' value ='{{$product->description}}'>
<br><br>
<input type = 'text' name = 'price' value ='{{$product->price}}'>
<br><br>
<button>insert</button>
</form>


</body>
</html>





