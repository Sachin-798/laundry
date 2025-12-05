<form method="GET" action="{{ route('step.category') }}">

@foreach($services as $service)
<div class="service-box">
    <h3>{{ $service->title }}</h3>
    <img src="{{ asset($service->image) }}" width="150">
    <p>{{ $service->description }}</p>

    <input type="radio" name="service_id" value="{{ $service->id }}" required>
    Select
</div>
@endforeach

<br>

@if(session('customer_id'))
    <button type="submit">Continue</button>
@else
    <a href="{{ route('customer.login') }}">
        Continue (Login First)
    </a>
@endif

</form>
