@include('layouts.header');
@include('layouts.leftsidebar');
{{-- dynamic page --}}
@yield('content')

@include('layouts.footer')
