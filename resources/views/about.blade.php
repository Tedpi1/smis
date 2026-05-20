<html>
    <head>
        <title>About Us</title>
    </head>
    <body>
        <h1>About Us</h1>
        <p>Welcome to our website!</p>

        @if ($age>=18)
            <p>{{ $name }} is an adult.</p>
        @elseif ($age<12)
            <p>{{ $name }} is a teanage.</p>
        @else
            <p>{{ $name }} is a chid.</p>

        @endif

        @include('SubView.input',[
           'name' => $name
        ]

        )


    </body>
</html>
