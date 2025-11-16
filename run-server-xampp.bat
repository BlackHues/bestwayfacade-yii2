@echo off
echo Starting Yii2 Development Server with XAMPP PHP...
echo.

REM Use XAMPP PHP if available
if exist "C:\xampp\php\php.exe" (
    echo Using XAMPP PHP...
    echo.
    echo Server will be available at: http://localhost:8080
    echo Press Ctrl+C to stop the server
    echo.
    C:\xampp\php\php.exe yii serve
) else (
    echo XAMPP PHP not found. Trying system PHP...
    php yii serve
)

pause

