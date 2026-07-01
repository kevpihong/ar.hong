<?php
include("root/header.php");
include 'Config/conect.php';
$selectName = "SELECT store_name FROM tbl_store_infor WHERE id = 1";
$resultName = mysqli_query($conn, $selectName);
$storeName = "ពូហុងម៉ាត";
if ($resultName && mysqli_num_rows($resultName) > 0) {
    $row = mysqli_fetch_assoc($resultName);
    $storeName = $row['store_name'];
}
?>
<style>
    body {
        width: 100%;
        padding: 0;
        margin: 0;
        background: #f3f4fb;
    }

    .navbar-custom {
        background: linear-gradient(135deg, #342c5d 0%, #4f448e 100%);
        padding: 0.85rem 1.5rem;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.14);
        min-height: 72px;
    }

    .navbar-custom .navbar-brand {
        color: #ffffff;
        font-weight: 700;
        font-size: 1.3rem;
        letter-spacing: 0.08em;
        margin-left: 8px;
        transition: color 0.25s ease;
    }

    .navbar-custom .navbar-brand:hover {
        color: #e8e8ff;
        text-decoration: none;
    }

    .navbar-custom .nav-link {
        color: #eef0ff;
        padding: 0.55rem 0.85rem;
        font-weight: 500;
        transition: all 0.25s ease;
    }

    .navbar-custom .nav-link:hover,
    .navbar-custom .nav-link:focus {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.12);
        border-radius: 0.45rem;
    }

    .navbar-nav .icon-button {
        color: #ffffff;
        padding: 0.55rem;
        margin: 0 0.25rem;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.18);
        transition: all 0.25s ease;
        background: rgba(255, 255, 255, 0.06);
    }

    .navbar-nav .icon-button:hover {
        background-color: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }

    .notification-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        background: #ff5f6d;
        color: white;
        border-radius: 50%;
        padding: 0.2rem 0.45rem;
        font-size: 0.7rem;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.15);
    }

    .language-select {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #ffffff;
        padding: 0.45rem 0.9rem;
        border-radius: 0.5rem;
        margin-left: 1rem;
        min-width: 110px;
    }

    .language-select option {
        background: #342c5d;
        color: #ffffff;
    }

    .navbar-toggler {
        border-color: rgba(255, 255, 255, 0.35);
    }

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 32 32' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba(255,255,255,0.85)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 8h24M4 16h24M4 24h24'/%3E%3C/svg%3E");
    }

    .right-icons {
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .container-fluid {
        align-items: center;
    }
</style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><?php echo $storeName; ?></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="right-icons">
                    <!-- Notification Icon -->
                    <a href="#" class="icon-button position-relative">
                        <i class="fas fa-bell" style="color: white;"></i>
                        <!-- <span class="notification-badge">3</span> -->
                    </a>
                    <!-- Language Selector -->
                    <select class="language-select">
                        <option value="en">English</option>
                        <option value="KH">Khmer</option>
                    </select>
                    <a href="view/Login/confirmlogout.php" target="content" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>

    <script>
 

    function showLoginModal() {
        Swal.fire({
            title: 'Login',
            html: `
                <form id="loginForm" class="text-start">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </form>
            `,
            showCancelButton: true,
            confirmButtonText: 'Login',
            cancelButtonText: 'Cancel',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                const username = document.getElementById('username').value;
                const password = document.getElementById('password').value;
                
                if (!username || !password) {
                    Swal.showValidationMessage('Please fill in all fields');
                    return false;
                }

                const formData = new FormData();
                formData.append('username', username);
                formData.append('password', password);
                formData.append('csrf_token', '<?php echo $_SESSION['csrf_token'] ?? ''; ?>');

                return fetch('/PHP8/HR_SYSTEM/action/Login/login.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'error') {
                        throw new Error(data.message);
                    }
                    return data;
                })
                .catch(error => {
                    Swal.showValidationMessage(error.message);
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Success!',
                    text: 'Login successful',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            }
        });
    }

    function showProfileModal() {
        Swal.fire({
            title: 'User Profile',
            html: `
                <div class="text-start">
                    <p><strong>Username:</strong> <?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['username']) : ''; ?></p>
                    <p><strong>Role:</strong> <?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['role']) : ''; ?></p>
                </div>
            `,
            confirmButtonText: 'Close'
        });
    }
    </script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</body>
</html>