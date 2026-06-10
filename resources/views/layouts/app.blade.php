<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EMS SUNSHYNE</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gradient-to-br from-white via-yellow-50 to-white text-slate-900 overflow-x-hidden min-h-screen">

    <!-- NAVBAR -->
    @include('components.navbar')

    <!-- CONTENT -->
    <main>

        @yield('content')

    </main>

    <!-- FOOTER -->
    @include('components.footer')

    <!-- MODALS -->
    @include('components.modals')

    <script>

    setTimeout(() => {

        const successAlert = document.getElementById('successAlert');
        const errorAlert = document.getElementById('errorAlert');

        if(successAlert)
        {
            successAlert.style.opacity = '0';

            setTimeout(() => {
                successAlert.remove();
            }, 500);
        }

        if(errorAlert)
        {
            errorAlert.style.opacity = '0';

            setTimeout(() => {
                errorAlert.remove();
            }, 500);
        }

    }, 5000);

</script>

</body>

</html>
