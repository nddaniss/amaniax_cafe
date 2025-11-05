
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Amaniax Café</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8b8d3;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .container {
      display: flex;
      background-color: #f8b8d3;
      border-radius: 20px;
      padding: 40px;
      width: 900px;
      box-shadow: 0 0 20px rgba(0,0,0,0.2);
    }
    .image-section img {
      width: 380px;
      height: 500px;
      border-radius: 20px;
      object-fit: cover;
    }
    .form-section {
      flex: 1;
      padding: 20px 40px;
      color: #5c4033;
    }
    h1 {
      font-size: 40px;
      font-weight: 600;
      margin-bottom: 10px;
    }
    h2 {
      font-size: 28px;
      margin-bottom: 25px;
    }
    input {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-size: 16px;
    }
    .btn-login, .btn-view {
      display: block;
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }
    .btn-login {
      background-color: #ffe6e6;
      color: #5c4033;
      font-weight: bold;
    }
    .btn-login:hover {
      background-color: #fcdede;
    }
    .btn-view {
      background-color: white;
      color: #5c4033;
      font-weight: bold;
    }
    .btn-view:hover {
      background-color: #fff4f4;
    }
    .forgot {
      text-align: right;
      font-size: 14px;
      color: #5c4033;
      margin-bottom: 20px;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="image-section">
      <img src="{{ asset('images/cafe.jpg') }}" alt="Cafe Interior">
    </div>

    <div class="form-section">
      <h1>Amaniax Cafe's Login Page</h1>

      <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <a href="#" class="forgot">Forgot password?</a>
        <button type="submit" class="btn-login">LOGIN</button>
      </form>

      <a href="{{ route('menu') }}" class="btn-view">VIEW MENU WITHOUT LOGIN</a>
    </div>
  </div>
</body>
</html>
