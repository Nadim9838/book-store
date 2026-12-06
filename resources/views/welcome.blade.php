@php
    $name = "Nadim Ahmad";
    $fruits = ['Apple', 'Banana', 'Grapes', 'Guvava', 'Orange', 'Kiwi', 'Strawbery', 'Coconut', 'Mango'];
    $day = 8;
@endphp

@isset($name)
    {{ $name }}
@endisset

@switch($day)
    @case(1)
        <h1>Monday</h1>
        @break
    @case(2)
        <h1>Tuesday</h1>
    @break
    @case(3)
        <h1>Wednesday</h1>
    @break
    @case(4)
        <h1>Thursday</h1>
    @break
    @case(5)
        <h1>Friday</h1>
    @break
    @case(6)
        <h1>Saturday</h1>
    @break
    @case(7)
        <h1>Sunday</h1>
    @break
    @default
        <h2>Please enter correct day!</h2>
@endswitch

{{-- @for ($i = 0; $i < count($fruits); $i++)
    {{ $fruits[$i] }} <br>
@endfor --}}


@foreach ($fruits as $key => $fruit)
     Item {{ $loop->iteration }} of {{ $loop->count }}: {{ $fruit }} <br>
   {{-- {{ $key }} | {{ $fruit }} <br> --}}
@endforeach

{{-- @forelse ($fruits as $key => $fruit)
    @if ($key == 3)
        @break
    @endif
    {{ $key }} | {{ $fruit }} <br>
@empty
    <h2>Fruits are not found.</h2>
@endforelse --}}