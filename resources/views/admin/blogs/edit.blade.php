@extends('layouts.admin')

@section('title', 'Edit Article | Admin Panel | DealzyCoup')

@section('content')
    <h2 class="mb-8 text-3xl font-bold">Edit Article</h2>
    @include('admin.blogs._form')
@endsection
