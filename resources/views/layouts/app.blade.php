@extends('laravel-usp-theme::master')

{{--
    Layout da aplicação sobre o laravel-usp-theme.

    Seções próprias do ccg (mantidas da época do adminlte), mapeadas para as do tema:
      - content_header -> exibido acima do conteúdo (dentro da seção flash do tema)
      - css            -> anexado à seção styles do tema
      - js             -> anexado à seção javascripts_bottom do tema

    A barra de login vem do skin (USP_THEME_SKIN). O skin "eca" lê Auth::user()->codpes,
    coluna da tabela users mantida pelo uspdev/senhaunica-socialite.
--}}

@section('styles')
    @parent
    {{-- bootstrap-datepicker (seletor de ano nos formulários de currículo) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <style>
        #content-header h1 {
            font-size: 1.75rem;
            margin: 1rem 0;
        }
    </style>
    @yield('css')
    @stack('css')
@endsection

@section('flash')
    @parent
    <div id="content-header">
        @yield('content_header')
    </div>
@endsection

@section('javascripts_bottom')
    @parent
    {{-- carregado depois do jQuery UI do tema: $.fn.datepicker passa a ser o do bootstrap-datepicker --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.pt-BR.min.js"></script>
    @yield('js')
    @stack('js')
@endsection
