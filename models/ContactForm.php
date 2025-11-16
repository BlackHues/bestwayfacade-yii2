<?php

namespace app\models;

use Yii;
use yii\base\Model;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * ContactForm is the model behind the contact form.
 */
class ContactForm extends Model
{
    public $name;
    public $email;
    public $phone;
    public $message;
    public $verifyCode;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // name, email, phone, message are required
            [['name', 'email', 'phone', 'message'], 'required'],
            // email has to be a valid email address
            ['email', 'email'],
        ];
    }

    /**
     * @return array customized attribute labels
     */
    public function attributeLabels()
    {
        return [
            'verifyCode' => 'Verification Code',
            'name' => 'Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'message' => 'Message',
        ];
    }

    /**
     * Sends an email to the specified email address using the information collected by this model.
     * @param string $email the target email address
     * @return bool whether the model passes validation
     */
    public function contact($email)
    {
        if ($this->validate()) {
            $mail = new PHPMailer(true);

            try {
                //Server settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'arjunh2194@gmail.com';
                $mail->Password = 'even ayae yrim loki';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                // Recipients
                $mail->setFrom($this->email, $this->name);
                $mail->addAddress($email);

                // Content
                $mail->isHTML(true);
                $mail->Subject = "New Message from {$this->name}";
                $mail->Body = "
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; color: #333; }
                            h2 { color: #0056b3; }
                            p { font-size: 14px; line-height: 1.6; }
                        </style>
                    </head>
                    <body>
                        <h2>New Contact Form Submission</h2>
                        <hr>
                        <p><strong>Name:</strong> {$this->name}</p>
                        <p><strong>Email:</strong> {$this->email}</p>
                        <p><strong>Phone:</strong> {$this->phone}</p>
                        <p><strong>Message:</strong> {$this->message}</p>
                        <hr>
                    </body>
                    </html>
                ";

                $mail->send();
                return true;
            } catch (Exception $e) {
                Yii::error("Mailer Error: {$mail->ErrorInfo}", 'contact');
                return false;
            }
        }
        return false;
    }
}

