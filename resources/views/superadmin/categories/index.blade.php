@extends('layouts.superadmin')

@section('content')
<h2>Categories</h2>

<form method="POST" action="{{ route('superadmin.categories.store') }}">
@csrf
<input name="name" placeholder="Category Name">
<button>Add</button>
</form>

<ul>
@foreach($categories as $cat)
<li>
{{ $cat->name }}

<form method="POST" action="{{ route('superadmin.categories.delete',$cat->id) }}">
@csrf @method('DELETE')
<button>Delete</button>
</form>

</li>
@endforeach
</ul>
@endsection