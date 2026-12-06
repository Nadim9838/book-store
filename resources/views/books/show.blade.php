<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Insert Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
      <div class="row">
        <div class="col-8 offset-2 mt-3">
          <table class="table table-info table-bordered">
              <tr>
                <th colspan="2"><h1 class="text-center">{{ !empty($book->book) ? $book->book : '' }} Book 📖</h1></th>
              </tr>
              <tr>
                <th><h6>Book Name</h6></th>
                <td>{{ $book->book }}</td>
              </tr>
              <tr>
                <th><h6>Book Price</h6></th>
                <td>{{ $book->price }}</td>
              </tr>
              <tr>
                <th><h6>Book Quantity</h6></th>
                <td>{{ $book->quantity }}</td>
              </tr>
              <tr>
                <th><h6>Book SKU</h6></th>
                <td>{{ $book->quantity }}</td>
              </tr>
              <tr>
                <th><h6>Created At</h6></th>
                <td>{{ $book->created_at }}</td>
              </tr>
              <tr>
                <th><h6>Updated At</h6></th>
                <td>{{ $book->updated_at }}</td>
              </tr>
              <tr>
                <td colspan="2" class="text-center">
                  <a href="{{ route('all.books') }}" class="btn btn-secondary">← Back</a>
                </td>
              </tr>
            </form>
          </table>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
  </body>
</html>