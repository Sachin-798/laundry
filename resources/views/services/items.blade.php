<form method="POST" action="{{ route('step.date') }}">
@csrf

<h3>Select Items</h3>

@foreach($items as $item)
<div>
    <b>{{ $item->name }}</b> - ₹{{ $item->price }}

    <input type="number" name="items[{{ $item->id }}]"
           value="0" min="0">
</div>
@endforeach

<button>Continue</button>
</form>
