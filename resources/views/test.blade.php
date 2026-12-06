<h1>Post Id: {{ $id }}</h1>
<h1>Comment is: {{ !empty($comment) ? $comment : "No Comment!"}}</h1>

@foreach ($users as $id => $user)
  <h3> {{ $id }} | {{ $user['name'] }} | {{ $user['phone'] }} |  {{ $user['city']}}
    | <a href="{{ route('view.user', $id) }}">Show</a>
  </h3>
@endforeach