<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
    *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f172a,#1e3a8a);
    overflow:hidden;
}

/* Background Animation */

body::before{
    content:'';
    position:absolute;
    width:600px;
    height:600px;
    background:rgba(255,255,255,0.05);
    border-radius:50%;
    top:-200px;
    left:-150px;
    animation:float 8s infinite alternate;
}

body::after{
    content:'';
    position:absolute;
    width:500px;
    height:500px;
    background:rgba(255,255,255,0.05);
    border-radius:50%;
    bottom:-150px;
    right:-100px;
    animation:float 10s infinite alternate-reverse;
}

@keyframes float{
    from{
        transform:translateY(0);
    }
    to{
        transform:translateY(50px);
    }
}

.container{
    width:900px;
    height:550px;
    background:white;
    border-radius:20px;
    overflow:hidden;
    display:flex;
    box-shadow:0 20px 40px rgba(0,0,0,0.3);

    animation:showUp 1s ease;
}

@keyframes showUp{
    from{
        opacity:0;
        transform:translateY(40px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* Left Side */

.left-panel{
    width:50%;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:40px;
}

.left-panel h1{
    font-size:36px;
    margin-bottom:20px;
}

.left-panel p{
    font-size:17px;
    line-height:28px;
}

/* Right Side */

.login-box{
    width:50%;
    display:flex;
    flex-direction:column;
    justify-content:center;
    padding:50px;
}

.logo{
    font-size:60px;
    text-align:center;
    margin-bottom:10px;
}

.login-box h2{
    text-align:center;
    margin-bottom:10px;
    color:#1e293b;
}

.login-box p{
    text-align:center;
    color:gray;
    margin-bottom:25px;
}

.input-group{
    margin-bottom:20px;
}

.input-group input{
    width:100%;
    padding:14px;
    border:1px solid #ddd;
    border-radius:10px;
    outline:none;
    transition:0.3s;
}

.input-group input:focus{
    border-color:#2563eb;
    box-shadow:0 0 10px rgba(37,99,235,0.2);
}

.options{
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
    font-size:14px;
}

.options a{
    text-decoration:none;
    color:#2563eb;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:#2563eb;
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#1d4ed8;
    transform:scale(1.03);
}

/* Responsive */

@media(max-width:900px){

    .container{
        width:95%;
        height:auto;
        flex-direction:column;
    }

    .left-panel,
    .login-box{
        width:100%;
    }

    .left-panel{
        padding:30px;
    }

}
</style>
<body>

    <div class="container">

        <!-- Left Side -->
        <div class="left-panel">
            <h1>Student Management System</h1>
            <p>
                Manage Students, Faculties, Majors and Enrollments
                easily with one system.
            </p>
        </div>

        <!-- Right Side -->
        <div class="login-box">

            <div class="logo">
                🎓
            </div>

            <h2>Welcome Back</h2>
            <p>Please login to your account</p>

            <form action="login.php" method="POST">

                <div class="input-group">
                    <input type="text" name="username" placeholder="Username">
                </div>

                <div class="input-group">
                    <input type="password" name="password" placeholder="Password">
                </div>

                <div class="options">
                    <label>
                        <input type="checkbox">
                        Remember Me
                    </label>

                    <a href="#">Forgot Password?</a>
                </div>

                <button type="submit">Login</button>

            </form>

        </div>

    </div>

</body>
</html>