@extends('layout.generalLayout')
@section('title', 'Show Blog')
@section('content')
@section('dataWithoutTable')
Welcome to the Blog Show Screen!
<div class="blog-card">
    <h2>Blog Details</h2>

    <div class="blog-row">
        <div class="blog-label">Name</div>
        <div class="blog-value">{{ $blog->name }}</div>
    </div>

    <div class="blog-row">
        <div class="blog-label">Email</div>
        <div class="blog-value">{{ $blog->email }}</div>
    </div>

    <div class="blog-row">
        <div class="blog-label">Description</div>
        <div class="blog-value">{{ $blog->desc }}</div>
    </div>
</div>


@endsection