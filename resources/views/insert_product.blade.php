
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <button><a href ="/admin_dashboard">admin dashboard</a></button>

<p>insert product</p>
<br>
<form action = "/insertProduct" method = "POST" encType = 'multipart/form-data'>
        @csrf
        <input type = "text" name = "title"  placeholder = "title" required />
        <br><br>
   <select name ="cat">
     @foreach($homepage_categories as $categories)
<option value="{{$categories->id}}" >{{$categories->title}}</option>
  @endforeach
</select>
        <br><br>
            <input type = "text" name = "short_description" placeholder ="short_description" required />

  <br><br>
  <input type = "text" name = "description"  placeholder = "description" required />
<br><br>

<input type = "number" name = "price" placeholder ="price" required />
<br><br>
<input type = "file" name = "image" required />

<br><br>
<button>Insert</button>

</form>
</body>
</html>



