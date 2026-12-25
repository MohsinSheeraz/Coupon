@extends('layouts.admin')

@section('title', 'Write Article | Admin Panel | DealzyCoup')

@section('content')
    <h2 class="mb-8 text-3xl font-bold">Write New Article</h2>
    @include('admin.blogs._form', ['slug' => null, 'hasFile' => false, 'isEditedFile' => false])
@endsection
