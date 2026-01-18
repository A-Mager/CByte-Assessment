<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About

This repo is for an assessment given to me by Cbyte Digital. 
The project concerns a small application with which the user is able to easily and securely share a password.

When the user navigates to the main page they'll be met with a form that'll ask for the password, how many uses the link can have and how long the link will be valid.

When the user submits the form, the password will be encrypted and stored for security. They'll be redirected and be able to easily copy the link with the press of a button. 

When the link is used, the backend will decrypt the password again so the user can see and use it. In the background it will also check whether the amount of uses has reached its threshold and delete the row accordingly. 

If an invalid link has been used, the user will be redirected to the main page again.


The project also makes use of an automated task in the task scheduler. As it's small scale and has 0 impact (it's run locally), the scheduler will call the command that checks whether a passwords lifespan has been exceeded every 2 minutes. 

