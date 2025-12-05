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

<button>Continue</button>
</form>
