<!DOCTYPE html>
<html>
<head>

    <title>School Admin Login</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-4">

            <div class="card">

                <div class="card-header text-center">

                    <h4>School Admin Login</h4>

                </div>

                <div class="card-body">

                    <div id="msg"></div>

                    <form id="loginForm">

                        <div class="mb-3">

                            <label>Email</label>

                            <input type="email"
                                   id="email"
                                   class="form-control"
                                   placeholder="Enter Email">

                        </div>

                        <div class="mb-3">

                            <label>Password</label>

                            <input type="password"
                                   id="password"
                                   class="form-control"
                                   placeholder="Enter Password">

                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">

                            Login

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

$("#loginForm").submit(function(e){

    e.preventDefault();

    $.ajax({

        url : "http://127.0.0.1:8000/api/login",

        type : "POST",

        data : {

            email : $("#email").val(),

            password : $("#password").val()

        },

        success : function(response)
        {

            // SAVE TOKEN

            localStorage.setItem("token", response.token);

            localStorage.setItem("user",
            JSON.stringify(response.user));

            $("#msg").html(`
                <div class="alert alert-success">
                    Login Successfully
                </div>
            `);

            // REDIRECT

            setTimeout(() => {

                window.location.href = "/dashboard";

            },1000);

        },

        error : function(xhr)
        {

            $("#msg").html(`
                <div class="alert alert-danger">
                    `+xhr.responseJSON.message+`
                </div>
            `);

        }

    });

});

</script>

</body>
</html>