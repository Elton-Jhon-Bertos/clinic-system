<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PatientModel;
use CodeIgniter\Controller;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Auth extends Controller
{
    public function login()
    {
        return view('auth/login');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function registerProcess()
    {
        $model = new UserModel();
        $patientModel = new PatientModel();

        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'fullname' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]'
        ]);

        if (!$validation->run($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Generate verification token
        $verificationToken = bin2hex(random_bytes(32));

        $userId = $model->insert([
            'fullname' => $this->request->getPost('fullname'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'patient',
            'email_verified' => 0,
            'verification_token' => $verificationToken,
            'token_expires' => date('Y-m-d H:i:s', strtotime('+24 hours'))
        ]);

        // Auto-create patient record
        $patientModel->insert([
            'user_id' => $userId,
            'fullname' => $this->request->getPost('fullname'),
            'gender' => $this->request->getPost('gender') ?? 'Male'
        ]);

        // Send verification email
        $fullname = $this->request->getPost('fullname');
        $userEmail = $this->request->getPost('email');
        $verificationUrl = base_url('/auth/verify/' . $verificationToken);
        
        $emailMessage = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .button { display: inline-block; padding: 12px 24px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Verify Your Email</h1>
                </div>
                <div class='content'>
                    <p>Hello <strong>{$fullname}</strong>,</p>
                    <p>Thank you for registering with TA3 Clinic System. Please verify your email address by clicking the button below:</p>
                    <p style='text-align: center;'>
                        <a href='{$verificationUrl}' class='button'>Verify Email</a>
                    </p>
                    <p>Or copy and paste this link in your browser:</p>
                    <p style='word-break: break-all; font-size: 12px; color: #666;'>{$verificationUrl}</p>
                    <p><strong>Note:</strong> This verification link will expire in 24 hours.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " TA3 Clinic System. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Send verification email using PHPMailer
        $mail = new PHPMailer(true);
        
        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'bertoseltonjhon@gmail.com';
            $mail->Password = 'ogqv itdt uoif xsjh';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            
            // Email settings
            $mail->setFrom('bertoseltonjhon@gmail.com', 'TA3 Clinic System');
            $mail->addAddress($userEmail, $fullname);
            $mail->Subject = 'Email Verification - TA3 Clinic System';
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            
            $mail->Body = $emailMessage;
            
            $mail->send();
            $emailSent = true;
        } catch (Exception $e) {
            $emailSent = false;
            log_message('error', 'PHPMailer error: ' . $e->getMessage());
        }
        
        // Store email in session for display
        session()->set('verification_email', $userEmail);
        
        // For development: show verification link directly if email fails
        if (!$emailSent) {
            session()->set('verification_link', $verificationUrl);
        }
        
        return view('auth/verify_email');
    }

    public function verify($token = null)
    {
        if (!$token) {
            return redirect()->to('/login')->with('error', 'Invalid verification link.');
        }

        $model = new UserModel();
        $user = $model->where('verification_token', $token)->first();

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Invalid verification link.');
        }

        // Check if token has expired
        if (!empty($user['token_expires'])) {
            $expires = strtotime($user['token_expires']);
            $now = time();
            if ($now > $expires) {
                return redirect()->to('/login')->with('error', 'Verification link has expired. Please request a new one.');
            }
        }

        if ($user['email_verified'] == 1) {
            return redirect()->to('/login')->with('success', 'Your email is already verified. Please login.');
        }

        // Update user as verified
        $model->update($user['user_id'], [
            'email_verified' => 1,
            'verification_token' => null,
            'token_expires' => null
        ]);

        return redirect()->to('/login')->with('success', 'Email verified successfully! You can now login.');
    }

    public function loginProcess()
    {
        $session = session();
        $model = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $model->where('email', $email)->first();

        if ($user) {
            // Check if email is verified (only for new users with verification_token)
            $emailVerified = $user['email_verified'] ?? 1;
            $hasToken = !empty($user['verification_token']);
            
            // Only require verification if user has a verification token (new user)
            if ($hasToken && $emailVerified == 0) {
                return redirect()->back()->with('error', 'Please verify your email first. Check your inbox or spam folder.');
            }

            if (password_verify($password, $user['password'])) {

                $role = strtolower(trim($user['role']));

                $session->set([
                    'user_id' => $user['user_id'],
                    'fullname' => $user['fullname'],
                    'email' => $user['email'],
                    'role' => $role,
                    'isLoggedIn' => true
                ]);

                $session->regenerate();

                // Redirect based on role
                switch ($role) {
                    case 'patient':
                        return redirect()->to('/patient/dashboard');
                    case 'doctor':
                        return redirect()->to('/doctor/dashboard');
                    case 'admin':
                    case 'staff':
                        return redirect()->to('/dashboard');
                    default:
                        return redirect()->to('/dashboard');
                }
            } else {
                return redirect()->back()->with('error', 'Wrong password');
            }
        } else {
            return redirect()->back()->with('error', 'Email not found');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function resendVerification()
    {
        return view('auth/resend_verification');
    }

    public function resendVerificationProcess()
    {
        $email = $this->request->getPost('email');
        
        if (!$email) {
            return redirect()->back()->with('error', 'Please enter your email address.');
        }

        $model = new UserModel();
        $user = $model->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Email not found.');
        }

        if ($user['email_verified'] == 1) {
            return redirect()->to('/login')->with('success', 'This email is already verified. Please login.');
        }

        // Generate new verification token
        $verificationToken = bin2hex(random_bytes(32));
        
        $model->update($user['user_id'], [
            'verification_token' => $verificationToken,
            'token_expires' => date('Y-m-d H:i:s', strtotime('+24 hours'))
        ]);

        $verificationUrl = base_url('/auth/verify/' . $verificationToken);
        
        $emailMessage = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .button { display: inline-block; padding: 12px 24px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Verify Your Email</h1>
                </div>
                <div class='content'>
                    <p>Hello <strong>{$user['fullname']}</strong>,</p>
                    <p>You requested a new verification link. Please verify your email address by clicking the button below:</p>
                    <p style='text-align: center;'>
                        <a href='{$verificationUrl}' class='button'>Verify Email</a>
                    </p>
                    <p>Or copy and paste this link in your browser:</p>
                    <p style='word-break: break-all; font-size: 12px; color: #666;'>{$verificationUrl}</p>
                    <p><strong>Note:</strong> This verification link will expire in 24 hours.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " TA3 Clinic System. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";

        // Send verification email using PHPMailer
        $mail = new PHPMailer(true);
        
        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'bertoseltonjhon@gmail.com';
            $mail->Password = 'ogqv itdt uoif xsjh';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            
            // Email settings
            $mail->setFrom('bertoseltonjhon@gmail.com', 'TA3 Clinic System');
            $mail->addAddress($email, $user['fullname']);
            $mail->Subject = 'Email Verification - TA3 Clinic System';
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            
            $mail->Body = $emailMessage;
            
            $mail->send();
            
            session()->set('verification_email', $email);
            return view('auth/verify_email');
        } catch (Exception $e) {
            log_message('error', 'PHPMailer error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to send verification email. Please try again.');
        }
    }
}
