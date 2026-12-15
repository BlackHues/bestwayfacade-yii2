<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\helpers\Html;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * ContactForm — Structured Inquiry Form with Multi-Layer Anti-Spam Protection.
 */
class ContactForm extends Model
{
    public $name;
    public $email;
    public $phone;
    public $service_type;
    public $project_type;
    public $project_location;
    public $timeline;
    public $message; // Optional brief notes (URLs & spam phrases blocked)

    // Anti-spam fields
    public $website;        // Honeypot (must stay empty)
    public $form_token;     // Signed timestamp token
    public $human_answer;   // Server-side session math check

    public static function getServiceOptions(): array
    {
        return [
            'Curtainwall Systems' => 'Aluminium Glazed Curtainwall Systems',
            'Doors & Windows' => 'Aluminium Glazed Doors & Windows',
            'ACP Cladding Works' => 'ACP / Metal Cladding Works',
            'Glass Partitions & Handrails' => 'Frameless Glass Partitions & Handrails',
            'Skylights & Canopies' => 'Aluminium Skylights & Canopies',
            'Spider Glazing' => 'Spider Glazing Systems',
            'Louvers & Decorative Metal' => 'Aluminium Louvers & Decorative Works',
            'Fire-Rated & Acoustic' => 'Fire-Rated / Soundproof Systems',
            'Other Facade Works' => 'Other Custom Facade Solutions',
        ];
    }

    public static function getProjectTypeOptions(): array
    {
        return [
            'Commercial Tower / Office' => 'Commercial Tower / Office',
            'Residential Villa / Compound' => 'Residential Villa / Compound',
            'Retail / Showroom / Hotel' => 'Retail / Showroom / Hospitality',
            'Industrial / Warehouse' => 'Industrial / Warehouse',
            'Renovation / Fit-out' => 'Renovation / Facade Upgrade',
        ];
    }

    public static function getLocationOptions(): array
    {
        return [
            'Dubai' => 'Dubai, UAE',
            'Sharjah' => 'Sharjah, UAE',
            'Abu Dhabi' => 'Abu Dhabi, UAE',
            'Ajman / Northern Emirates' => 'Ajman / Northern Emirates, UAE',
            'Other GCC' => 'Other GCC Country',
        ];
    }

    public static function getTimelineOptions(): array
    {
        return [
            'Immediate (Within 1 Month)' => 'Immediate (Within 1 Month)',
            '1 - 3 Months' => '1 – 3 Months',
            '3 - 6 Months' => '3 – 6 Months',
            'Planning / Tender Stage' => 'Planning / Tender Stage',
        ];
    }

    /**
     * Generate a fresh math challenge stored in session.
     */
    public static function generateHumanChallenge(): string
    {
        $a = random_int(2, 9);
        $b = random_int(1, 9);
        Yii::$app->session->set('contact_human_answer', (string)($a + $b));
        return "{$a} + {$b}";
    }

    /**
     * Create a signed timestamp token so bots cannot submit in < 3 seconds.
     */
    public static function generateFormToken(): string
    {
        $ts = time();
        $secret = Yii::$app->request->cookieValidationKey ?: 'bestway-facade-guard';
        $sig = hash_hmac('sha256', (string)$ts, $secret);
        return $ts . '.' . $sig;
    }

    public function rules()
    {
        return [
            [['name', 'email', 'phone', 'service_type', 'project_type', 'project_location', 'timeline', 'human_answer'], 'required'],
            [['name', 'email', 'phone', 'message', 'human_answer'], 'trim'],

            // Name: letters, spaces, dots, hyphens only (2-80 chars)
            ['name', 'string', 'min' => 2, 'max' => 80],
            ['name', 'match', 'pattern' => '/^[a-zA-Z\s.\'-]{2,80}$/', 'message' => 'Please enter a valid full name.'],

            // Email validation (strict format + valid domain + MX record check)
            ['email', 'email'],
            ['email', 'string', 'min' => 6, 'max' => 120],
            ['email', 'match', 'pattern' => '/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,10}$/', 'message' => 'Please enter a valid email address.'],
            ['email', 'validateEmailDomain'],

            // Strict UAE Phone validation (mobile 050/052/054/055/056/058 or landline 02/03/04/06/07/09)
            ['phone', 'validateRealPhone'],

            // Strict whitelist for dropdowns (bots cannot inject arbitrary text)
            ['service_type', 'in', 'range' => array_keys(self::getServiceOptions())],
            ['project_type', 'in', 'range' => array_keys(self::getProjectTypeOptions())],
            ['project_location', 'in', 'range' => array_keys(self::getLocationOptions())],
            ['timeline', 'in', 'range' => array_keys(self::getTimelineOptions())],

            // Optional brief notes: max 300 chars, no URLs or spam phrases
            ['message', 'string', 'max' => 300],
            ['message', 'validateNoSpam'],

            // Anti-spam validators
            ['website', 'validateHoneypot', 'skipOnEmpty' => false],
            ['form_token', 'validateFormTiming', 'skipOnEmpty' => false],
            ['human_answer', 'validateHumanAnswer'],
        ];
    }

    public function validateHoneypot($attribute)
    {
        if (!empty($this->$attribute)) {
            $this->addError($attribute, 'Spam detected.');
        }
    }

    public function validateFormTiming($attribute)
    {
        $val = (string)$this->$attribute;
        if (strpos($val, '.') === false) {
            $this->addError($attribute, 'Session expired. Please reload and try again.');
            return;
        }
        [$ts, $sig] = explode('.', $val, 2);
        $secret = Yii::$app->request->cookieValidationKey ?: 'bestway-facade-guard';
        $expected = hash_hmac('sha256', $ts, $secret);
        if (!hash_equals($expected, $sig)) {
            $this->addError($attribute, 'Invalid form submission. Please reload the page.');
            return;
        }
        $elapsed = time() - (int)$ts;
        if ($elapsed < 3) {
            $this->addError($attribute, 'Please take a moment to review your inquiry before submitting.');
        } elseif ($elapsed > 7200) {
            $this->addError($attribute, 'Form expired. Please refresh the page and submit again.');
        }
    }

    public function validateHumanAnswer($attribute)
    {
        $expected = Yii::$app->session->get('contact_human_answer');
        if ($expected === null || trim((string)$this->$attribute) !== (string)$expected) {
            $this->addError($attribute, 'Incorrect human verification answer. Please try again.');
        }
    }

    public function validateRealPhone($attribute)
    {
        // Strip spaces, dashes, parentheses
        $clean = preg_replace('/[\s\-().]+/', '', (string)$this->$attribute);

        // Normalize leading 00971 -> +971, 971 -> +971, 0X -> +971X
        if (strpos($clean, '00971') === 0) {
            $normalized = '+971' . substr($clean, 5);
        } elseif (strpos($clean, '+971') === 0) {
            $normalized = $clean;
        } elseif (strpos($clean, '971') === 0 && strlen($clean) >= 11) {
            $normalized = '+' . $clean;
        } elseif (strpos($clean, '0') === 0) {
            $normalized = '+971' . substr($clean, 1);
        } else {
            $this->addError($attribute, 'Please enter a valid UAE phone number (e.g. +971 50 123 4567 or 050 123 4567).');
            return;
        }

        // Valid UAE mobile (+971 50/52/54/55/56/58 + 7 digits) or UAE landline (+971 2/3/4/6/7/9 + 7 digits)
        $isUaeMobile = preg_match('/^\+971(50|52|54|55|56|58)\d{7}$/', $normalized);
        $isUaeLandline = preg_match('/^\+971[234679]\d{7}$/', $normalized);

        if (!$isUaeMobile && !$isUaeLandline) {
            $this->addError($attribute, 'Please enter a valid UAE mobile (050/052/054/055/056/058) or landline (+971 4/6/2...) number.');
            return;
        }

        // Block fake repeated or sequential subscriber digits (e.g. 050 0000000, 050 1234567)
        $subscriber = substr($normalized, -7);
        if (preg_match('/^(\d)\1{6}$/', $subscriber) || $subscriber === '1234567' || $subscriber === '7654321') {
            $this->addError($attribute, 'Please enter your real UAE contact number.');
            return;
        }

        // Store nicely formatted UAE number
        $this->$attribute = $normalized;
    }

    public function validateEmailDomain($attribute)
    {
        $parts = explode('@', strtolower((string)$this->$attribute));
        if (count($parts) !== 2) {
            return;
        }
        $domain = $parts[1];
        $blockedDomains = [
            'mailinator.com', 'guerrillamail.com', 'guerrillamail.net', 'tempmail.com',
            'temp-mail.org', '10minutemail.com', 'yopmail.com', 'trashmail.com',
            'sharklasers.com', 'maildrop.cc', 'dispostable.com', 'fakeinbox.com',
            'getnada.com', 'throwawaymail.com', 'example.com', 'test.com',
        ];
        if (in_array($domain, $blockedDomains, true)) {
            $this->addError($attribute, 'Disposable or test email addresses are not accepted. Please enter a real email.');
            return;
        }

        // Verify domain has valid MX or A DNS record (blocks completely fake/non-existent domains)
        if (function_exists('checkdnsrr') && !@checkdnsrr($domain, 'MX') && !@checkdnsrr($domain, 'A')) {
            $this->addError($attribute, 'This email domain does not appear to exist. Please check your email address.');
        }
    }

    public function validateNoSpam($attribute)
    {
        $text = strtolower((string)$this->$attribute);
        if ($text === '') {
            return;
        }
        if (preg_match('/(https?:\/\/|www\.|\.[a-z]{2,4}\/)/i', $text)) {
            $this->addError($attribute, 'Links are not allowed in project notes.');
            return;
        }
        $spamKeywords = ['earn $', 'read the news', 'crypto', 'bitcoin', 'casino', 'viagra', 'seo service', 'backlink', 'purchase manager', 'import purchase', 'traders buying'];
        foreach ($spamKeywords as $kw) {
            if (strpos($text, $kw) !== false) {
                $this->addError($attribute, 'Your message appears to be promotional spam and cannot be submitted.');
                return;
            }
        }
    }

    public function attributeLabels()
    {
        return [
            'name' => 'Full Name',
            'email' => 'Email Address',
            'phone' => 'Phone / WhatsApp Number',
            'service_type' => 'Required Service / System',
            'project_type' => 'Project Type',
            'project_location' => 'Project Location',
            'timeline' => 'Estimated Timeline',
            'message' => 'Brief Project Notes (Optional)',
            'human_answer' => 'Human Verification',
        ];
    }

    /**
     * Sends a clean, escaped HTML email using the authenticated SMTP account + Reply-To.
     */
    public function contact($toEmail)
    {
        if (!$this->validate()) {
            return false;
        }

        // Clear used challenge immediately to prevent replay
        Yii::$app->session->remove('contact_human_answer');

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'arjunh2194@gmail.com';
            $mail->Password = 'even ayae yrim loki';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Use authenticated SMTP sender + Reply-To client (prevents spoofing/DMARC drops)
            $mail->setFrom('arjunh2194@gmail.com', 'Bestway Facade Website');
            $mail->addReplyTo($this->email, $this->name);
            $mail->addAddress($toEmail);

            $safeName = Html::encode($this->name);
            $safeEmail = Html::encode($this->email);
            $safePhone = Html::encode($this->phone);
            $safeService = Html::encode($this->service_type);
            $safeProjectType = Html::encode($this->project_type);
            $safeLocation = Html::encode($this->project_location);
            $safeTimeline = Html::encode($this->timeline);
            $safeNotes = $this->message ? nl2br(Html::encode($this->message)) : '<em>None provided</em>';

            $mail->isHTML(true);
            $mail->Subject = "Website Inquiry: {$safeService} ({$safeLocation}) — {$safeName}";
            $mail->Body = "
                <html>
                <body style='font-family: Arial, sans-serif; color: #1f2937; line-height: 1.6;'>
                    <div style='max-width: 600px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden;'>
                        <div style='background: #0E4DA4; color: #ffffff; padding: 20px 24px;'>
                            <h2 style='margin: 0; font-size: 20px;'>New Verified Project Inquiry</h2>
                        </div>
                        <div style='padding: 24px;'>
                            <p><strong>Name:</strong> {$safeName}</p>
                            <p><strong>Email:</strong> {$safeEmail}</p>
                            <p><strong>Phone:</strong> {$safePhone}</p>
                            <hr style='border: none; border-top: 1px solid #e5e7eb; margin: 16px 0;'>
                            <p><strong>Service Needed:</strong> {$safeService}</p>
                            <p><strong>Project Type:</strong> {$safeProjectType}</p>
                            <p><strong>Location:</strong> {$safeLocation}</p>
                            <p><strong>Timeline:</strong> {$safeTimeline}</p>
                            <p><strong>Brief Notes:</strong><br>{$safeNotes}</p>
                        </div>
                    </div>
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
}
