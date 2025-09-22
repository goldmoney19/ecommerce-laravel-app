<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>insert category</p>



<br>
<form action = "/insertCategory" method = "POST" encType = 'multipart/form-data'>
        @csrf
        <input type = "text" name = "title"  placeholder = "title"/>
        
           
<br><br>
<input type = "file" name = "image"  />

<br><br>
<button>Insert</button>

</form>

</body>
</html>