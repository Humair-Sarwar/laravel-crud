<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{asset('assets/style.css')}}">
</head>
<body class="main-body">
    <div class='heading-text container'>
        @if(Session::has('message'))
            {{Session::get('message')}}
        @endif
        <div class="instructor-design">
            <h3 class="h3-heading">List of Users</h3>
        </div>
        <div>
            @yield('dataWithoutTable')
            <table>
                <tr>
                    @yield('tableData')
                </tr>
            </table>   
        </div>
    </div>
</body>
</html>