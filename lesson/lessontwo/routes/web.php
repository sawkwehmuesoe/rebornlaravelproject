<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\RegisteredUserController;

use App\Http\Controllers\AnnouncementsController;
use App\Http\Controllers\AttcodeGeneratorsController;
use App\Http\Controllers\AttendancesController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\CitiesController;
use App\Http\Controllers\ComposeMailController;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\CountriesController;
use App\Http\Controllers\DaysController;
use App\Http\Controllers\GendersController;
use App\Http\Controllers\LeadsController;
use App\Http\Controllers\LeavesController;
use App\Http\Controllers\OtpsController;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\PaymentTypesController;
use App\Http\Controllers\RegionsController;
use App\Http\Controllers\RelativesController;
use App\Http\Controllers\ReligionsController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\StagesController;
use App\Http\Controllers\StatusesController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\StudentPhonesController;
use App\Http\Controllers\TagsController;
use App\Http\Controllers\TownshipsController;
use App\Http\Controllers\TypesController;
use App\Http\Controllers\WarehousesController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/register/step1',[RegisteredUserController::class,'createstep1'])->name('register.step1');
Route::post('/register/step1',[RegisteredUserController::class,'storestep1'])->name('register.storestep1');

Route::get('/register/step2',[RegisteredUserController::class,'createstep2'])->name('register.step2');
Route::post('/register/step2',[RegisteredUserController::class,'storestep2'])->name('register.storestep2');

Route::get('/register/step3',[RegisteredUserController::class,'createstep3'])->name('register.step3');
Route::post('/register/step3',[RegisteredUserController::class,'storestep3'])->name('register.storestep3');

Route::middleware('auth')->group(function () {

    Route::get('/announcements',[AnnouncementsController::class,'index'])->name('announcements.index');
    Route::get('/announcements/create',[AnnouncementsController::class,'create'])->name('announcements.create');
    Route::post('/announcements',[AnnouncementsController::class,'create'])->name('announcements.store');
    Route::get('/announcements/{id}',[AnnouncementsController::class,'show'])->name('announcements.show');
    Route::get('/announcements/{id}/edit',[AnnouncementsController::class,'edit'])->name('announcements.edit');
    Route::put('/announcements/{id}',[AnnouncementsController::class,'update'])->name('announcements.update');
    Route::delete('/announcements/{id}',[AnnouncementsController::class,'destroy'])->name('announcements.destroy');
    Route::delete('/announcementsbulkdeletes',[AnnouncementsController::class,'bulkdeletes'])->name('announcements.bulkdeletes');

    Route::resource('/attcodegenerators',AttcodeGeneratorsController::class);
    Route::delete('/attcodegeneratorsbulkdeletes',[AttcodeGeneratorsController::class,'bulkdeletes'])->name("attcodegenerators.bulkdeletes");
    Route::get('/attcodegeneratorsstatus', [AttcodeGeneratorsController::class, 'changestatus']);

    Route::resource('/attendances',AttendancesController::class);
    Route::delete('attendancesbulkdeletes',[AttendancesController::class,'bulkdeletes'])->name('attendances.bulkdeletes');

    Route::post("compose/mail",[ComposeMailController::class,'mail'])->name('compose.mail');

    Route::resource('contacts',ContactsController::class);
    Route::delete('contactsbulkdeletes',[ContactsController::class,'bulkdeletes'])->name("contacts.bulkdeletes");

    Route::resource('/leads',LeadsController::class);
    Route::post('leads/pipeline/{id}',[LeadsController::class,'convertostudent'])->name("leads.pipeline");

    Route::resource('leaves',LeavesController::class);
    Route::put('/leaves/{id}/updatestage',[LeavesController::class, 'updatestage'])->name('leaves.updatestage');
    Route::delete('leavesbulkdeletes',[LeavesController::class,'bulkdeletes'])->name('leaves.bulkdeletes');

    Route::get('/posts',[PostsController::class,'index'])->name('posts.index');
    Route::get('/posts/create',[PostsController::class,'create'])->name('posts.create');
    Route::post('/posts',[PostsController::class,'create'])->name('posts.store');
    Route::get('posts/{post}',[PostsController::class,'show'])->name('posts.show');
    Route::get('posts/{post}/edit',[PostsController::class,'edit'])->name('posts.edit');
    Route::put('posts/{post}',[PostsController::class,'update'])->name('posts.update');
    Route::delete('posts/{post}',[PostsController::class,'destroy'])->name('posts.destroy');
    Route::delete('postsbulkdeletes',[PostsController::class,'bulkdeletes'])->name('posts.bulkdeletes');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('roles',RolesController::class);
    Route::delete('rolesbulkdeletes',[RolesController::class,'bulkdeletes'])->name('roles.bulkdeletes');

    Route::resource('statuses',StatusesController::class);
    Route::delete('statusesbulkdeletes',[StatusesController::class,'bulkdeletes'])->name('statuses.bulkdeletes');

    Route::resource('types',TypesController::class);
    Route::delete('typesbulkdeletes',[TypesController::class,'bulkdeletes'])->name('types.bulkdeletes');

    Route::resource('categories',CategoriesController::class);
    Route::delete('categoriesbulkdeletes',[CategoriesController::class,'bulkdeletes'])->name('categories.bulkdeletes');

    Route::resource('cities',CitiesController::class);
    Route::delete('citiesbulkdeletes',[CitiesController::class,'bulkdeletes'])->name('cities.bulkdeletes');

    Route::resource('countries',CountriesController::class);
    Route::delete('countriesbulkdeletes',[CountriesController::class,'bulkdeletes'])->name('countries.bulkdeletes');
    
    Route::resource('days',DaysController::class);
    Route::delete('daysbulkdeletes',[DaysController::class,'bulkdeletes'])->name('days.bulkdeletes');

    Route::resource('genders',GendersController::class);
    Route::delete('gendersbulkdeletes',[GendersController::class,'bulkdeletes'])->name('genders.bulkdeletes');

    Route::post('generateotps',[OtpsController::class,'generate']);
    Route::post('verifyotps',[OtpsController::class,'verify']);

    Route::resource('paymenttypes',PaymentTypesController::class);
    Route::delete('paymenttypesbulkdeletes',[PaymentTypesController::class,'bulkdeletes'])->name('paymenttypes.bulkdeletes');

    Route::resource('regions',RegionsController::class);
    Route::delete('regionsbulkdeletes',[RegionsController::class,'bulkdeletes'])->name('regions.bulkdeletes');

    Route::resource('relatives',RelativesController::class);
    Route::delete('relativesbulkdeletes',[RelativesController::class,'bulkdeletes'])->name('relatives.bulkdeletes');

    Route::resource('religions',ReligionsController::class);
    Route::delete('religionsbulkdeletes',[ReligionsController::class,'bulkdeletes'])->name('religions.bulkdeletes');

    Route::resource('stages',StagesController::class);
    Route::delete('stages',[StagesController::class,'bulkdeletes'])->name('stages.bulkdeletes');

    Route::resource('/students',StudentsController::class);   
    Route::delete('studentsbulkdeletes',[StudentsController::class,'bulkdeletes'])->name('students.bulkdeletes');    
    Route::post('/students/quicksearch',[StudentsController::class,'quicksearch'])->name('students.quicksearch'); 
    Route::put('/studentphones/{id}/profilepicture',[StudentsController::class,'updateprofilepicture'])->name("students.updateprofilepicture");
    Route::get('/studentphones/delete/{id}',[StudentPhonesController::class,'destroy'])->name("studentphones.delete");

    Route::resource('/townships',TownshipsController::class);
    Route::delete('townshipsbulkdeltes',[TownshipsController::class,'bulkdeletes'])->name('townships.bulkdeletes');

    Route::resource('tags',TagsController::class);
    Route::delete('tagsbulkdeltes',[TagsController::class,'bulkdeletes'])->name('tags.bulkdeletes');

    Route::resource('warehouses',WarehousesController::class);
    Route::delete('warehousesbulkeletes',[WarehousesController::class,'bulkdeletes'])->name('warehouses.bulkdeletes');
});

require __DIR__.'/auth.php';
