<?php
$user = [
    'username' => 'Boa',
    'realname' => 'Boaria Momus',
    'email' => 'Boaria19/9@gmail.com',
    'phone' => '095*******',
    'status' => 'user',
    'profile_pic' => 'Images/01.png', // URL รูปภาพตัวอย่าง
    'description' => 'test',
    'social' => [
        'facebook' => 'Boaria Momus',
        'twitter' => 'Boaria Momus',
        'instagram' => 'Boaria Momus'
    ]
];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>         
    <div class="main-container">
        <h1>Your Profile</h1>
        <div class="profile-grid">
            <div class="profile-left">
                <div class="card profile-card">
                    <img src="<?php echo htmlspecialchars($user['profile_pic']); ?>" alt="Profile Picture" class="profile-img">
                    <h2><?php echo htmlspecialchars($user['username']); ?></h2>
                    <p class="user-status"><?php echo htmlspecialchars($user['status']); ?></p>
                    <div class="upload-section">
                        <input type="file" id="file-upload" class="file-input">
                        <label for="file-upload" class="file-label">Choose File</label>
                        <button class="upload-btn">Upload</button>
                    </div>
                </div>

                <div class="card social-card">
                    <ul>
                        <li>
                            <i class="fab fa-facebook-square social-icon"></i>
                            <span><?php echo htmlspecialchars($user['social']['facebook']); ?></span>
                            <div class="actions">
                                <i class="fas fa-pencil-alt"></i>
                                <i class="fas fa-trash-alt"></i>
                            </div>
                        </li>
                        <li>
                            <i class="fab fa-twitter-square social-icon"></i>
                            <span><?php echo htmlspecialchars($user['social']['twitter']); ?></span>
                            <div class="actions">
                                <i class="fas fa-pencil-alt"></i>
                                <i class="fas fa-trash-alt"></i>
                            </div>
                        </li>
                        <li>
                            <i class="fab fa-instagram-square social-icon"></i>
                            <span><?php echo htmlspecialchars($user['social']['instagram']); ?></span>
                            <div class="actions">
                                <i class="fas fa-pencil-alt"></i>
                                <i class="fas fa-trash-alt"></i>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="profile-right">
                <div class="card info-card">
                    <div class="info-item">
                        <span class="label">Username</span>
                        <span class="value"><?php echo htmlspecialchars($user['username']); ?></span>
                        <i class="fas fa-pencil-alt action-icon"></i>
                    </div>
                    <div class="info-item">
                        <span class="label">Realname</span>
                        <span class="value"><?php echo htmlspecialchars($user['realname']); ?></span>
                        <i class="fas fa-pencil-alt action-icon"></i>
                    </div>
                    <div class="info-item">
                        <span class="label">Email</span>
                        <span class="value"><?php echo htmlspecialchars($user['email']); ?></span>
                        <i class="fas fa-pencil-alt action-icon"></i>
                    </div>
                    <div class="info-item">
                        <span class="label">Phone</span>
                        <span class="value"><?php echo htmlspecialchars($user['phone']); ?></span>
                        <i class="fas fa-pencil-alt action-icon"></i>
                    </div>
                </div>
   
                <div class="card description-card">
                    <h3>Description</h3>
                    <div class="description-content">
                        <p><?php echo htmlspecialchars($user['description']); ?></p>
                        <div class="actions">
                            <i class="fas fa-pencil-alt"></i>
                            <i class="fas fa-trash-alt"></i>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <p></p>
        <p></p>
         <div class="top-nav">
        <a href="javascript:history.back()" class="nav-btn back-btn">
            <i class="fas fa-arrow-left"></i> ย้อนกลับ
        </a>
        <a href="/logout.php" class="nav-btn logout-btn">
            ออกจากระบบ <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>
    </div>
</body>
</html>