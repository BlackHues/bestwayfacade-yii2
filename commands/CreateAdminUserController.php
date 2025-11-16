<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use app\models\User;

/**
 * Command to create admin user
 */
class CreateAdminUserController extends Controller
{
    /**
     * Create admin user
     * Usage: php yii create-admin-user
     */
    public function actionIndex($password = 'admin123')
    {
        echo "Creating admin user...\n";
        
        $username = 'admin';
        $email = 'admin@bestwayfc.com';
        
        // Check if user already exists
        $user = User::findOne(['username' => $username]);
        
        if ($user) {
            echo "User '$username' already exists!\n";
            echo "Updating password...\n";
            
            $user->setPassword($password);
            if ($user->save()) {
                echo "✓ Password updated successfully!\n";
                echo "\nLogin credentials:\n";
                echo "Username: $username\n";
                echo "Password: $password\n";
            } else {
                echo "✗ Failed to update password.\n";
                print_r($user->errors);
            }
        } else {
            // Create new user
            $user = new User();
            $user->username = $username;
            $user->email = $email;
            $user->setPassword($password);
            $user->generateAuthKey();
            $user->status = User::STATUS_ACTIVE;
            $user->created_at = time();
            $user->updated_at = time();
            
            if ($user->save()) {
                echo "✓ Admin user created successfully!\n";
                echo "\nLogin credentials:\n";
                echo "Username: $username\n";
                echo "Password: $password\n";
                echo "\nLogin at: /admin/login\n";
            } else {
                echo "✗ Failed to create admin user.\n";
                print_r($user->errors);
            }
        }
    }
}

