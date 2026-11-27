<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta id="csrf-token" name="csrf-token" content="{{ csrf_token() }}">
    <meta name="author" content="CJ Inspired">

    <title> @yield('page_title') | {{ config('app.name') }} </title>

    @include('partials.inc_top')
    <style>
       html,
body {
    height: 100%;
    overflow: hidden;
}

.page-content {
    height: calc(100vh - 50px);
    overflow: hidden;
}

.content-wrapper.discussion-layout {
    height: 100%;
    min-height: 0;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.discussion-layout > .content {
    flex: 1;
    min-height: 0;
    overflow-y: auto;
    overflow-x: hidden;
}
    </style>
</head>


<body class="{{ in_array(Route::currentRouteName(), ['payments.invoice', 'marks.tabulation', 'marks.show', 'ttr.manage', 'ttr.show']) ? 'sidebar-xs' : '' }}">

    @include('partials.top_menu')

    <div class="page-content">
        @include('partials.menu')

        <div class="content-wrapper discussion-layout">
            @include('partials.header')

            <div class="content discussion-scroll">
                {{-- Error Alert Area --}}
                @if($errors->any())
                    <div class="alert alert-danger border-0 alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>

                        @foreach($errors->all() as $er)
                            <span><i class="icon-arrow-right5"></i> {{ $er }}</span><br>
                        @endforeach
                    </div>
                @endif

                <div id="ajax-alert" style="display: none"></div>

                @yield('content')
            </div>
        </div>
    </div>

    @include('partials.inc_bottom')
    @yield('scripts')

</body>
</html>

</html>
