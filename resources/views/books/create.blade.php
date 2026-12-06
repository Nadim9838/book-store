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
          <table class="table table-info table-bordered">
            <form action="{{ route('insert.book') }}" method="post">
              @csrf
              <tr>
                <th colspan="2"><h1 class="text-center">Add New book</h1></th>
              </tr>
              <tr>
                <th><label for="book-name" class="form-label">Book Name<span class="text-danger">*</span></label></th>
                <td>
                  <input type="text" name="book" class="form-control @error('book') is-invalid @enderror" id="book-name" placeholder="Enter book name..." value="{{ old('book') }}"/>
                    <span class="text-danger">@error('book') {{ $message }} @enderror</span>
                </td>
                
              </tr>
              <tr>
                <th><label for="book-price" class="form-label">Book Price<span class="text-danger">*</span></label></th>
                <td>
                  <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" id="book-price" step="0.01" placeholder="Enter book price..." min="0" />
                  <span class="text-danger">@error('price') {{ $message }} @enderror</span>
                </td>
              </tr>
              <tr>
                <th><label for="book-qty" class="form-label">Book Quantity<span class="text-danger">*</span></label></th>
                <td>
                  <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" id="book-qty" step="0.01" placeholder="Enter book quantity..." />
                  <span class="text-danger">@error('quantity') {{ $message }} @enderror</span>
                </td>
              </tr>
              <tr>
                <td colspan="2" class="text-center">
                  <input type="submit" value="Save" class="btn btn-success text-center">
                  <a href="{{ route('all.books') }}" class="btn btn-secondary">Back</a>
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