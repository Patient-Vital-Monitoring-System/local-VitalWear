document.addEventListener('DOMContentLoaded', function() {
  console.log('Login script loaded');
  
  const loginForm = document.getElementById('loginForm');
  const loginBtn = document.getElementById('loginBtn');
  const errorMessage = document.getElementById('errorMessage');
  const successMessage = document.getElementById('successMessage');

  console.log('Elements found:', {
    loginForm: !!loginForm,
    loginBtn: !!loginBtn,
    errorMessage: !!errorMessage,
    successMessage: !!successMessage
  });

  // Check if already logged in - but only if we're not already on login page
  const currentPage = window.location.pathname;
  const isLoginPage = currentPage.includes('index.html') || currentPage === '/local-VitalWear/' || currentPage.endsWith('/');
  
  if (!isLoginPage) {
    const userRole = sessionStorage.getItem('user_role');
    if (sessionStorage.getItem('user_id')) {
      console.log('User already logged in, redirecting...');
      // Redirect based on user role
      switch(userRole) {
        case 'admin':
          window.location.href = '/local-VitalWear/roles/admin/dashboard.php';
          break;
        case 'management':
          window.location.href = '/local-VitalWear/roles/management/dashboard.php';
          break;
        case 'responder':
          window.location.href = '/local-VitalWear/roles/responder/dashboard.php';
          break;
        case 'rescuer':
          window.location.href = '/local-VitalWear/roles/rescuer/dashboard.php';
          break;
        default:
          window.location.href = '/local-VitalWear/roles/responder/dashboard.php';
      }
      return;
    }
  } else {
    console.log('On login page, clearing any invalid session data');
    // Clear any invalid session data when on login page
    const userId = sessionStorage.getItem('user_id');
    if (userId && !sessionStorage.getItem('user_role')) {
      sessionStorage.clear();
    }
  }

  loginForm.addEventListener('submit', async function(e) {
    console.log('Form submitted');
    e.preventDefault();
    console.log('Default prevented');

    // Clear previous messages
    errorMessage.style.display = 'none';
    successMessage.style.display = 'none';

    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;

    // Validate inputs
    if (!email || !password) {
      showError('Please enter both email and password');
      return; 
    }

    // Disable button during request
    loginBtn.disabled = true;
    loginBtn.textContent = 'Signing in...';

    try {
      console.log('Starting login request...');
      console.log('API URL: /local-VitalWear/api/auth/login.php');
      
      const formData = new FormData();
      formData.append('email', email);
      formData.append('password', password);

      console.log('Sending request with data:', {email, password: '***'});

      const response = await fetch('/local-VitalWear/api/auth/login.php', {
        method: 'POST',
        body: formData
      });

      console.log('Response received:', response.status, response.statusText);
      console.log('Response headers:', response.headers);

      const data = await response.json();
      console.log('Response data:', data);

      if (data.status === 'success') {
        // Store session data
        sessionStorage.setItem('user_id', data.user_id);
        sessionStorage.setItem('user_name', data.user_name);
        sessionStorage.setItem('user_role', data.user_role);

        // Sync with PHP session
        try {
          const formData = new FormData();
          formData.append('user_id', data.user_id);
          formData.append('user_name', data.user_name);
          formData.append('user_role', data.user_role);
          
          await fetch('/local-VitalWear/api/auth/session_bridge.php', {
            method: 'POST',
            body: formData
          });
        } catch (error) {
          console.warn('Session sync failed:', error);
        }

        successMessage.style.display = 'block';
        
        // Redirect based on user role
        setTimeout(() => {
          switch(data.user_role) {
            case 'admin':
              window.location.href = '/local-VitalWear/roles/admin/dashboard.php';
              break;
            case 'management':
              window.location.href = '/local-VitalWear/roles/management/dashboard.php';
              break;
            case 'responder':
              window.location.href = '/local-VitalWear/roles/responder/dashboard.php';
              break;
            case 'rescuer':
              window.location.href = '/local-VitalWear/roles/rescuer/dashboard.php';
              break;
            default:
              window.location.href = '/local-VitalWear/roles/responder/dashboard.php';
          }
        }, 1000);
      } else if (data.status === 'empty') {
        showError('Please enter both email and password');
      } else if (data.status === 'invalid') {
        showError('Invalid email or password');
      } else {
        showError('Login failed. Please try again.');
      }
    } catch (error) {
      console.error('Login error:', error);
      console.error('Error details:', {
        message: error.message,
        stack: error.stack
      });
      
      // Check if it's a network error
      if (error.message.includes('fetch') || error.message.includes('network')) {
        showError('Network error. Please check your internet connection and try again.');
      } else if (error.message.includes('Failed to fetch')) {
        showError('Connection error. Please check if the server is running and try again.');
      } else {
        showError('Connection error. Please check if the server is running.');
      }
    } finally {
      loginBtn.disabled = false;
      loginBtn.textContent = 'Sign In';
    }
  });

  function showError(message) {
    errorMessage.textContent = message;
    errorMessage.style.display = 'block';
  }
});

