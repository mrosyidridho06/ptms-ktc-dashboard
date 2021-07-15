<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - {{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/font-awesome.min.css') }}" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">

    <link rel="stylesheet" type="text/css" href="{{ asset('css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/select2.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/select2-bootstrap.css') }}" />
    @stack('header')
    <style>
        .tt-query {
  -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
     -moz-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
          box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
}

.tt-hint {
  color: #999
}

.tt-menu {    /* used to be tt-dropdown-menu in older versions */
  width: 422px;
  margin-top: 4px;
  padding: 4px 0;
  background-color: #fff;
  border: 1px solid #ccc;
  border: 1px solid rgba(0, 0, 0, 0.2);
  -webkit-border-radius: 4px;
     -moz-border-radius: 4px;
          border-radius: 4px;
  -webkit-box-shadow: 0 5px 10px rgba(0,0,0,.2);
     -moz-box-shadow: 0 5px 10px rgba(0,0,0,.2);
          box-shadow: 0 5px 10px rgba(0,0,0,.2);
}

.tt-suggestion {
  padding: 3px 20px;
  line-height: 24px;
}

.tt-suggestion.tt-cursor,.tt-suggestion:hover {
  color: #fff;
  background-color: #0097cf;

}

.tt-suggestion p {
  margin: 0;
}
.twitter-typeahead, .tt-hint, .tt-input, .tt-menu { width: 100%; }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <b><i class="fa fa-area-chart"></i> {{ config('app.name', 'Laravel') }}</b>
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav mr-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Authentication Links -->
                        @guest
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item active">
                                <a class="nav-link" href="{{url('/')}}"><i class="fa fa-area-chart"></i> {{ __('Dashboard') }}</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{route('haul-monitor.index')}}"><i class="fa fa-video-camera"></i> {{ __('Monitoring') }}</a>
                            </li>

                            <li class="nav-item dropdown">
                                <a id="laporanMenu" class="nav-link dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#" v-pre><i class="fa fa-server"></i> {{ __('Report') }}</a>
                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="laporanMenu">
                                    <a class="dropdown-item" href="{{route('report.record-hourly')}}">Record Hourly</a>
                                    <a class="dropdown-item" href="{{route('report.record-daily')}}">Record Daily</a>
                                    <a class="dropdown-item" href="{{route('report.time-sheet')}}">Record Time Sheet</a>
                                    <a class="dropdown-item" href="{{route('report.hour-meter')}}">Record Hour Meter</a>
                                    <a class="dropdown-item" href="{{route('report.productivity-problem')}}">Record Productivity Problem</a>
                                    <a class="dropdown-item" href="{{route('report.summary')}}">Summary</a>
                                </div>
                            </li>

                            @unlessrole('manager')
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="fa fa-archive"></i> Master <span class="caret"></span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{route('disposal.index')}}">Disposal</a>
                                    <a class="dropdown-item" href="{{route('supervisor.index')}}">Supervisor</a>
                                    <a class="dropdown-item" href="{{route('foreman.index')}}">Foreman</a>
                                    <a class="dropdown-item" href="{{route('unit-houler.index')}}">Unit Houler</a>
                                    <a class="dropdown-item" href="{{route('unit-loader.index')}}">Unit Loader</a>
                                    <a class="dropdown-item" href="{{route('driver-operator.index')}}">Driver / Operator</a>
                                    <a class="dropdown-item" href="{{route('front-loading.index')}}">Front Loading</a>
                                    <a class="dropdown-item" href="{{route('jam-kerja.index')}}">Jam Kerja</a>
                                </div>
                            </li>
                            @endunlessrole

                            @hasrole('administrator')
                            <li class="nav-item">
                                <a class="nav-link" href="{{route('user')}}"><i class="fa fa-user"></i> {{ __('User') }}</a>
                            </li>
                            @endhasrole
                                
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <img class="img-circle" src="{{auth()->user()->image}}" alt="" width="20" height="20"> {{ auth()->user()->name ?? 'Akun' }} <span class="caret"></span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{route('profile')}}">Profil</a>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
        <footer style="text-align:center; margin: 10px; margin-bottom:25px; color:rgb(189, 189, 189)">
            Copyright &copy; 2019 PT Comtelindo &middot; 
            {{-- <a style="color:rgb(119, 118, 118)" href="/docs">Dokumentasi</a> --}}
        </footer>
    </div>
    {{-- <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script> --}}
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script> --}}

    <script type="text/javascript" src="{{asset('js/jquery.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/moment.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/daterangepicker.min.js') }}"></script>
    <script src="{{asset('/js/socket.io.js')}}"></script>
    <script src="{{asset('/js/socket-client.js')}}"></script>
    <script src="{{asset('/js/sweetalert.min.js') }}"></script>
    <script src="{{asset('/js/select2.min.js') }}"></script>
    <script src="{{asset('/js/jquery.inputmask.min.js') }}"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.fn.select2.defaults.set( "theme", "bootstrap" );
        $('[data-toggle="tooltip"]').tooltip({html:true})
    </script>
    @stack('footer')
</body>
</html>
