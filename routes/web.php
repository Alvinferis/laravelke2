<?php
use spp\http\controllers\fakultascontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
 route:: resource('/fakultas',fakultascontroller::class);
// Route::get('/fakultas', functi/return view('fakultas.list-fakultas');on (){

//});

//Route::get('/fakultas/edit', function (){
  //  return view('fakultas.edit-fakultas');
//});

//Route::get('/fakultas/show', function (){
 //   return view('fakultas.detail-fakultas');
//});