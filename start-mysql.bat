@echo off
echo Starting XAMPP MySQL...
echo.

REM Try to start MySQL via XAMPP Control Panel or direct service
if exist "C:\xampp\xampp-control.exe" (
    echo Found XAMPP Control Panel
    echo Please start MySQL from XAMPP Control Panel manually
    start "" "C:\xampp\xampp-control.exe"
) else if exist "C:\xampp\mysql\bin\mysqld.exe" (
    echo Starting MySQL service directly...
    net start MySQL
    if %ERRORLEVEL% EQU 0 (
        echo MySQL started successfully!
    ) else (
        echo Failed to start MySQL. Please start it from XAMPP Control Panel.
    )
) else (
    echo XAMPP not found. Please start MySQL manually.
)

pause

