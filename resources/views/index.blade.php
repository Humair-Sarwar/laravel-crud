@extends('layout.generalLayout')

@section('title', 'CRUD Site')

@section('content')

@section('dataWithoutTable')
<div class="add-scr">
    <p>Welcome to the Add Screen!</p>

    <a href="/create-blog" class="btn-primary">Add Blog +</a>
</div>

<table border='1' class="table-design">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($blog as $b)
            <tr>
            <td>{{$b->name}}</td>
            <td>{{$b->email}}</td>
            <td>{{$b->desc}}</td>
            <td>
                <a href="/get-edit-blog-data/{{$b->id}}" style='background-color: blue; padding: 5px; border-radius: 5px;text-decoration:none;color:white;'>Edit</a>
                <a href="/delete-blog-data/{{$b->id}}" style='background-color: red; padding: 5px; border-radius: 5px;text-decoration:none;color:white;'>Delete</a>
                <a href="/view-blog-data/{{$b->id}}" style='background-color: yellow; padding: 5px; border-radius: 5px;text-decoration:none;color:black;'>View</a>
            </td>
        </tr>
        @empty
            <tr><td colspan='4' style="text-align: center">No Data Available!</td></tr>
        @endforelse
    </tbody>
</table>

 
@endsection