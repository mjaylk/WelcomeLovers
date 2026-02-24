<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Hotel Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./styles/hotelregister.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <div class="wrapper">

        <div class="inner">
            <form id="loginForm">
                <h3>Login</h3>
                <div class="form-holder">
                    <span class="lnr fa fa-envelope"></span>
                    <input type="text" class="form-control" placeholder="Email">
                </div>
                <div class="form-holder">
            <span class="lnr lnr-lock fa fa-eye" onclick="togglePasswordVisibility()"></span>
            <input type="password" class="form-control" id="passwordInput" placeholder="Password">
        </div>
                <div class="form-holder">
                    <input type="checkbox" id="rememberMe">
                    <label for="rememberMe">Remember Me</label>
                </div>
                <button type="button" onclick="toggleForm('registerForm')">
                    <span>Login</span>
                </button>
                <h6 class="change-btn">Don't have an account? <a href="#" onclick="toggleForm('registerForm')">Register</a></h6>
            </form>


            <form id="registerForm" style="display: none;">
                <h3>Register Your Hotel</h3>
                <div class="form-holder">
                <span class="lnr fa fa-user"></span>
                    <input type="text" class="form-control" placeholder="Hotel Name">
                </div>
                <div class="form-holder">
                <span class="lnr fa fa-phone"></span>
                    <input type="text" class="form-control" placeholder="Phone Number">
                </div>
                <div class="form-holder">
                <span class="lnr fa fa-phone"></span>
                    <input type="text" class="form-control" placeholder="Phone Number Two">
                </div>
                <div class="form-holder">
                <span class="lnr fa fa-location"></span>
                    <input type="text" class="form-control" placeholder="Address">
                </div>
                <div class="form-holder">
                <span class="lnr fa fa-envelope"></span>
                    <input type="text" class="form-control" placeholder="Email">
                </div>

                <div class="form-holder">
                <span class="lnr bi bi-briefcase-fill"></span>
                    <input type="text" class="form-control" placeholder="BR Number">
                </div>
                <div class="form-holder">
                <span class="lnr lnr-lock1 fa fa-eye" onclick="togglePasswordVisibility1()"></span>
                <input type="password" class="form-control" id="passwordInput1" placeholder="Password">
                </div>
        
                <button type="button" onclick="toggleForm('loginForm')">
                    <span>Register</span>
                </button>
                <h6 class="change-btn">Already have an account? <a href="#" onclick="toggleForm('loginForm')">Login</a></h6>
            </form>

        </div>
    </div>

    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        function toggleForm(formId) {
            document.getElementById('loginForm').style.display = (formId === 'loginForm') ? 'block' : 'none';
            document.getElementById('registerForm').style.display = (formId === 'registerForm') ? 'block' : 'none';
        }
    </script>

<script>
    function togglePasswordVisibility() {
        var passwordInput = document.getElementById('passwordInput');
        var toggleIcon = document.querySelector('.lnr-lock');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }

    function togglePasswordVisibility1() {
        var passwordInput = document.getElementById('passwordInput1');
        var toggleIcon = document.querySelector('.lnr-lock1');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>
</body>

</html>