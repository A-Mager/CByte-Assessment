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
Styling has been done with Tailwind.css and this assessment uses no third party packages or dependencies.


## Use 
When the user navigates to the main page they'll be met with a form that'll ask for the password, how many uses the link can have and how long the link will be valid.

When the user submits the form, they'll be redirected and be able to easily copy the link with the press of a button. 
The user can then share the link with anyone that needs the password.

If the link is used, the user will then be able to see the password and how many uses the link still has left. 

If an invalid link has been entered, the user will be redirected to the main page again.

## Underlying logic

All of the logic happens within the SharedPasswordController, having 2 functions to create a new entry and to retrieve them when the user enters a valid link.

The passwords are encrypted using the built in encrypter, which uses the APP_KEY as the encryption key. When a password is being retrieved it'll use the same logic for decryption.

Whenever a link is used the controller will also increment the amount of clicks/opens the link had, after which it will check if the threshold has been reached. If it has, the page will tell the user the link has no uses left. If not, it will tell the user how many uses it still has. This is also done with conditionals within the blade.

The project also makes use of an automated task in the task scheduler. As it's small scale and has 0 impact on the server load(it's run locally), the scheduler will call the command that checks whether a passwords lifespan has been exceeded every 2 minutes. 
