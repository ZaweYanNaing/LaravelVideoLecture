<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>  
            <th>Price</th>
            <th>Image</th>
            <th>Release Date</th>
            <th>Author ID</th>
            <th>Categories</th>
        </tr>
        @foreach ($books as $book)
        <tr>
            <td>{{ $book->id }}</td>
            <td>{{ $book->book_title }}</td>
            <td>{{ $book->price }}</td>
            <td>{{ $book->image }}</td>
            <td>{{ $book->release_date }}</td>
            <td>{{ $book->author_id }}</td>
            <td>
                @foreach ($book->categories as $category)
                    {{ $category->category_name }}{{ !$loop->last ? ', ' : '' }}
                @endforeach
            </td>   
        </tr>
        @endforeach
    </table>
</body>
</html>