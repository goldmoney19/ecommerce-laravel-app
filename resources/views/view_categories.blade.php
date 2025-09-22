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
     <button><a href = "/insert_category">insert categories</a></button>
    <p>all poducts</p>
<table>
    <thead>
        <tr>
            <td>title</td>
                 
                         <td>image</td>
      </tr>
</thead>

<tbody>
 @foreach($categories as $category)
<tr>
   
<td>{{$category['title']}}</td>

<td><img src = "{{asset('images/'.$category->image_path)}}" style = "height:50px;width:50px" /></td>
<td><button><a href = '/edit_product/{{$category->id}}'>edit</a></button></td>
<td>

<form method = 'POST' action ='delete_product/{{$category->id}}'>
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