<?php
// VitalWear Login Page - PHP Entry Point
// This file serves as the main entry point for the hosting service
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VitalWear - Login</title>
  <link rel="stylesheet" href="assets/css/styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/96e37b53f1.js"></script>
  <style>
    /* VitalWear Soft UI Design System */
    :root {
        --deep-hospital-blue: #0A2A55;
        --medical-cyan: #00B6CC;
        --trust-blue: #0A85CC;
        --health-green: #2EDBB3;
        --clinical-white: #F0F4F8;
        --system-gray: #A9B7C6;
        --surface: #ffffff;
        --radius: 12px;
        --radius-lg: 16px;
        --radius-xl: 24px;
        --shadow-sm: 0 2px 4px rgba(10, 42, 85, 0.06);
        --shadow: 0 4px 12px rgba(10, 42, 85, 0.08);
        --shadow-md: 0 8px 24px rgba(10, 42, 85, 0.12);
        --shadow-lg: 0 20px 60px rgba(10, 42, 85, 0.15);
    }

    body {
        margin: 0;
        padding: 0;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background: linear-gradient(135deg, var(--clinical-white) 0%, #e8f4f8 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    /* Background decoration */
    body::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(0, 182, 204, 0.1) 0%, transparent 70%);
        animation: float 20s ease-in-out infinite;
    }

    body::after {
        content: '';
        position: absolute;
        bottom: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(10, 133, 204, 0.08) 0%, transparent 70%);
        animation: float 25s ease-in-out infinite reverse;
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(30px, -30px) rotate(120deg); }
        66% { transform: translate(-20px, 20px) rotate(240deg); }
    }

    .login-page {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 440px;
        padding: 20px;
    }

    .login-container {
        background: var(--surface);
        padding: 48px 40px;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-lg);
        border: 1px solid rgba(169, 183, 198, 0.2);
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .login-container:hover {
        transform: translateY(-2px);
        box-shadow: 0 25px 50px -12px rgba(10, 42, 85, 0.25);
    }

    .login-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--medical-cyan) 0%, var(--trust-blue) 50%, var(--deep-hospital-blue) 100%);
    }

    .login-logo {
        text-align: center;
        margin-bottom: 32px;
        animation: fadeInDown 0.8s ease;
    }

    .login-logo img {
        width: 100px;
        height: 100px;
        margin-bottom: 24px;
        border-radius: 50%;
        padding: 10px;
        background: linear-gradient(135deg, var(--medical-cyan) 0%, var(--trust-blue) 100%);
        transition: all 0.3s ease;
    }

    .login-logo img:hover {
        transform: rotate(360deg) scale(1.1);
    }

    .login-logo h1 {
        color: var(--deep-hospital-blue);
        font-size: 32px;
        font-weight: 800;
        margin: 0;
        margin-bottom: 8px;
        background: linear-gradient(135deg, var(--medical-cyan) 0%, var(--trust-blue) 50%, var(--deep-hospital-blue) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-logo p {
        color: var(--system-gray);
        font-size: 16px;
        margin: 0;
    }

    .form-group {
        margin-bottom: 24px;
        animation: fadeInUp 0.8s ease forwards;
        opacity: 0;
    }

    .form-group:nth-child(1) { animation-delay: 0.2s; }
    .form-group:nth-child(2) { animation-delay: 0.4s; }
    .form-group:nth-child(3) { animation-delay: 0.6s; }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-group label {
        display: block;
        color: var(--deep-hospital-blue);
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .input-wrapper {
        position: relative;
    }

    .input-wrapper i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--system-gray);
        font-size: 18px;
    }

    .form-control {
        width: 100%;
        padding: 16px 16px 16px 48px;
        border: 2px solid var(--system-gray);
        border-radius: var(--radius);
        font-size: 16px;
        font-family: inherit;
        transition: all 0.3s ease;
        background: var(--clinical-white);
        box-sizing: border-box;
        color: var(--deep-hospital-blue);
    }

    .form-control::placeholder {
        color: var(--system-gray);
        opacity: 0.7;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--medical-cyan);
        box-shadow: 0 0 0 4px rgba(0, 182, 204, 0.1);
        transform: translateY(-1px);
    }

    .form-control:hover {
        border-color: var(--trust-blue);
    }

    .login-btn {
        width: 100%;
        padding: 18px 24px;
        background: linear-gradient(135deg, var(--medical-cyan) 0%, var(--trust-blue) 100%);
        color: white;
        border: none;
        border-radius: var(--radius-lg);
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        position: relative;
        overflow: hidden;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .login-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .login-btn:hover::before {
        left: 100%;
    }

    .login-btn:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    .login-btn:active {
        transform: translateY(-1px);
    }

    .login-btn:disabled {
        background: linear-gradient(135deg, var(--system-gray) 0%, #8b95a7 100%);
        cursor: not-allowed;
        transform: none;
        box-shadow: var(--shadow-sm);
    }

    .error-message {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.1) 100%);
        color: #dc2626;
        padding: 16px 20px;
        border-radius: var(--radius);
        margin-bottom: 24px;
        text-align: center;
        display: none;
        font-weight: 500;
        border: 1px solid rgba(239, 68, 68, 0.3);
        animation: slideDown 0.3s ease;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.1);
    }

    .success-message {
        background: linear-gradient(135deg, rgba(46, 219, 179, 0.15) 0%, rgba(16, 185, 129, 0.1) 100%);
        color: var(--health-green);
        padding: 16px 20px;
        border-radius: var(--radius);
        margin-bottom: 24px;
        text-align: center;
        display: none;
        font-weight: 500;
        border: 1px solid rgba(46, 219, 179, 0.3);
        animation: slideDown 0.3s ease;
        box-shadow: 0 4px 12px rgba(46, 219, 179, 0.1);
    }

    .loading-spinner {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .loading-spinner i {
        font-size: 16px;
    }

    .btn-text {
        transition: opacity 0.3s ease;
    }

    .login-btn:disabled .btn-text {
        opacity: 0.7;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive Design */
    @media (max-width: 480px) {
        .login-container {
            padding: 40px 24px;
            margin: 20px;
        }
        
        .login-logo h1 {
            font-size: 28px;
        }

        .login-logo img {
            width: 80px;
            height: 80px;
        }

        .form-control {
            padding: 14px 14px 14px 44px;
            font-size: 16px;
        }

        .login-btn {
            padding: 16px 20px;
            font-size: 15px;
        }
    }

    @media (max-width: 320px) {
        .login-container {
            padding: 30px 20px;
            margin: 10px;
        }

        .login-logo h1 {
            font-size: 24px;
        }

        .form-control {
            padding: 12px 12px 12px 40px;
        }
    }
  </style>
</head>
<body>
  <div class="login-page">
    <div class="login-container">
      <div class="login-logo">
        <img src="assets/logo.png" alt="VitalWear Logo" style="width: 100px; height: 100px; margin-bottom: 24px;">
        <h1>VitalWear</h1>
        <p>Sign in to continue</p>
      </div>
      
      <div id="errorMessage" class="error-message"></div>
      <div id="successMessage" class="success-message">Login successful! Redirecting...</div>
      
      <form id="loginForm">
        <div class="form-group">
          <label for="email">Email Address</label>
          <div class="input-wrapper">
            <i class="fa fa-envelope"></i>
            <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
          </div>
        </div>
        
        <div class="form-group">
          <label for="password">Password</label>
          <div class="input-wrapper">
            <i class="fa fa-lock"></i>
            <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
          </div>
        </div>
        
        <button type="submit" class="login-btn" id="loginBtn">
          <span class="btn-text">Sign In</span>
          <div class="loading-spinner" style="display: none;">
            <i class="fa fa-spinner fa-spin"></i>
          </div>
        </button>
      </form>
    </div>
  </div>

  <script src="assets/js/login.js"></script>
</body>
</html>
