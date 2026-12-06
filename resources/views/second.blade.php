<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>First - @yield('title')</title>
  @stack('style')
</head>
<body>
  <header>This is header section</header>
  <hr>
  <main>
    @hasSection('content')
      @yield('content')
    @else 
        <h1>No content found!</h1>
    @endif
  </main>
  <hr>
  <aside>
    <ul>
        @section('sidebar')
        <li>About</li>
        <li>Contact</li>
        @show
    </ul>
  </aside>
  <footer><p>This is footer section</p></footer>
  @stack('script')
</body>
</html>