@extends('layouts.admin')

@section('title', 'Add Category')
@section('page-title', 'Add Product Category')
@section('page-description', 'Create a new category for organizing products on the website.')

@section('content')
    @include('admin.categories.partials.form', [
        'action' => route('admin.categories.store'),
        'method' => 'POST',
        'submitLabel' => 'Create category',
    ])
@endsection
