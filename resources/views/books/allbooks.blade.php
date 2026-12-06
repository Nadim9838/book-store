<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
      <div class="row">
        <div class="col-8 offset-2 mt-3">
          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @elseif (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif
          <table class="table rounded-3 table-info text-center">
            <thead>
              <tr>
                <th colspan="5"><h1 class="text-center">Books Records</h1></th>
                <th><a href="{{ route('create.book') }}" class="btn btn-success">+ Add New</a></th>
              </tr>
              <tr>
                <th>Sr. No.</th>
                <th>Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Published</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($books as $book)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $book->book }}</td>
                  <td>{{ $book->quantity }}</td>
                  <td>{{ $book->price }}</td>
                  <td>{{ $book->created_at }}</td>
                  <td>
                    <a href="{{ route('show.book', $book->id) }}" class="btn btn-primary btn-sm p-2" title="Show Book">👁️</a>
                    <a href="{{ route('edit.book', $book->id) }}" class="btn btn-warning btn-sm p-2" title="Update Book">✍🏻</a>
                    <a href="{{ route('delete.book', $book->id) }}" class="btn btn-danger btn-sm p-2" title="Delete Book" onclick=" return confirm('Are you sure to delete this book?')">❌</a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
  </body>
</html>