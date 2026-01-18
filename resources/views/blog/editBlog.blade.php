@extends('layout.generalLayout')

@section('title', 'Edit Blog')

@section('dataWithoutTable')
    <div class="form-card">
        <h2>Edit Blog</h2>

        <form action="/update-new-blog/{{ $blog->id }}" method="post">
            @csrf

            <div class="form-group">
                <label for="name">Name</label>
                <input 
                    type="text" 
                    name="name" 
                    value="{{ $blog->name }}" 
                    placeholder="Enter Name" 
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    value="{{ $blog->email }}" 
                    placeholder="Enter Email" 
                    required
                >
            </div>

            <div class="form-group">
                <label for="desc">Description</label>
                <textarea 
                    name="desc" 
                    rows="4" 
                    placeholder="Enter Description" 
                    required
                >{{ $blog->desc }}</textarea>
            </div>

            <button type="submit" class="btn-submit">Update Blog</button>
        </form>
    </div>
@endsection
