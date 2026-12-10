<!doctype html>
<html lang="en">
<head>
    @include('layouts.partials.website.head')
</head>
<body>
    @include('layouts.partials.website.header')
    <main>
        @yield('content')
    </main>
    @include('layouts.partials.website.footer')
    @include('layouts.partials.website.scripts')
</body>
</html>
