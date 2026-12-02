<!DOCTYPE html>
<html lang="id">

<head>
    @include('frontend.layouts.component.meta')
</head>

<body class="bg-paper text-ink antialiased pb-24 md:pb-0">
    @include('frontend.layouts.component.header')

    @yield('content')

    @include('frontend.layouts.component.footer')

    @include('frontend.layouts.component.script')
</body>

</html>
