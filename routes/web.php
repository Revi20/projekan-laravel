<?php
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\mhsController;
// use App\Http\Controllers\PageController;
//use App\Http\Controllers\mahasiswa2Controller;
use App\Http\Controllers\prodi2Controller;
use App\Http\Controllers\profil2Controller;
use App\Http\Controllers\resmhsController;
use App\Http\Controllers\index2Controller;

Route::get('/mahasiswa',[resmhsController::class,'index']);
Route::get('/mahasiswa/create',[resmhsController::class,'create']);
Route::get('/mahasiswa/update',[resmhsController::class,'update']);
Route::get('/mahasiswa/destroy',[resmhsController::class,'destroy']);

Route::get('/prodi/create',[prodi2Controller::class,'create']);
Route::get('/prodi/update',[prodi2Controller::class,'update']);
Route::get('/prodi/destroy',[prodi2Controller::class,'destroy']);
Route::get('/prodi',[prodi2Controller::class,'index']);

Route::get('/profil',[profil2Controller::class,'index']);
Route::get('/profil/create',[profil2Controller::class,'create']);
Route::get('/profil/update',[profil2Controller::class,'update']);
Route::get('/profil/destroy',[profil2Controller::class,'destroy']);
// Route::get('/mahasiswa',[mahasiswa2Controller::class,'index'])->name('mahasiswa');
Route::get('/home',[index2Controller::class,'index'])->name('home');

// Route::get('/mahasiswa2', [mahasiswa2Controller::class, 'index']);
// // routes/web.php
// // Route::get('/mhs/show',[mhsController::class, 'show'])->name('mhs-show');
// // Route::get('/mhs',[mhsController::class, 'index'])->name('mhs-index');
// // Route::get('/home', [PageController::class, 'home'])->name('home');
// // Route::get('/mahasiswa', [PageController::class, 'mahasiswa'])->name('mahasiswa');
// // Route::get('/prodi', [PageController::class, 'prodi'])->name('prodi');

//TUGAS VIEW BLADE
// //Halaman Home
// Route::get('/home', [HomeController::class, 'index'])->name('home');
// // //Halaman Mahasiswa
// Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa');
// // //Halaman Prodi
// Route::get('/prodi', [ProdiController::class, 'index'])->name('prodi');

//TUGAS PAGE>
// // Route::get('/profil', function () {
// // return view('pages.profil');
// // })->name('profil');
// // Route::get('/mahasiswa', function () {
// // return view('pages.mahasiswa');
// // })->name('mahasiswa');
// // Route::get('/prodi', function () {
// // return view('pages.prodi');
// })->name('prodi');

// PERTEMUAN 7 VIEW BLADE
// Route::get('/', function () {
//          $title = "WebSaya.Com";
//      $slug = "home";
//      $konten = "Ini adalah konten WebSaya.Com";
//      return view('konten.home', compact('title', 'slug', 'konten'));
//  });

//  Route::get('/home', function(){
//      $title = "WebSaya.Com";
//      $slug = "home";
//      $konten = "Ini adalah konten WebSaya.Com";
//      return view('konten.home', compact('title', 'slug', 'konten'));
//  });

//NYOBA INI YG FIX
//Route::get('/', [mahasiswa2Controller::class, 'index'])->name('home');
//Route::get('/home', [mahasiswa2Controller::class, 'index'])->name('home');
//Route::get('/profil', [mahasiswa2Controller::class, 'profil'])->name('profil');
//Route::get('/mahasiswa', [mahasiswa2Controller::class, 'mahasiswa'])->name('mahasiswa');
// Route::get('/prodi', [mahasiswa2Controller::class, 'prodi'])->name('prodi');

// Route::resource('resmhs',resmhsController::class);
