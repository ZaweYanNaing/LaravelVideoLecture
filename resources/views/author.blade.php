<table>
    <tr>
        <th>ID</th>
        <th>Name</th>  
        <th>Inserted at</th>

    </tr>
    @foreach ($authors as $author)
    <tr>
        <td>{{ $author->id }}</td>
        <td>{{ $author->author_name }}</td>
        <td>{{ $author->created_at->diffForHumans() }}</td>
    </tr>
    @endforeach

</table>