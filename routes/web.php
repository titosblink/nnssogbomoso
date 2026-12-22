<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ActionController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\CalendarController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/checkresult', [ActionController::class, 'checkresult'])->name('checkresult');
Route::post('/myresult', [ActionController::class, 'myresult'])->name('myresult');

Route::middleware(['auth'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/students', [ActionController::class, 'students'])->name('students');
    Route::get('/students/class/{id}', [ActionController::class, 'studentsInClass'])->name('students.class');
    Route::get('/users', [ActionController::class, 'users'])->name('users');
    Route::get('/teachers', [ActionController::class, 'teachers'])->name('teachers');

    Route::get('/changepassword', [ActionController::class, 'changepassword'])->name('changepassword');
    Route::get('/addnewusers', [ActionController::class, 'addnewusers'])->name('addnewusers');
    Route::get('/classes', [ActionController::class, 'classes'])->name('classes');
    Route::get('/classubjects/{id}', [ActionController::class, 'classSubjects'])->name('classubjects');
    Route::post('/saveclassubjects/{id}', [ActionController::class, 'saveClassSubjects'])->name('saveclassubjects');
    Route::get('/arms', [ActionController::class, 'arms'])->name('arms');
    Route::get('/division', [ActionController::class, 'division'])->name('division');
    Route::get('/houses', [ActionController::class, 'houses'])->name('houses');
    Route::get('/subjects', [ActionController::class, 'subjects'])->name('subjects');
    Route::get('/uploadstudents', [ActionController::class, 'uploadstudents'])->name('uploadstudents');
    Route::get('/principalcomments', [ActionController::class, 'principalcomments'])->name('principalcomments');
    Route::get('/broadsheet', [ActionController::class, 'broadsheet'])->name('broadsheet');

    // Add pages
    Route::get('/addclass', [ActionController::class, 'addclass'])->name('addclass');
    Route::get('/addarms', [ActionController::class, 'addarms'])->name('addarms');
    Route::get('/adddivision', [ActionController::class, 'adddivision'])->name('adddivision');
    Route::get('/addhouses', [ActionController::class, 'addhouses'])->name('addhouses');
    Route::get('/addsubjects', [ActionController::class, 'addsubjects'])->name('addsubjects');
    Route::get('/addstudent', [ActionController::class, 'addstudent'])->name('addstudent');
    Route::get('/addcomments', [ActionController::class, 'addcomments'])->name('addcomments');

    // Save / Store (POST)
    Route::post('/changepword', [ActionController::class, 'changepword'])->name('changepword');
    Route::post('/savenewusers', [ActionController::class, 'savenewusers'])->name('savenewusers');
    Route::post('/savenewclass', [ActionController::class, 'savenewclass'])->name('savenewclass');
    Route::post('/savenewarms', [ActionController::class, 'savenewarms'])->name('savenewarms');
    Route::post('/savenewdivision', [ActionController::class, 'savenewdivision'])->name('savenewdivision');
    Route::post('/savenewhouses', [ActionController::class, 'savenewhouses'])->name('savenewhouses');
    Route::post('/savenewsubjects', [ActionController::class, 'savenewsubjects'])->name('savenewsubjects');
    Route::post('/savenewstudent', [ActionController::class, 'savenewstudent'])->name('savenewstudent');
    Route::post('/savenewcomments', [ActionController::class, 'savenewcomments'])->name('savenewcomments');

    // Destructive actions — changed to POST to prevent CSRF via GET links
    Route::post('/resetpword/{id}', [ActionController::class, 'resetpword'])->name('resetpword');
    Route::post('/deluser/{id}', [ActionController::class, 'deluser'])->name('deluser');
    Route::post('/delclasses/{id}', [ActionController::class, 'delclasses'])->name('delclasses');
    Route::post('/delarms/{id}', [ActionController::class, 'delarms'])->name('delarms');
    Route::post('/deldivision/{id}', [ActionController::class, 'deldivision'])->name('deldivision');
    Route::post('/delhouses/{id}', [ActionController::class, 'delhouses'])->name('delhouses');
    Route::post('/delsubjects/{id}', [ActionController::class, 'delsubjects'])->name('delsubjects');
    Route::post('/delstudent/{id}', [ActionController::class, 'delstudent'])->name('delstudent');
    Route::post('/delComments/{id}', [ActionController::class, 'delComments'])->name('delComments');

    Route::get('/addsubjtoclass/{id}', [ActionController::class, 'addsubjtoclass'])->name('addsubjtoclass');
    Route::get('/viewstudent/{id}', [ActionController::class, 'viewstudent'])->name('viewstudent');
    Route::get('/uploadpassport/{id}', [ActionController::class, 'uploadpassport'])->name('uploadpassport');
    Route::get('/studentdata/{id}', [ActionController::class, 'studentdata'])->name('studentdata');
    Route::get('/psychometer/{id}', [ActionController::class, 'psychometer'])->name('psychometer');
    Route::get('/comments/{id}', [ActionController::class, 'comments'])->name('comments');
    Route::get('/assessment/{id}', [ActionController::class, 'assessment'])->name('assessment');

    Route::post('/uploadpassport', [StudentController::class, 'uploadPassport'])->name('uploadpassport');
    Route::post('/save-classes', [ActionController::class, 'saveClasses'])->name('save.classes');
    Route::post('/uploadstudent', [StudentController::class, 'uploadStudent'])->name('uploadstudent');
    Route::post('/storestudent', [StudentController::class, 'storestudent'])->name('storestudent');
    Route::post('/storepsycho', [StudentController::class, 'storepsycho'])->name('storepsycho');
    Route::get('/bulkpsycho/{class_id}', [ActionController::class, 'bulkPsycho'])->name('bulkpsycho');
    Route::post('/savebulkpsycho', [StudentController::class, 'storeBulkPsycho'])->name('savebulkpsycho');
    Route::post('/storesassessment', [StudentController::class, 'storesassessment'])->name('storesassessment');

    Route::get('/viewresult/{id}', [ActionController::class, 'viewresult'])->name('viewresult');
    Route::get('/broadsheet_class/{id}', [ActionController::class, 'broadsheet_class'])->name('broadsheet_class');

    Route::get('/assignsubject/{id}', [ActionController::class, 'assignsubject'])->name('assignsubject');
    Route::get('/assignclass/{id}', [ActionController::class, 'assignclass'])->name('assignclass');
    Route::post('/save-subjtoteacher', [ActionController::class, 'subjtoteacher'])->name('save.subjtoteacher');
    Route::post('/save-classtoteacher', [ActionController::class, 'classtoteacher'])->name('save.classtoteacher');

    // Commandant Signature
    Route::get('/commandant-signature', [ActionController::class, 'signaturePage'])->name('commandant.signature');
    Route::post('/commandant-signature/save', [ActionController::class, 'signatureSave'])->name('commandant.signature.save');
    Route::post('/commandant-signature/delete', [ActionController::class, 'signatureDelete'])->name('commandant.signature.delete');

    Route::get('/settings', [ActionController::class, 'settings'])->name('settings');
    Route::post('/savesettings', [ActionController::class, 'savesettings'])->name('savesettings');
    Route::get('/auditlog', [ActionController::class, 'auditlog'])->name('auditlog');
    Route::get('/myprofile', [ActionController::class, 'myProfile'])->name('myprofile');
    Route::post('/cleanup-duplicates', [ActionController::class, 'cleanupDuplicates'])->name('cleanup.duplicates');

    Route::get('/studentassessment', [ActionController::class, 'studentassessment'])->name('studentassessment');
    Route::get('/classassessment/{id}', [ActionController::class, 'classassessment'])->name('classassessment');
    Route::get('/subjectscores/{class_id}/{subject_id}', [ActionController::class, 'subjectScores'])->name('subjectscores');
    Route::post('/savesubjectscores', [StudentController::class, 'storeBulkAssessment'])->name('savesubjectscores');
    Route::get('/viewteachers/{id}', [ActionController::class, 'viewteachers'])->name('viewteachers');

    // Unassign (changed to POST)
    Route::post('/unassignteacherfromclass/{id}', [ActionController::class, 'unassignteacherfromclass'])->name('unassignteacherfromclass');
    Route::post('/unassignteacherfromsubject/{id}', [ActionController::class, 'unassignteacherfromsubject'])->name('unassignteacherfromsubject');

    // Item 3: Bulk result printing
    Route::get('/printclass/{id}', [ActionController::class, 'printclass'])->name('printclass');

    // Item 4: Student promotion
    Route::get('/promote', [ActionController::class, 'promote'])->name('promote');
    Route::post('/dopromote', [ActionController::class, 'dopromote'])->name('dopromote');

    // Result Analysis (admin only)
    Route::get('/result-analysis', [ActionController::class, 'resultAnalysis'])->name('result.analysis');
    Route::get('/result-analysis/export', [ActionController::class, 'resultAnalysisExport'])->name('result.analysis.export');
    Route::get('/result-analysis/comprehensive-export', [ActionController::class, 'resultAnalysisComprehensiveExport'])->name('result.analysis.comprehensive.export');
    Route::get('/result-analysis/group-export', [ActionController::class, 'resultAnalysisGroupExport'])->name('result.analysis.group.export');

    // Cumulative / Annual Analysis (admin only)
    Route::get('/cumulative-analysis', [ActionController::class, 'cumulativeAnalysis'])->name('cumulative.analysis');
    Route::get('/cumulative-analysis/export', [ActionController::class, 'cumulativeAnalysisExport'])->name('cumulative.analysis.export');

    // Feature 4: Student search
    Route::get('/search', [ActionController::class, 'search'])->name('search');

    // Feature 1: Individual result slip PDF
    Route::get('/result-slip/{id}', [ActionController::class, 'resultSlipExport'])->name('result.slip');

    // Feature 5: Broadsheet Excel export
    Route::get('/broadsheet-export/{id}', [ActionController::class, 'broadsheetExport'])->name('broadsheet.export');

    // Feature 10: Bulk score import
    Route::get('/bulk-score-import', [ActionController::class, 'bulkScoreImportForm'])->name('bulk.score.import');
    Route::post('/bulk-score-import', [ActionController::class, 'bulkScoreImport'])->name('bulk.score.import.post');
    Route::get('/score-template', [ActionController::class, 'downloadScoreTemplate'])->name('score.template');

    // Feature 9: Promotion history
    Route::get('/promotion-history', [ActionController::class, 'promotionHistory'])->name('promotion.history');

    // Feature 2: Attendance
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance');
    Route::get('/attendance/mark', [AttendanceController::class, 'mark'])->name('attendance.mark');
    Route::post('/attendance/save', [AttendanceController::class, 'save'])->name('attendance.save');
    Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');

    // Feature 3: Fee payments
    Route::get('/fees', [FeeController::class, 'index'])->name('fees');
    Route::post('/fees', [FeeController::class, 'store'])->name('fees.store');
    Route::post('/fees/bulk', [FeeController::class, 'bulkMark'])->name('fees.bulk');
    Route::post('/fees/{id}/delete', [FeeController::class, 'destroy'])->name('fees.destroy');

    // Feature 7: Academic calendar
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
    Route::post('/calendar', [CalendarController::class, 'store'])->name('calendar.store');
    Route::post('/calendar/{id}/delete', [CalendarController::class, 'destroy'])->name('calendar.destroy');

    // Class Documents (invoice, assignment, newsletter)
    Route::get('/class-documents', [ActionController::class, 'classDocuments'])->name('class.documents');
    Route::get('/upload-document', [ActionController::class, 'uploadDocumentForm'])->name('upload.document.form');
    Route::post('/upload-document', [ActionController::class, 'storeDocument'])->name('upload.document');
    Route::post('/delete-document/{id}', [ActionController::class, 'deleteDocument'])->name('delete.document');
});

// Public document download (students access results without auth)
Route::get('/documents/download/{id}', [ActionController::class, 'downloadDocument'])->name('document.download');


