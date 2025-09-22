<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @auth
    <button><a href ="/admin_dashboard">admin dashboard</a></button>
    <button><a href = "/insert_product">insert product</a></button>
    <p>all poducts</p>
<table>
    <thead>
        <tr>
            <td>title</td>
                    <td>description</td>
                     <td>short_description</td>
                         <td>price</td>
      </tr>
</thead>

<tbody>
 @foreach($products as $product)
<tr>
   
<td>{{$product['title']}}</td>
<td>{{$product['short_description']}}</td>
<td>{{$product['description']}}</td>

<td>{{$product['price']}}</td>
<td><img src = "{{asset('images/'.$product->image_path)}}" style = "height:50px;width:50px" /></td>
<td><button><a href = '/edit_product/{{$product->id}}'>edit</a></button></td>
<td>

<form method = 'POST' action ='delete_product/{{$product->id}}'>
    @csrf
   @method('DELETE')
<button>delete</button>
</form>
</td>
</tr>
@endforeach
</tbody>

</table>

@else

<p>unauthorised</p>

@endauth
</body>
</html>