@echo off
echo ==============================================
echo  BUILDING BARBER BOOKING RELEASE APK
echo ==============================================
echo.
echo Menjalankan Flutter Build...
call flutter build apk --release
echo.
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo Gagal melakukan build APK. Silakan periksa log di atas.
) else (
    echo Build Berhasil!
    echo Membuka folder output...
    explorer.exe build\app\outputs\flutter-apk\
)
echo.
pause
