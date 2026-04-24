<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email - TA3 Clinic System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            padding: 40px 30px;
            text-align: center;
        }

        .header-icon {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header-icon svg {
            width: 40px;
            height: 40px;
            color: #4CAF50;
        }

        .header h1 {
            color: white;
            font-size: 24px;
            font-weight: 600;
        }

        .content {
            padding: 40px 30px;
            text-align: center;
        }

        .content p {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .email-display {
            background: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            font-family: monospace;
            color: #333;
            font-size: 14px;
            word-break: break-all;
        }

        .instructions {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            text-align: left;
        }

        .instructions h3 {
            color: #856404;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .instructions ul {
            margin: 0;
            padding-left: 20px;
            color: #856404;
            font-size: 14px;
        }

        .instructions li {
            margin-bottom: 5px;
        }

        .btn {
            display: inline-block;
            padding: 14px 30px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn:hover {
            background: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(76, 175, 80, 0.4);
        }

        .footer {
            padding: 20px 30px;
            background: #f9f9f9;
            text-align: center;
            border-top: 1px solid #eee;
        }

        .footer p {
            color: #999;
            font-size: 13px;
        }

        .footer a {
            color: #4CAF50;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
            <h1>Verification Email Sent!</h1>
        </div>
        
        <div class="content">
            <p>Thank you for registering with <strong>TA3 Clinic System</strong>.</p>
            
            <p>We've sent a verification link to your email address:</p>
            
            <div class="email-display">
                <?= session()->get('verification_email') ?? 'your email' ?>
            </div>
            
            <?php if (session()->get('verification_link')): ?>
            <div class="instructions">
                <h3>🔗 Verification Link (for testing):</h3>
                <p style="word-break: break-all; font-size: 12px; color: #666; margin: 10px 0;">
                    <?= session()->get('verification_link') ?>
                </p>
                <p><strong>Click the link above to verify your email.</strong></p>
            </div>
            <?php endif; ?>
            
            <div class="instructions">
                <h3>📧 Next Steps:</h3>
                <ul>
                    <li>Check your <strong>inbox</strong> for the verification email</li>
                    <li>If not found, check your <strong>spam/junk</strong> folder</li>
                    <li>Click the verification link in the email</li>
                    <li>After verification, return here to login</li>
                </ul>
            </div>
            
            <p>The verification link will expire in <strong>24 hours</strong>.</p>
            
            <a href="<?= base_url('/login') ?>" class="btn">Back to Login</a>
        </div>
        
        <div class="footer">
            <p>Didn't receive the email? <a href="<?= base_url('/auth/resend-verification') ?>">Resend verification</a></p>
        </div>
    </div>
</body>
</html>