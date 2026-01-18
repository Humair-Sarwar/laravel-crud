@extends('layout.generalLayout')

@section('title', 'Create Blog')

@section('dataWithoutTable')
    <div class="form-card">
        <h2>Create Blog</h2>

        <form action="/add-new-blog" method="post">
            @csrf

            <div class="form-group">
                <label for="name">Name</label>
                <input 
                    type="text" 
                    name="name" 
                    placeholder="Enter Name" 
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    name="email" 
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
                ></textarea>
            </div>

            <button type="submit" class="btn-submit">Create Blog</button>
        </form>
    </div>
@endsection
