<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Blinkit Clone</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="container">

    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-5">

            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-body p-5">

                    <div class="text-center mb-4">

                        <h1 class="fw-bold text-success">
                            Blinkit
                        </h1>

                        <p class="text-muted">
                            Grocery delivery in minutes
                        </p>

                    </div>
                        {{ $slot }}
                    </div>

            </div>

        </div>

    </div>

</div>
    <script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-app-compat.js"></script>

    <script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-auth-compat.js"></script>

    <script>

        const firebaseConfig = {

            apiKey: "AIzaSyD4AA6VUAlutCaocc8XQSTAKSxLCWHlUjQ",
            authDomain: "blinkit-47b20.firebaseapp.com",
            projectId: "blinkit-47b20",
            storageBucket:  "blinkit-47b20.firebasestorage.app",
            messagingSenderId: "790544787794",
            appId: "1:790544787794:web:c46a23a68825f90de0328b"

        };

        firebase.initializeApp(firebaseConfig);

        function googleLogin()
        {
            const provider=new firebase.auth.GoogleAuthProvider();

            firebase.auth().signInWithPopup(provider).then((result)=>
            {
                const user=result.user;
                fetch('/firebase-login',{
                    method:'POST',
                    headers:{
                        'content-type':'application/json',
                        'X-CSRF-TOKEN':
                        document.querySelector('meta[name="csrf-token"]').content
                    },
                    body:JSON.stringify({
                        name:user.displayName,
                        email:user.email,
                        google_id:user.uid
                    })
                })
                .then(res=>res.json())
                .then(data=>{

                    Swal.fire({

                        icon:'success',

                        title:'Login Successful',

                        text:'Welcome to Blinkit 🚀',

                        timer:1800,

                        showConfirmButton:false

                    });

                    setTimeout(()=>{

                        window.location.href="/dashboard";

                    },1800);

                });

            })
            Swal.fire({

                icon:'error',

                title:'Google Login Failed',

                text:error.message

            });
        }
    </script>

@if(session('success'))

<script>

document.addEventListener('DOMContentLoaded',()=>{

    Swal.fire({

        icon:'success',

        title:'Success',

        text:"{{ session('success') }}",

        timer:2200,

        showConfirmButton:false

    });

});

</script>

@endif
</body>
</html>