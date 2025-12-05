@extends('layouts.superadmin')

@section('content')
<h2>Services</h2>

@if ($errors->any())
    <div style="color:red">
        @foreach ($errors->all() as $err)
            <p>{{ $err }}</p>
        @endforeach
    </div>
@endif

<form method="POST" enctype="multipart/form-data"
      action="{{ route('superadmin.services.store') }}">
@csrf

<input name="title" placeholder="Service name" required>

<input name="price" placeholder="Price" required>

<select name="category_id" required>
    @foreach($categories as $cat)
        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
    @endforeach
</select>

<input type="file" name="image" required>

<button>Add Service</button>
</form>

<hr>

<table border="1">
<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Category</th>
    <th>Price</th>
    <th>Action</th>
</tr>

@foreach($services as $s)
<tr>
    <td><img src="{{ asset('storage/'.$s->image) }}" width="80"></td>
    <td>{{ $s->title }}</td>
    <td>{{ $s->category->name ?? 'NA' }}</td>
    <td>₹ {{ $s->price }}</td>
    <td>
        <form method="POST" 
        action="{{ route('superadmin.services.delete',$s->id) }}">
            @csrf 
            @method('DELETE')
            <button>Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>
@endsection
