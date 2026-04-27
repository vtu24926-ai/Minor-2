@echo off
title Cloudflare Tunnel for Telemedicine App
echo ===================================================
echo Starting Cloudflare Tunnel...
echo ===================================================
echo.
echo Please look for the URL that ends in "trycloudflare.com" below.
echo This is your public link for mobile devices.
echo.
echo NOTE: Keep this window open! If you close it, the link will stop working.
echo.
.\cf.exe tunnel --url http://localhost
pause
