@extends('layouts.base')

@section('body')
    @include('layouts.partials.sidebar')

    <div class="main-layout">
        @include('layouts.partials.topbar')

        <main class="p-4">
            @if(session('success'))
                <div class="alert alert-success shadow-soft">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger shadow-soft">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.querySelector('.sidebar')?.classList.toggle('open');
        });
    </script>
@endsection
