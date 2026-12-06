<table border="1">
  <tr>
    <th>Sr. No.</th>
    <th>Name</th>
    <th>Email</th>
    <th>Action</th>
  </tr>
  @foreach ($data as $id => $student)
    <tr>
      <td>{{ ++$id }}</td>
      <td>{{ $student->name }}</td>
      <td>{{ $student->email }}</td>
      <td><a href="{{ route('single.user', $student->id) }}">Show</a></td>
    </tr>
  @endforeach
</table>