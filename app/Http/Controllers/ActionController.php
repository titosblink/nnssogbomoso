<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Users as Users;
use App\Models\Classes as Classes;
use App\Models\Classuser as Classuser;
use App\Models\Arms as Arms;
use App\Models\Divisions as Divisions;
use App\Models\Houses as Houses;
use App\Models\Subjects as Subjects;
use App\Models\Students as Students;
use App\Models\Assessment as Assessment;
use App\Models\Principal as Principal;
use App\Models\Psychomotor as Psychomotor;
use App\Models\Classteacher as Classteacher;
use App\Models\Subjectteacher as Subjectteacher;
use App\Models\Setting as Setting;
use App\Models\ClassDocument as ClassDocument;
use Illuminate\Support\Str;

use Hash;
use File;
use Auth;
use DB;

use App\Imports\StudentsImport;
use App\Imports\ScoresImport;
use App\Exports\BroadsheetExport;
use App\Models\PromotionHistory;
use Maatwebsite\Excel\Facades\Excel;

use Exception;

class ActionController extends Controller
{


    public function students()
    {
        $Classteacher = Classteacher::where('techears', auth()->id())->first();

        if ($Classteacher) {
            $classid    = $Classteacher->ClassId;
            $class      = Classes::where('id', $classid)->first();
            $class_name = $class->name;

            $Students = Students::where('clas', $class_name)->orderBy('surname')->get();

            return view('dashboard.students', [
                'Students'       => $Students,
                'isClassTeacher' => true,
                'isAdmin'        => false,
                'class_name'     => $class_name,
            ]);
        }

        if (auth()->user()->status === 'Admin') {
            $classCounts = Students::selectRaw('clas, count(*) as student_count')
                ->groupBy('clas')
                ->pluck('student_count', 'clas');

            $Classes = Classes::orderBy('name')->get()->map(function ($class) use ($classCounts) {
                $class->student_count = $classCounts->get($class->name, 0);
                return $class;
            });

            return view('dashboard.students', [
                'isAdmin'        => true,
                'isClassTeacher' => false,
                'Classes'        => $Classes,
            ]);
        }

        $Students = Students::where('clas', '')->get();
        return view('dashboard.students', [
            'Students'       => $Students,
            'isClassTeacher' => false,
            'isAdmin'        => false,
        ]);
    }

    public function studentsInClass($id)
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $class    = Classes::findOrFail($id);
        $Students = Students::where('clas', $class->name)->orderBy('surname')->get();

        return view('dashboard.students_class', [
            'Students' => $Students,
            'class'    => $class,
        ]);
    }

    public function users()
        {
            if (auth()->user()->status !== 'Admin') {
                abort(403, 'Unauthorized. Admin access required.');
            }
            $Users = Users::all();
            $data = array('Users'=>$Users);
            return view('dashboard.users',$data);
        }
public function teachers()
        {
            $Teachers = Users::where('status', 'Teachers')->get();
            $data = array('Teachers'=>$Teachers);
            return view('dashboard.teachers',$data);
        }
    public function changepassword()
        {

            return view('dashboard.changepassword');
        }

        public function addnewusers()
        {
            if (auth()->user()->status !== 'Admin') {
                abort(403, 'Unauthorized. Admin access required.');
            }
            return view('dashboard.addusers');
        }

    public function changepword(Request $request)
    {
        try{
            $request->validate([
                'current_pword' => 'required',
                'new_pword'     => 'required|min:8',
            ]);

            if (!Hash::check($request->current_pword, Auth::user()->password)) {
                return back()->with('error', 'The current password you entered is incorrect.');
            }

            Auth::user()->update([
                'password' => Hash::make($request->new_pword)
            ]);

            return back()->with('success', 'Password changed successfully!');

        }catch(\Illuminate\Validation\ValidationException $e){
            return redirect()->back()->withErrors($e->errors());
        }catch(\Exception $exception){
            return redirect()->back()->with('error', 'Password could not be changed. Please try again.');
        }
    }


    public function savenewusers(Request $request)
    {
        try{
            $request->validate([
                'fname'  => 'required|string|max:255',
                'email'  => 'required|email|unique:users,email',
                'rights' => 'required|in:Admin,Commandant,Deputy Commandant,Teachers,Others',
            ]);

            Users::create([
                'name'     => $request->fname,
                'email'    => $request->email,
                'status'   => $request->rights,
                'password' => Hash::make('password'),
            ]);

            return redirect()->back()->with('success', 'User added successfully! Default password is: password');

        }catch(\Illuminate\Validation\ValidationException $e){
            return redirect()->back()->withErrors($e->errors())->withInput();
        }catch(Exception $exception){
            return redirect()->back()->with('error', 'Could not create user. Please try again.');
        }
    }

public function resetpword($id)
    {
        if (auth()->user()->status !== 'Admin') {
            abort(403);
        }
        try {
            $userresult = Users::findOrFail($id);
            $userresult->update(['password' => Hash::make('password')]);
            return redirect()->back()->with('success', 'Password successfully reset to: password');
        } catch (\Exception $exception) {
            return redirect()->back()->with('error', 'Could not reset password.');
        }
    }

    public function deluser($id)
    {
        if (auth()->user()->status !== 'Admin') {
            abort(403);
        }
        if ($id == auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }
        try {
            DB::table('users')->where('id', $id)->delete();
            return redirect()->back()->with('success', 'User deleted successfully.');
        } catch (\Exception $exception) {
            return redirect()->back()->with('error', 'Network error');
        }
    }

     public function classes()
        {
            $Classes = Classes::all();
            $data = array('Classes'=>$Classes);
            return view('dashboard.classes',$data);
        }

        public function addclass()
        {

            return view('dashboard.addclass');
        }


    public function savenewclass(Request $request)
    {
        try{
            $request->validate(['cname' => 'required|string|max:100']);

            Classes::create(['name' => $request->cname]);

            return redirect()->route('classes')->with('success', 'Class added successfully!');

        }catch(\Illuminate\Validation\ValidationException $e){
            return redirect()->back()->withErrors($e->errors())->withInput();
        }catch(Exception $exception){
            return redirect()->back()->with('error', 'Network Error');
        }
    }

     public function delclasses($id)
    {
        try {

            DB::table('classes')->where('id', $id)->delete();
            return redirect()->back()->with('success', 'Class successfully deleted');
        } catch (\Exception $exception) {
            return redirect()
                ->back()
                ->with('error', 'Network error');
        }
    }

    public function principalcomments()
        {
            $Principal = Principal::all();

            $data = array('Principal'=>$Principal);
            return view('dashboard.principalcomments',$data);
        }
    public function arms()
        {
            $Arms = Arms::all();
            $data = array('Arms'=>$Arms);
            return view('dashboard.arms',$data);
        }

        public function addarms()
        {

            return view('dashboard.addarms');
        }

        public function addcomments()
        {

            return view('dashboard.addcomments');
        }


    public function savenewarms(Request $request)
    {
        try{
            $request->validate(['cname' => 'required|string|max:100']);
            Arms::create(['name' => $request->cname]);
            return redirect()->route('arms')->with('success', 'Arm added successfully!');
        }catch(\Illuminate\Validation\ValidationException $e){
            return redirect()->back()->withErrors($e->errors())->withInput();
        }catch(Exception $exception){
            return redirect()->back()->with('error', 'Network Error');
        }
    }

     public function delarms($id)
    {
        try {

            DB::table('arm')->where('id', $id)->delete();
            return redirect()->back()->with('success', 'Arm successfully deleted');
        } catch (\Exception $exception) {
            return redirect()
                ->back()
                ->with('error', 'Network error');
        }
    }

    public function delComments($id)
    {
        try {

            DB::table('principalcomments')->where('id', $id)->delete();
            return redirect()->back()->with('success', 'Comment successfully deleted');
        } catch (\Exception $exception) {
            return redirect()
                ->back()
                ->with('error', 'Network error');
        }
    }

     public function deldivision($id)
    {
        try {

            DB::table('divisions')->where('id', $id)->delete();
            return redirect()->back()->with('success', 'Division successfully deleted');
        } catch (\Exception $exception) {
            return redirect()
                ->back()
                ->with('error', 'Network error');
        }
    }

    public function savenewdivision(Request $request)
    {
        try{
            $request->validate(['cname' => 'required|string|max:100']);
            Divisions::create(['name' => $request->cname]);
            return redirect()->route('division')->with('success', 'Division added successfully!');
        }catch(\Illuminate\Validation\ValidationException $e){
            return redirect()->back()->withErrors($e->errors())->withInput();
        }catch(Exception $exception){
            return redirect()->back()->with('error', 'Network Error');
        }
    }

      public function division()
        {
            $Divisions = Divisions::all();
            $data = array('Divisions'=>$Divisions);
            return view('dashboard.division',$data);
        }

        public function adddivision()
        {
            return view('dashboard.adddivision');
        }





        public function delhouses($id)
    {
        try {

            DB::table('houses')->where('id', $id)->delete();
            return redirect()->back()->with('success', 'House successfully deleted');
        } catch (\Exception $exception) {
            return redirect()
                ->back()
                ->with('error', 'Network error');
        }
    }

    public function savenewhouses(Request $request)
    {
        try{
            $request->validate(['cname' => 'required|string|max:100']);
            Houses::create(['name' => $request->cname]);
            return redirect()->route('houses')->with('success', 'House added successfully!');
        }catch(\Illuminate\Validation\ValidationException $e){
            return redirect()->back()->withErrors($e->errors())->withInput();
        }catch(Exception $exception){
            return redirect()->back()->with('error', 'Network Error');
        }
    }

      public function houses()
        {
            $Houses = Houses::all();
            $data = array('Houses'=>$Houses);
            return view('dashboard.houses',$data);
        }

        public function addhouses()
        {
            return view('dashboard.addhouses');
        }



        public function delsubjects($id)
    {
        try {

            DB::table('subjects')->where('id', $id)->delete();
            return redirect()->back()->with('success', 'Subjects successfully deleted');
        } catch (\Exception $exception) {
            return redirect()
                ->back()
                ->with('error', 'Network error');
        }
    }

    public function savenewsubjects(Request $request)
    {
        try{
            $request->validate(['cname' => 'required|string|max:150']);

            Subjects::create(['name' => $request->cname]);

            return redirect()->route('subjects')->with('success', 'Subject added successfully!');

        }catch(\Illuminate\Validation\ValidationException $e){
            return redirect()->back()->withErrors($e->errors())->withInput();
        }catch(\Exception $exception){
            return redirect()->back()->with('error', 'Network Error');
        }
    }

      public function subjects()
        {
            $Subjects = Subjects::all();
            $data = array('Subjects'=>$Subjects);
            return view('dashboard.subjects',$data);
        }

        public function addsubjects()
        {
            return view('dashboard.addsubjects');
        }


        public function addsubjtoclass($id)
    {
        try {

            $Subjects = Subjects::where('id', $id)->first();
            $name_of_subject = $Subjects->name;

            $Classes = Classes::all();

            $data = array('Subjects'=>$Subjects,'name_of_subject'=>$name_of_subject,'Classes'=>$Classes);
            return view('dashboard.subjtoclass',$data);
        } catch (Exception $exception) {
            return redirect()
                ->back()
                ->with('error', 'Network error');
        }
    }

    public function saveClasses(Request $request)
{
    $selected = $request->classes; // array of IDs
    $subjs = $request->subj; // array of IDs

    foreach ($selected as $classId) {
        $exists = DB::table('class_user')
                ->where('class_id', $classId)
                ->where('subject', $subjs)
                ->where('user_id', auth()->id())
                ->exists();

            if (!$exists) {
                DB::table('class_user')->insert([
                    'class_id' => $classId,
                    'subject' => $subjs,
                    'user_id' => auth()->id(),
                ]);
            }

    }

    return back()->with('success', 'Classes Assigned successfully');
}

public function addstudent()
        {
            $Classes = Classes::all();
            $Houses = Houses::all();
            $Divisions = Divisions::all();
            $data = array('Classes'=>$Classes,'Divisions'=>$Divisions, 'Houses'=>$Houses);
            return view('dashboard.addstudent',$data);
        }


public function savenewstudent(Request $request)
    {
        try{
            $request->validate([
                'studentid' => 'required|string|max:50',
                'surname'   => 'required|string|max:100',
                'othername' => 'required|string|max:100',
                'clas'      => 'required|string|max:100',
                'gender'    => 'required|in:Male,Female',
            ]);

            $existing = Students::where('studentid', $request->studentid)->first();
            if ($existing) {
                return redirect()->back()->with('error', 'Student ID already exists!');
            }

            Students::create([
                'studentid'      => $request->studentid,
                'surname'        => $request->surname,
                'othername'      => $request->othername,
                'parent'         => $request->parent,
                'clas'           => $request->clas,
                'gender'         => $request->gender,
                'division'       => $request->division,
                'house'          => $request->house,
                'dob'            => $request->dob,
                'states'         => $request->states,
                'lga'            => $request->lga,
                'place_of_birth' => $request->place_of_birth,
                'parent_address' => $request->parent_address,
                'parent_phone'   => $request->parent_phone,
            ]);

            return redirect()->route('addstudent')->with('success', 'Student record created successfully!');

        }catch(\Illuminate\Validation\ValidationException $e){
            return redirect()->back()->withErrors($e->errors())->withInput();
        }catch(Exception $exception){
            return redirect()->back()->with('error', 'Network Error');
        }
    }
 public function uploadstudents()
        {

            return view('dashboard.uploadstudent');
        }



 public function delstudent($id)
    {
        try {

            DB::table('students')->where('id', $id)->delete();
            return redirect()->back()->with('success', 'Student record successfully deleted');
        } catch (\Exception $exception) {
            return redirect()
                ->back()
                ->with('error', 'Network error');
        }
    }

    public function viewstudent($id)
    {
        try {
            $student   = Students::findOrFail($id);
            $fullname  = $student->surname . ' ' . $student->othername;
            $session   = Setting::get('session', '2025/2026');
            $term      = Setting::get('term', '1ST');

            $results   = DB::table('assessment')
                ->where('studentid', $id)
                ->where(function ($q) use ($session) {
                    $q->where('session', $session)->orWhereNull('session');
                })
                ->orderBy('subject')
                ->get();

            $psycho    = DB::table('psychomotor')->where('studentid', $id)->first();

            $totalScore  = $results->sum('total');
            $subjectCount = $results->where('exam', '>', 0)->count();
            $average     = $subjectCount > 0 ? round($results->where('exam', '>', 0)->avg('total'), 1) : 0;

            return view('dashboard.viewstudent', [
                'Students' => $student,
                'fullname' => $fullname,
                'studid'   => $student->studentid,
                'clas'     => $student->clas,
                'id'       => $id,
                'ppt'      => $student->passport,
                'results'  => $results,
                'psycho'   => $psycho,
                'totalScore'   => $totalScore,
                'subjectCount' => $subjectCount,
                'average'      => $average,
                'session'      => $session,
                'term'         => $term,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('students')->with('error', 'Student not found.');
        }
    }


     public function uploadpassport($id)
        {
            try{
             $Students = Students::where('id', $id)->first();
            $name_of_student = $Students->surname;
            $oname_of_student = $Students->othername;
            $ppt = $Students->passport;
            $fullname = $name_of_student." ".$oname_of_student;

            $studid =  $Students->studentid;
            $clas =  $Students->clas;

            $data = array('fullname'=>$fullname,
                         'studid'=>$studid,
                         'clas'=>$clas,
                         'id'=>$id,
                         'ppt'=>$ppt
                         );

            return view('dashboard.uploadpassport',$data);

            } catch (Exception $exception) {
            return redirect()
                ->back()
                ->with('error', 'Network error');
        }
    }

    public function studentdata($id)
        {
            // Auth check must be outside try so abort() is never caught and looped
            $user = auth()->user();
            $Students = Students::where('id', $id)->firstOrFail();

            $isAdmin = $user->status === 'Admin';
            $isClassTeacher = false;
            if (!$isAdmin) {
                $ct = Classteacher::where('techears', $user->id)->first();
                if ($ct) {
                    $class = Classes::where('id', $ct->ClassId)->first();
                    $isClassTeacher = $class && $class->name === $Students->clas;
                }
            }
            if (!$isAdmin && !$isClassTeacher) {
                abort(403, 'You are not authorized to edit this student record.');
            }

            try {

            $Divisions = Divisions::all();
            $Houses = Houses::all();
            $Classes = Classes::all();
            $name_of_student = $Students->surname;
            $oname_of_student = $Students->othername;
            $ppt = $Students->passport;

            $fullname = $name_of_student." ".$oname_of_student;

            $studid =  $Students->studentid;
            $clas =  $Students->clas;

            $data = array('Students'=>$Students,
                        'fullname'=>$fullname,
                         'studid'=>$studid,
                         'clas'=>$clas,
                         'id'=>$id,
                         'ppt'=>$ppt,
                         'Houses'=>$Houses,
                         'Divisions'=>$Divisions,
                         'Classes'=>$Classes,
                         );

            return view('dashboard.studentdata',$data);

            } catch (Exception $exception) {
                return redirect()->route('students')->with('error', 'Could not load student record.');
            }
    }



    public function psychometer($id)
        {
            try{

            $Divisions = Divisions::all();
            $Houses = Houses::all();
            $Principal = Principal::all();

            $Students = Students::where('id', $id)->first();
            $name_of_student = $Students->surname;
            $oname_of_student = $Students->othername;
            $ppt = $Students->passport;

            $fullname = $name_of_student." ".$oname_of_student;

            $studid =  $Students->studentid;
            $clas =  $Students->clas;

            // Item 13: Fix pre-filling — fetch existing psychomotor record
            $Psychomotor = Psychomotor::where('studentid', $id)->first();

            $data = array('Students'=>$Students,
                        'fullname'=>$fullname,
                         'studid'=>$studid,
                         'clas'=>$clas,
                         'id'=>$id,
                         'ppt'=>$ppt,
                         'Houses'=>$Houses,
                         'Divisions'=>$Divisions,
                         'Principal'=>$Principal,
                         'Psychomotor'=>$Psychomotor,  // Item 13
                         );

            return view('dashboard.psychometer',$data);

            } catch (Exception $exception) {
            return redirect()
                ->back()
                ->with('error', 'Network error');
        }
    }


   public function assessment($id)
{
    try {

       

        

        // 1. Fetch the student record
        $student = Students::where('id', $id)->first();

        if (!$student) {
            return redirect()->back()->with('error', 'Student not found');
        }

        $classRecord = Classes::where('name', $student->clas)->first();



if ($classRecord) {
    if (auth()->user()->status == "Admin") {
        $Classuser = Classuser::where('class_id', $classRecord->id)
            ->get()->unique('subject')->values();
    } else {
        $teacherSubjectIds = DB::table('subj_user')
            ->where('techears', auth()->id())
            ->where('class_id', $classRecord->id)
            ->pluck('subjectsId')
            ->toArray();

        $teacherSubjectNames = Subjects::whereIn('id', $teacherSubjectIds)
            ->pluck('name')
            ->toArray();

        $Classuser = Classuser::where('class_id', $classRecord->id)
            ->whereIn('subject', $teacherSubjectNames)
            ->get()->unique('subject')->values();
    }
} else {
    $Classuser = collect();
}

        $existingAssessments = Assessment::where('studentid', $id)
            ->get()
            ->keyBy('subject');

        $data = [
            'Students'            => $student,
            'fullname'            => $student->surname . " " . $student->othername,
            'studid'              => $student->studentid,
            'clas'                => $student->clas,
            'id'                  => $id,
            'ppt'                 => $student->passport,
            'Classuser'           => $Classuser,
            'existingAssessments' => $existingAssessments,
            'term'                => Setting::get('term', '1ST'),
            'term_locked'         => Setting::get('term_locked', '0') === '1',
        ];

        return view('dashboard.assessment', $data);

    } catch (\Exception $exception) {
        return redirect()
            ->back()
            ->with('error', 'An error occurred while loading the assessment');
    }
}

    public function comments($id)
        {
            try{

            $Divisions = Divisions::all();
            $Houses = Houses::all();
            $Principal = Principal::all();

            $Students = Students::where('id', $id)->first();
            $name_of_student = $Students->surname;
            $oname_of_student = $Students->othername;
            $ppt = $Students->passport;

            $fullname = $name_of_student." ".$oname_of_student;

            $studid =  $Students->studentid;
            $clas =  $Students->clas;

            $data = array('Students'=>$Students,
                        'fullname'=>$fullname,
                         'studid'=>$studid,
                         'clas'=>$clas,
                         'id'=>$id,
                         'ppt'=>$ppt,
                         'Houses'=>$Houses,
                         'Divisions'=>$Divisions,
                         'Principal'=>$Principal,

                         );

            return view('dashboard.comments',$data);

            } catch (Exception $exception) {
            return redirect()
                ->back()
                ->with('error', 'Network error');
        }
    }

    public function savenewcomments(Request $request)
    {
        try{

    Principal::create([
        'name' => $request->cname,
    ]);

    return redirect('/principalcomments')->with('success', 'Comments added successfully!');
    // return redirect()->back()->with('success', 'Class added successfully!');

        }catch(Exception $exception){
            return redirect()
                ->back()
                ->with('error', 'Network Error');
        }
    }

public function viewresult(Request $request, $id)
{
    try {
        $Students = Students::where('id', $id)->first();

        if (!$Students) {
            return redirect()->back()->with('error', 'Student not found');
        }

        $currentSession = $request->get('session', Setting::get('session', '2025/2026'));

        // All sessions this student has data for (for the session selector)
        $availableSessions = DB::table('assessment')
            ->where('studentid', $id)
            ->whereNotNull('session')
            ->distinct()
            ->pluck('session')
            ->sortDesc()
            ->values();
        if ($availableSessions->isEmpty()) {
            $availableSessions = collect([$currentSession]);
        }

        // Get all students in this class
        $classStudentIds = Students::where('clas', $Students->clas)->pluck('id');

        // Item 5: Filter results by current session
        $StudentsResult = Assessment::where('studentid', $id)
            ->where(function($q) use ($currentSession) {
                $q->where('session', $currentSession)->orWhereNull('session');
            })->get();

        // Calculate subject position using stored sbjposi (auto-computed by recalcSubjectPositions)
        foreach ($StudentsResult as $result) {
            $result->subject_position = $result->sbjposi ?? 1;
            // Count class size for this subject
            $result->class_size = Assessment::where('subject', $result->subject)
                ->whereIn('studentid', $classStudentIds)
                ->where(function($q) use ($currentSession) {
                    $q->where('session', $currentSession)->orWhereNull('session');
                })->count();
        }

        // Overall class position
        $classSize = $classStudentIds->count();
        $studentSums = [];
        foreach ($classStudentIds as $sid) {
            $studentSums[(int)$sid] = (float) Assessment::where('studentid', $sid)
                ->where(function($q) use ($currentSession) {
                    $q->where('session', $currentSession)->orWhereNull('session');
                })->sum('total');
        }
        arsort($studentSums);
        $rank = array_search((int)$id, array_keys($studentSums));
        $overallPosition = ($rank !== false) ? (int)$rank + 1 : $classSize;
        $v = $overallPosition % 100;
        $suffix = ($v >= 11 && $v <= 13) ? 'th' : ([1=>'st',2=>'nd',3=>'rd'][$overallPosition % 10] ?? 'th');
        $overallPositionOrdinal = $overallPosition . $suffix;
        $isJSS = str_starts_with(strtoupper($Students->clas), 'JSS');

        $Psychomotor = Psychomotor::where('studentid', $id)->first();

        $fullname = $Students->surname . " " . $Students->othername;
        $Class_name_result = $Students->clas;

        $classDocuments = ClassDocument::where('class_name', $Students->clas)
            ->where('session', $currentSession)
            ->orderBy('type')
            ->get()
            ->filter(fn($doc) => $this->documentVisibleToStudent($doc, $Students->parent))
            ->values();

        $data = [
            'fullname'               => $fullname,
            'studid'                 => $Students->studentid,
            'clas'                   => $Students->clas,
            'id'                     => $id,
            'ppt'                    => $Students->passport,
            'Students'               => $Students,
            'StudentsResult'         => $StudentsResult,
            'Psychomotor'            => $Psychomotor,
            'Class_name_result'      => $Class_name_result,
            'classSize'              => $classSize,
            'overallPositionOrdinal' => $overallPositionOrdinal,
            'isJSS'                  => $isJSS,
            'term'                   => Setting::get('term', '1ST'),
            'session'                => $currentSession,
            'termEnds'               => Setting::get('term_ends', ''),
            'nextTermBegins'         => Setting::get('next_term_begins', ''),
            'availableSessions'      => $availableSessions,
            'selectedSession'        => $currentSession,
            'classDocuments'         => $classDocuments,
        ];

        return view('dashboard.viewresult', $data);
    } catch (\Throwable $exception) {
        \Log::error('viewresult error: ' . $exception->getMessage());
        return redirect()->back()->with('error', 'Unable to load student result');
    }
}



public function myresult(Request $request)
{
    try {

        // Validate Registration Number
        $request->validate([
            'studentid' => 'required|string'
        ]);

        $regNo = trim($request->studentid);
        $Students = Students::where('studentid', $regNo)->first();

        if (!$Students) {
            return redirect()->back()->with('error', 'Student not found');
        }

        $id = $Students->id;

        $availableSessions = DB::table('assessment')
            ->where('studentid', $id)
            ->whereNotNull('session')
            ->distinct()->pluck('session')
            ->sortDesc()->values();
        if ($availableSessions->isEmpty()) {
            $availableSessions = collect([Setting::get('session', '2025/2026')]);
        }
        $currentSession = $request->get('session', Setting::get('session', '2025/2026'));

        // Get all students in the same class
        $classStudentIds = Students::where('clas', $Students->clas)->pluck('id');

        // Filter results by selected session
        $StudentsResult = Assessment::where('studentid', $id)
            ->where(function($q) use ($currentSession) {
                $q->where('session', $currentSession)->orWhereNull('session');
            })->get();

        // Use stored sbjposi
        foreach ($StudentsResult as $result) {
            $result->subject_position = $result->sbjposi ?? 1;
            $result->class_size = Assessment::where('subject', $result->subject)
                ->whereIn('studentid', $classStudentIds)
                ->where(function($q) use ($currentSession) {
                    $q->where('session', $currentSession)->orWhereNull('session');
                })->count();
        }

        // Overall class position
        $classSize = $classStudentIds->count();
        $studentSums = [];
        foreach ($classStudentIds as $sid) {
            $studentSums[(int)$sid] = (float) Assessment::where('studentid', $sid)
                ->where(function($q) use ($currentSession) {
                    $q->where('session', $currentSession)->orWhereNull('session');
                })->sum('total');
        }
        arsort($studentSums);
        $rank = array_search((int)$id, array_keys($studentSums));
        $overallPosition = ($rank !== false) ? (int)$rank + 1 : $classSize;
        $v = $overallPosition % 100;
        $suffix = ($v >= 11 && $v <= 13) ? 'th' : ([1=>'st',2=>'nd',3=>'rd'][$overallPosition % 10] ?? 'th');
        $overallPositionOrdinal = $overallPosition . $suffix;
        $isJSS = str_starts_with(strtoupper($Students->clas), 'JSS');

        $Psychomotor = Psychomotor::where('studentid', $id)->first();
        $fullname = $Students->surname . " " . $Students->othername;
        $Class_name_result = $Students->clas;

        $classDocuments = ClassDocument::where('class_name', $Students->clas)
            ->where('session', $currentSession)
            ->orderBy('type')
            ->get()
            ->filter(fn($doc) => $this->documentVisibleToStudent($doc, $Students->parent))
            ->values();

        $data = [
            'fullname'               => $fullname,
            'studid'                 => $Students->studentid,
            'clas'                   => $Students->clas,
            'id'                     => $id,
            'ppt'                    => $Students->passport,
            'Students'               => $Students,
            'StudentsResult'         => $StudentsResult,
            'Psychomotor'            => $Psychomotor,
            'Class_name_result'      => $Class_name_result,
            'classSize'              => $classSize,
            'overallPositionOrdinal' => $overallPositionOrdinal,
            'isJSS'                  => $isJSS,
            'availableSessions'      => $availableSessions,
            'selectedSession'        => $currentSession,
            'term'                   => Setting::get('term', '1ST'),
            'session'                => $currentSession,
            'termEnds'               => Setting::get('term_ends', ''),
            'nextTermBegins'         => Setting::get('next_term_begins', ''),
            'classDocuments'         => $classDocuments,
        ];

        return view('dashboard.viewresult', $data);

    } catch (\Throwable $exception) {
        \Log::error('myresult error: ' . $exception->getMessage());
        return redirect()->back()->with('error', 'Unable to load student result');
    }
}

    // ---------------------------------------------------------------
    // Commandant Signature
    // ---------------------------------------------------------------

    public function signaturePage()
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $sigFile = Setting::get('commandant_signature', '');
        $sigPath = $sigFile ? public_path('signatures/' . $sigFile) : null;
        $hasSignature = $sigPath && file_exists($sigPath);
        $sigUrl = $hasSignature
            ? asset('signatures/' . $sigFile) . '?v=' . filemtime($sigPath)
            : null;

        return view('dashboard.commandant_signature', compact('hasSignature', 'sigUrl'));
    }

    public function signatureSave(Request $request)
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $dir = public_path('signatures');
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        if ($request->hasFile('signature_file')) {
            $request->validate([
                'signature_file' => 'required|image|mimes:png,jpg,jpeg|max:3072',
            ]);
            $ext      = $request->file('signature_file')->getClientOriginalExtension();
            $filename = 'commandant_signature.' . strtolower($ext);
            $request->file('signature_file')->move($dir, $filename);
            Setting::set('commandant_signature', $filename);

        } elseif ($request->filled('signature_data')) {
            $raw      = preg_replace('/^data:image\/\w+;base64,/', '', $request->input('signature_data'));
            $decoded  = base64_decode($raw);
            if (!$decoded) {
                return back()->with('error', 'Invalid signature data. Please try again.');
            }
            $filename = 'commandant_signature.png';
            file_put_contents($dir . '/' . $filename, $decoded);
            Setting::set('commandant_signature', $filename);

        } else {
            return back()->with('error', 'No signature provided. Please upload an image or draw a signature.');
        }

        return back()->with('success', 'Commandant signature saved successfully!');
    }

    public function signatureDelete()
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $sigFile = Setting::get('commandant_signature', '');
        if ($sigFile) {
            $path = public_path('signatures/' . $sigFile);
            if (file_exists($path)) @unlink($path);
            Setting::set('commandant_signature', '');
        }

        return back()->with('success', 'Signature cleared.');
    }

    public function settings()
    {
        if (auth()->user()->status !== 'Admin') abort(403);
        $settings = [
            'term'             => Setting::get('term', '1ST'),
            'session'          => Setting::get('session', '2025/2026'),
            'term_ends'        => Setting::get('term_ends', ''),
            'next_term_begins' => Setting::get('next_term_begins', ''),
            'term_locked'      => Setting::get('term_locked', '0'), // Item 2
        ];
        return view('dashboard.settings', compact('settings'));
    }

    public function savesettings(Request $request)
    {
        if (auth()->user()->status !== 'Admin') abort(403);
        Setting::set('term',             $request->term);
        Setting::set('session',          $request->session);
        Setting::set('term_ends',        $request->term_ends);
        Setting::set('next_term_begins', $request->next_term_begins);
        // Item 2: Result lock toggle
        Setting::set('term_locked',      $request->has('term_locked') ? '1' : '0');
        return redirect()->back()->with('success', 'Settings saved successfully!');
    }

    public function broadsheet()
        {
            $Classteacher = Classteacher::where('techears', auth()->id())->first();
                if($Classteacher){
                    $classid = $Classteacher->ClassId;
                    $class = Classes::where('id', $classid)->first();
                    $class_name = $class->name;

                    $Classes = Classes::where('name', $class_name)->get();

                    $data = array('Classes'=>$Classes);
                    return view('dashboard.broadsheet',$data);
                }else{
                    $Classes = Classes::all();
                    $data = array('Classes'=>$Classes);
                    return view('dashboard.broadsheet',$data);
                }


        }

        public function checkresult()
        {
            $availableSessions = DB::table('assessment')
                ->whereNotNull('session')
                ->distinct()->pluck('session')
                ->sortDesc()->values();
            if ($availableSessions->isEmpty()) {
                $availableSessions = collect([Setting::get('session', '2025/2026')]);
            }
            return view('checkresult', ['availableSessions' => $availableSessions]);
        }


    public function broadsheet_class($id)
        {
            try{

            $Classsubject = Classuser::where('class_id', $id)->get();
            $claname =  Classuser::where('class_id', $id)->first();

            $cn =  Classes::where('id', $claname->class_id)->first();
            $classnamely =  $cn->name;

            $resultclassnamel = Str::substr($classnamely, 0, 3);
            $currentSession = Setting::get('session', '2025/2026');

// 1. Get all unique subjects assigned to this specific class
$availableSubjects = DB::table('class_user')
    ->where('class_id', $id)
    ->pluck('subject')
    ->unique();

// 2. Fetch students with their assessments (Item 5: session filter)
$broadsheet = Students::where('clas', $classnamely)
    ->with(['assessments' => function($q) use ($currentSession) {
        $q->where(function($q2) use ($currentSession) {
            $q2->where('session', $currentSession)->orWhereNull('session');
        });
    }])
    ->get()
    ->map(function ($student) use ($availableSubjects) {
        foreach ($availableSubjects as $subjectName) {
            $score = $student->assessments->where('subject', $subjectName)->first();
            $student->$subjectName = $score ? $score->total : 0;
        }
        $student->no_of_subjects = $student->assessments->count();
        $student->total_score    = $student->assessments->sum('total');
        $student->average_score  = $student->assessments->count() > 0
            ? $student->assessments->avg('total') : 0;
        return $student;
    })
    ->sortByDesc('total_score')
    ->values();

    $isJSS = str_starts_with(strtoupper($classnamely), 'JSS');

    $subjectSummaries = $availableSubjects->mapWithKeys(function ($subjectName) use ($broadsheet, $isJSS) {
        $scores = $broadsheet->pluck($subjectName);
        if ($isJSS) {
            return [$subjectName => [
                'average' => $scores->avg(),
                'A' => $scores->filter(fn($s) => $s >= 70)->count(),
                'B' => $scores->filter(fn($s) => $s >= 60 && $s < 70)->count(),
                'C' => $scores->filter(fn($s) => $s >= 50 && $s < 60)->count(),
                'P' => $scores->filter(fn($s) => $s >= 40 && $s < 50)->count(),
                'F' => $scores->filter(fn($s) => $s < 40)->count(),
            ]];
        } else {
            return [$subjectName => [
                'average' => $scores->avg(),
                'A' => $scores->filter(fn($s) => $s >= 75)->count(),
                'B' => $scores->filter(fn($s) => $s >= 65 && $s < 75)->count(),
                'C' => $scores->filter(fn($s) => $s >= 50 && $s < 65)->count(),
                'P' => $scores->filter(fn($s) => $s >= 40 && $s < 50)->count(),
                'F' => $scores->filter(fn($s) => $s < 40)->count(),
            ]];
        }
    });

            $data = array(
                'id'              => $id,
                'subjectSummaries'=> $subjectSummaries,
                'availableSubjects'=> $availableSubjects,
                'Classsubject'    => $Classsubject,
                'broadsheet'      => $broadsheet,
                'claname'         => $claname,
                'classnamely'     => $classnamely,
                'resultclassnamel'=> $resultclassnamel,
                'isJSS'           => $isJSS,
                'term'            => Setting::get('term', '1ST'),
                'session'         => $currentSession,
                'termEnds'        => Setting::get('term_ends', ''),
                'nextTermBegins'  => Setting::get('next_term_begins', ''),
            );


            return view('dashboard.broadsheetclass',$data);

            } catch (Exception $exception) {
            return redirect()
                ->back()
                ->with('error', 'Network error');
        }
    }


    

    public function assignsubject($id)
    {
        try {

            $Teachers = users::where('id', $id)->first();
            $name_of_Teacher = $Teachers->name;
            $id_of_Teacher = $Teachers->id;

            $Subjects = Subjects::all();
            $Classes = Classes::all();

            // Pre-load existing subject assignments: subject_id => [class_id, class_id, ...]
            $assignedSubjects = DB::table('subj_user')
                ->where('techears', $id)
                ->get()
                ->groupBy('subjectsId')
                ->map(fn($rows) => $rows->pluck('class_id')->toArray())
                ->toArray();

            $data = array('Classes'=>$Classes,'name_of_Teacher'=>$name_of_Teacher,'id_of_Teacher'=>$id_of_Teacher,'Subjects'=>$Subjects, 'Teachers'=>$Teachers, 'assignedSubjects'=>$assignedSubjects);
            return view('dashboard.assignsubject',$data);
        } catch (\Exception $exception) {
            return redirect()
                ->back()
                ->with('error', 'Network error');
        }
    }

    public function subjtoteacher(Request $request)
{
    // class_ids[subject_id][] = array of class IDs for that subject
    $classIdsPerSubject = $request->class_ids ?? [];
    $teacherId = $request->subj_teach;

    if (empty($classIdsPerSubject)) {
        return back()->with('error', 'Please check at least one class for a subject.');
    }

    foreach ($classIdsPerSubject as $subjectId => $classIds) {
        $subject = Subjects::where('id', $subjectId)->first();
        if (!$subject) continue;

        foreach ($classIds as $classId) {
            $existsSubj = DB::table('subj_user')
                ->where('subjectsId', $subjectId)
                ->where('techears', $teacherId)
                ->where('class_id', $classId)
                ->exists();

            if (!$existsSubj) {
                DB::table('subj_user')->insert([
                    'subjectsId' => $subjectId,
                    'class_id'   => $classId,
                    'techears'   => $teacherId,
                    'user_id'    => auth()->id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $existsClass = DB::table('class_user')
                ->where('user_id', auth()->id())
                ->where('subject', $subject->name)
                ->where('class_id', $classId)
                ->exists();

            if (!$existsClass) {
                DB::table('class_user')->insert([
                    'user_id'    => auth()->id(),
                    'subject'    => $subject->name,
                    'class_id'   => $classId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    return back()->with('success', 'Subjects and classes assigned successfully.');
}


public function assignclass($id)
    {
        try {

            $Teachers = users::where('id', $id)->first();
            $name_of_Teacher = $Teachers->name;
            $id_of_Teacher = $Teachers->id;

            $Classes = Classes::all();

            // Pre-load existing class assignments for this teacher
            $assignedClasses = DB::table('classteach_user')
                ->where('techears', $id)
                ->pluck('ClassId')
                ->toArray();

            $data = array('name_of_Teacher'=>$name_of_Teacher,'id_of_Teacher'=>$id_of_Teacher,'Classes'=>$Classes, 'Teachers'=>$Teachers, 'assignedClasses'=>$assignedClasses);
            return view('dashboard.assignclass',$data);
        } catch (\Exception $exception) {
            return redirect()
                ->back()
                ->with('error', 'Network error');
        }
    }

     public function classtoteacher(Request $request)
{
    $selected = $request->class ?? [];
    $class_teach = $request->class_teach;

    if (empty($selected)) {
        return back()->with('error', 'Please select at least one class.');
    }

    foreach ($selected as $classId) {

            $exists = DB::table('classteach_user')
                ->where('ClassId', $classId)
                ->where('techears', $class_teach)
                ->where('user_id', auth()->id())
                ->exists();

            if (!$exists) {
                DB::table('classteach_user')->insert([
                    'ClassId' => $classId,
                    'techears' => $class_teach,
                    'user_id' => auth()->id(),
                ]);
            }
    }

    return back()->with('success', 'Class Assigned successfully');
}

    public function studentassessment()
    {
        if (auth()->user()->status === 'Admin') {
            $results = DB::table('subj_user')
                ->join('subjects', 'subj_user.subjectsId', '=', 'subjects.id')
                ->join('classes',  'subj_user.class_id',  '=', 'classes.id')
                ->select('subj_user.class_id', 'subj_user.subjectsId',
                         'subjects.name as subject_name', 'classes.name as class_name')
                ->get()
                ->unique(fn($r) => $r->class_id . '_' . $r->subjectsId)
                ->values();
        } else {
            $mySubjectIds = DB::table('subj_user')
                ->where('techears', auth()->id())
                ->pluck('subjectsId')->unique()->toArray();

            $results = DB::table('subj_user')
                ->whereIn('subjectsId', $mySubjectIds)
                ->join('subjects', 'subj_user.subjectsId', '=', 'subjects.id')
                ->join('classes',  'subj_user.class_id',  '=', 'classes.id')
                ->select('subj_user.class_id', 'subj_user.subjectsId',
                         'subjects.name as subject_name', 'classes.name as class_name')
                ->get()
                ->unique(fn($r) => $r->class_id . '_' . $r->subjectsId)
                ->values();
        }

        $currentSession = Setting::get('session', '2025/2026');

        // Attach progress stats to each row
        $results = $results->map(function ($row) use ($currentSession) {
            $classStudents = DB::table('students')
                ->where('clas', $row->class_name)->pluck('id');

            $row->total_students = $classStudents->count();

            $row->scored_students = DB::table('assessment')
                ->where('subject', $row->subject_name)
                ->whereIn('studentid', $classStudents)
                ->where(function ($q) use ($currentSession) {
                    $q->where('session', $currentSession)->orWhereNull('session');
                })
                ->where('exam', '>', 0)
                ->distinct()->count('studentid');

            return $row;
        });

        return view('dashboard.teacherssubjects', ['results' => $results]);
    }


         public function classassessment($id)
        {
                    $class = Classes::where('id', $id)->first();

                    $class_name = $class->name;

                    $StudentsList = Students::where('clas', $class_name)->get();

                    $data = array('Students'=>$StudentsList);
                    return view('dashboard.studentss',$data);
        }

    public function subjectScores($class_id, $subject_id)
    {
        $user = auth()->user();

        if ($user->status !== 'Admin') {
            // Allow access if the teacher teaches this subject in any class
            $teachesSubject = DB::table('subj_user')
                ->where('techears', $user->id)
                ->where('subjectsId', $subject_id)
                ->exists();
            if (!$teachesSubject) abort(403);
        }

        $class   = Classes::findOrFail($class_id);
        $subject = Subjects::findOrFail($subject_id);
        $term    = Setting::get('term', '1ST');
        $session = Setting::get('session', '2025/2026');

        $students = Students::where('clas', $class->name)->orderBy('surname')->get();

        $existingAssessments = Assessment::where('subject', $subject->name)
            ->whereIn('studentid', $students->pluck('id'))
            ->get()
            ->keyBy('studentid');

        return view('dashboard.subjectscores', [
            'class'               => $class,
            'subject'             => $subject,
            'students'            => $students,
            'existingAssessments' => $existingAssessments,
            'term'                => $term,
            'session'             => $session,
            'term_locked'         => Setting::get('term_locked', '0') === '1',
        ]);
    }

        public function viewteachers($id)
        {
            $teacher = Users::where('id', $id)->first();

             $teachersubject = DB::table('subj_user')
                ->where('techears', $id) // Replace with your actual pivot table name
                ->join('subjects', 'subj_user.subjectsId', '=', 'subjects.id')
                ->join('classes', 'subj_user.class_id', '=', 'classes.id')
                ->select(
                    'subj_user.*',
                    'subjects.name as subject_name',
                    'classes.name as class_name'
                )
                ->get();

                $teacherclass = DB::table('classteach_user')
                    ->where('techears', $id)
                    ->join('classes', 'classteach_user.ClassId', '=', 'classes.id')
                    ->select(
                        'classteach_user.*',
                        'classes.name as class_name'
                    )
                    ->get();



            $data = array('teacher'=>$teacher, 'teachersubject'=>$teachersubject, 'teacherclass'=>$teacherclass);
            return view('dashboard.viewteachers', $data);
        }



         public function unassignteacherfromsubject($id)
        {
            try {

                DB::table('subj_user')->where('id', $id)->delete();
                return redirect()->back()->with('success', 'Subject successfully unassigned from the Teacher');
            } catch (\Exception $exception) {
                return redirect()
                    ->back()
                    ->with('error', 'Network error');
            }
        }

            public function unassignteacherfromclass($id)
            {
                try {

                    DB::table('classteach_user')->where('id', $id)->delete();
                    return redirect()->back()->with('success2', 'Class successfully unassigned from the Teacher');
                } catch (\Exception $exception) {
                    return redirect()
                        ->back()
                        ->with('error', 'Network error');
                }
            }

    // ---------------------------------------------------------------
    // Item 4: Student Promotion
    // ---------------------------------------------------------------

    public function promote()
    {
        if (auth()->user()->status !== 'Admin') abort(403);
        $Classes = Classes::all();
        return view('dashboard.promote', compact('Classes'));
    }

    public function dopromote(Request $request)
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $request->validate([
            'from_class' => 'required|string',
            'to_class'   => 'required|string|different:from_class',
            'confirm'    => 'required|accepted',
        ]);

        $count = DB::table('students')
            ->where('clas', $request->from_class)
            ->count();

        DB::table('students')
            ->where('clas', $request->from_class)
            ->update(['clas' => $request->to_class, 'updated_at' => now()]);

        // Feature 9: log promotion history
        PromotionHistory::create([
            'from_class'    => $request->from_class,
            'to_class'      => $request->to_class,
            'student_count' => $count,
            'session'       => Setting::get('session', '2025/2026'),
            'promoted_by'   => auth()->id(),
            'created_at'    => now(),
        ]);

        return redirect()->route('promote')
            ->with('success', "{$count} student(s) successfully promoted from {$request->from_class} to {$request->to_class}.");
    }

    // ---------------------------------------------------------------
    // Item 3: Bulk Result Printing (printclass)
    // ---------------------------------------------------------------

    public function printclass($id)
    {
        try {
            $classRecord = Classes::findOrFail($id);
            $classnamely = $classRecord->name;
            $isJSS       = str_starts_with(strtoupper($classnamely), 'JSS');
            $term        = Setting::get('term', '1ST');
            $currentSession = Setting::get('session', '2025/2026');
            $termEnds    = Setting::get('term_ends', '');
            $nextTermBegins = Setting::get('next_term_begins', '');

            // Get all students in the class
            $allStudents = Students::where('clas', $classnamely)->get();
            $classStudentIds = $allStudents->pluck('id')->toArray();

            // Bulk load all assessments for students in this class
            $allAssessments = DB::table('assessment')
                ->whereIn('studentid', $classStudentIds)
                ->where(function($q) use ($currentSession) {
                    $q->where('session', $currentSession)->orWhereNull('session');
                })
                ->get()
                ->groupBy('studentid');

            // Bulk load all psychomotor records
            $allPsycho = DB::table('psychomotor')
                ->whereIn('studentid', $classStudentIds)
                ->get()
                ->keyBy('studentid');

            // Compute overall totals per student for ranking
            $studentTotals = [];
            foreach ($classStudentIds as $sid) {
                $studentTotals[$sid] = isset($allAssessments[$sid])
                    ? $allAssessments[$sid]->sum('total') : 0;
            }
            arsort($studentTotals);
            $rankMap = [];
            $pos = 1;
            foreach ($studentTotals as $sid => $total) {
                $rankMap[$sid] = $pos++;
            }

            // Compute classSize
            $classSize = count($classStudentIds);

            // Build ordinal helper
            $toOrdinal = function(int $n): string {
                $v = $n % 100;
                $suffix = ($v >= 11 && $v <= 13) ? 'th'
                    : ([1=>'st',2=>'nd',3=>'rd'][$n % 10] ?? 'th');
                return $n . $suffix;
            };

            $data = [
                'allStudents'       => $allStudents,
                'allAssessments'    => $allAssessments,
                'allPsycho'         => $allPsycho,
                'rankMap'           => $rankMap,
                'classSize'         => $classSize,
                'classnamely'       => $classnamely,
                'isJSS'             => $isJSS,
                'term'              => $term,
                'session'           => $currentSession,
                'termEnds'          => $termEnds,
                'nextTermBegins'    => $nextTermBegins,
                'toOrdinal'         => $toOrdinal,
            ];

            return view('dashboard.printclass', $data);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Unable to load class results: ' . $e->getMessage());
        }
    }

    public function myProfile()
    {
        $user           = auth()->user();
        $currentSession = Setting::get('session', '2025/2026');

        $subjectAssignments = DB::table('subj_user')
            ->where('techears', $user->id)
            ->join('subjects', 'subj_user.subjectsId', '=', 'subjects.id')
            ->join('classes',  'subj_user.class_id',  '=', 'classes.id')
            ->select('subj_user.id', 'subj_user.class_id', 'subj_user.subjectsId',
                     'subjects.name as subject_name', 'classes.name as class_name')
            ->get()
            ->map(function ($row) use ($currentSession) {
                $classStudents = DB::table('students')
                    ->where('clas', $row->class_name)->pluck('id');
                $row->total_students  = $classStudents->count();
                $row->scored_students = DB::table('assessment')
                    ->where('subject', $row->subject_name)
                    ->whereIn('studentid', $classStudents)
                    ->where(function ($q) use ($currentSession) {
                        $q->where('session', $currentSession)->orWhereNull('session');
                    })
                    ->where('exam', '>', 0)
                    ->distinct()->count('studentid');
                return $row;
            });

        $classAssignments = DB::table('classteach_user')
            ->where('techears', $user->id)
            ->join('classes', 'classteach_user.ClassId', '=', 'classes.id')
            ->select('classteach_user.*', 'classes.name as class_name')
            ->get();

        return view('dashboard.myprofile', [
            'user'               => $user,
            'subjectAssignments' => $subjectAssignments,
            'classAssignments'   => $classAssignments,
            'currentSession'     => $currentSession,
            'term'               => Setting::get('term', '1ST'),
        ]);
    }

    public function auditlog()
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $logs = DB::table('assessment_logs as al')
            ->leftJoin('users',    'al.user_id',   '=', 'users.id')
            ->leftJoin('students', 'al.studentid', '=', 'students.id')
            ->select(
                'al.id', 'al.subject', 'al.session', 'al.term',
                'al.old_total', 'al.new_total', 'al.created_at',
                'users.name as teacher_name',
                DB::raw("CONCAT(students.surname, ' ', students.othername) as student_name"),
                'students.clas'
            )
            ->orderByDesc('al.created_at')
            ->limit(500)
            ->get();

        return view('dashboard.auditlog', ['logs' => $logs]);
    }

    // ---------------------------------------------------------------
    // Feature 4: Student Search
    // ---------------------------------------------------------------
    public function search(Request $request)
    {
        $q       = trim($request->get('q', ''));
        $results = collect();

        if (strlen($q) >= 2) {
            $results = DB::table('students')
                ->where(function ($query) use ($q) {
                    $query->where('surname',   'like', "%{$q}%")
                          ->orWhere('othername', 'like', "%{$q}%")
                          ->orWhere('studentid', 'like', "%{$q}%");
                })
                ->orderBy('surname')
                ->limit(50)
                ->get();
        }

        return view('dashboard.search_results', compact('results', 'q'));
    }

    // ---------------------------------------------------------------
    // Feature 1: Individual Result Slip PDF export
    // ---------------------------------------------------------------
    public function resultSlipExport($id)
    {
        $student        = Students::findOrFail($id);
        $currentSession = Setting::get('session', '2025/2026');
        $term           = Setting::get('term', '1ST');

        $results  = DB::table('assessment')
            ->where('studentid', $id)
            ->where(function ($q) use ($currentSession) {
                $q->where('session', $currentSession)->orWhereNull('session');
            })->orderBy('subject')->get();

        $psycho        = DB::table('psychomotor')->where('studentid', $id)->first();
        $classStudentIds = Students::where('clas', $student->clas)->pluck('id');
        $classSize       = $classStudentIds->count();

        $studentSums = [];
        foreach ($classStudentIds as $sid) {
            $studentSums[$sid] = (float) DB::table('assessment')
                ->where('studentid', $sid)
                ->where(function ($q) use ($currentSession) {
                    $q->where('session', $currentSession)->orWhereNull('session');
                })->sum('total');
        }
        arsort($studentSums);
        $rank     = array_search((int)$id, array_keys($studentSums));
        $position = ($rank !== false) ? (int)$rank + 1 : $classSize;
        $v        = $position % 100;
        $suffix   = ($v >= 11 && $v <= 13) ? 'th' : ([1=>'st',2=>'nd',3=>'rd'][$position % 10] ?? 'th');
        $posOrdinal = $position . $suffix;

        $isJSS          = str_starts_with(strtoupper($student->clas), 'JSS');
        $fullname       = $student->surname . ' ' . $student->othername;
        $termEnds       = Setting::get('term_ends', '');
        $nextTermBegins = Setting::get('next_term_begins', '');

        $sigFile = Setting::get('commandant_signature', '');
        $sigPath = $sigFile ? public_path('signatures/' . $sigFile) : null;
        $hasSig  = $sigPath && file_exists($sigPath);
        $sigUrl  = $hasSig ? asset('signatures/' . $sigFile) . '?v=' . filemtime($sigPath) : null;

        return view('dashboard.result_slip_export', compact(
            'student', 'fullname', 'results', 'psycho',
            'classSize', 'posOrdinal', 'isJSS',
            'currentSession', 'term', 'termEnds', 'nextTermBegins',
            'hasSig', 'sigFile', 'sigUrl'
        ));
    }

    // ---------------------------------------------------------------
    // Feature 5: Broadsheet Excel export
    // ---------------------------------------------------------------
    public function broadsheetExport($id)
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $classRecord    = Classes::findOrFail($id);
        $classnamely    = $classRecord->name;
        $currentSession = Setting::get('session', '2025/2026');
        $term           = Setting::get('term', '1ST');

        $subjects = DB::table('class_user')
            ->where('class_id', $id)->pluck('subject')->unique()->toArray();

        $broadsheet = Students::where('clas', $classnamely)
            ->with(['assessments' => function ($q) use ($currentSession) {
                $q->where(function ($q2) use ($currentSession) {
                    $q2->where('session', $currentSession)->orWhereNull('session');
                });
            }])->get()
            ->map(function ($student) use ($subjects) {
                foreach ($subjects as $subj) {
                    $score = $student->assessments->where('subject', $subj)->first();
                    $student->$subj = $score ? $score->total : 0;
                }
                $student->total_score   = $student->assessments->sum('total');
                $student->average_score = $student->assessments->count() > 0
                    ? $student->assessments->avg('total') : 0;
                return $student;
            })->sortByDesc('total_score')->values()->all();

        $filename = "Broadsheet_{$classnamely}_{$currentSession}_{$term}.xlsx";
        return Excel::download(
            new BroadsheetExport($broadsheet, $subjects, $classnamely, $currentSession, $term),
            $filename
        );
    }

    // ---------------------------------------------------------------
    // Feature 10: Bulk score import via Excel
    // ---------------------------------------------------------------
    public function bulkScoreImportForm()
    {
        if (auth()->user()->status !== 'Admin') abort(403);
        $session = Setting::get('session', '2025/2026');
        $term    = Setting::get('term', '1ST');
        return view('dashboard.bulk_score_import', compact('session', 'term'));
    }

    public function bulkScoreImport(Request $request)
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $request->validate(['score_file' => 'required|mimes:xlsx,csv']);

        $import = new ScoresImport();
        Excel::import($import, $request->file('score_file'));

        $msg = "Import complete: {$import->saved} score(s) saved.";
        if ($import->skipped) $msg .= " {$import->skipped} row(s) skipped.";

        return back()->with('success', $msg)
                     ->with('import_errors', $import->errors);
    }

    public function downloadScoreTemplate()
    {
        // Build a simple CSV template
        $csv  = "student_id,subject,ca1,ca2,exam\n";
        $csv .= "NNSS/001/2025,Mathematics,15,15,55\n";
        $csv .= "NNSS/002/2025,English Language,12,14,48\n";

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="score_import_template.csv"',
        ]);
    }

    // ---------------------------------------------------------------
    // Feature 9: Promotion history view
    // ---------------------------------------------------------------
    public function promotionHistory()
    {
        if (auth()->user()->status !== 'Admin') abort(403);
        $history = PromotionHistory::with([])->orderByDesc('created_at')->get()
            ->map(function ($h) {
                $h->promoter = DB::table('users')->where('id', $h->promoted_by)->value('name') ?? '—';
                return $h;
            });
        return view('dashboard.promotion_history', compact('history'));
    }

    public function cleanupDuplicates()
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $toKeep  = DB::table('class_user')
            ->select(DB::raw('MIN(id) as id'))
            ->groupBy('class_id', 'subject')
            ->pluck('id');

        $deleted = DB::table('class_user')->whereNotIn('id', $toKeep)->delete();

        return redirect()->route('settings')
            ->with('success', "Cleaned up {$deleted} duplicate subject assignment(s) from class_user.");
    }

    // ---------------------------------------------------------------
    // Class Documents (invoice, assignment, newsletter)
    // ---------------------------------------------------------------

    public function classDocuments(Request $request)
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $classes        = Classes::orderBy('name')->get();
        $defaultSession = Setting::get('session', '2025/2026');
        $defaultTerm    = Setting::get('term', '1ST');

        $filterClass   = $request->get('filter_class', '');
        $filterTerm    = $request->get('filter_term', '');
        $filterSession = $request->get('filter_session', '');

        $query = ClassDocument::orderByDesc('created_at');
        if ($filterClass)   $query->where('class_name', $filterClass);
        if ($filterTerm)    $query->where('term', $filterTerm);
        if ($filterSession) $query->where('session', $filterSession);

        $documents = $query->get();

        $allSessions = ClassDocument::distinct()->pluck('session')->sortDesc()->values();

        return view('dashboard.class_documents', compact(
            'documents', 'classes', 'defaultSession', 'defaultTerm',
            'filterClass', 'filterTerm', 'filterSession', 'allSessions'
        ));
    }

    public function uploadDocumentForm()
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $classes = Classes::orderBy('name')->get();
        $session = Setting::get('session', '2025/2026');
        $term    = Setting::get('term', '1ST');

        return view('dashboard.upload_document', compact('classes', 'session', 'term'));
    }

    public function storeDocument(Request $request)
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $request->validate([
            'class_names'   => 'required|array|min:1',
            'class_names.*' => 'required|string|max:100',
            'type'          => 'required|in:invoice,assignment,newsletter',
            'parent_status' => 'required_if:type,invoice|nullable|in:CIV,NO,NR',
            'title'         => 'required|string|max:255',
            'document'      => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'session'       => 'required|string|max:20',
            'term'          => 'required|in:1ST,2ND,3RD',
        ]);

        $file         = $request->file('document');
        $originalName = $file->getClientOriginalName();
        $filename     = time() . '_' . Str::slug(pathinfo($originalName, PATHINFO_FILENAME))
                        . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('documents'), $filename);

        $parentStatus = ($request->type === 'invoice') ? $request->parent_status : null;

        foreach ($request->class_names as $className) {
            ClassDocument::create([
                'class_name'    => $className,
                'type'          => $request->type,
                'parent_status' => $parentStatus,
                'title'         => $request->title,
                'filename'      => $filename,
                'original_name' => $originalName,
                'session'       => $request->session,
                'term'          => $request->term,
                'uploaded_by'   => auth()->id(),
            ]);
        }

        $count = count($request->class_names);
        $label = $count === 1 ? '1 class' : "{$count} classes";

        return redirect()->route('class.documents')
            ->with('success', "Document uploaded successfully for {$label}!");
    }

    public function deleteDocument($id)
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $doc = ClassDocument::findOrFail($id);
        $path = public_path('documents/' . $doc->filename);
        if (file_exists($path)) {
            @unlink($path);
        }
        $doc->delete();

        return redirect()->back()->with('success', 'Document deleted successfully.');
    }

    public function downloadDocument($id)
    {
        $doc  = ClassDocument::findOrFail($id);
        $path = public_path('documents/' . $doc->filename);

        if (!file_exists($path)) {
            abort(404, 'File not found.');
        }

        return response()->download($path, $doc->original_name);
    }

    // ---------------------------------------------------------------
    // Item 8: Dashboard with live statistics (handled in HomeController)
    // ---------------------------------------------------------------

    private function documentVisibleToStudent($doc, ?string $studentParent): bool
    {
        // Non-invoice documents are visible to everyone
        if ($doc->type !== 'invoice') return true;

        // Invoice with no parent filter: visible to all
        if (!$doc->parent_status) return true;

        $status = strtoupper(trim($doc->parent_status));
        $parent = strtoupper(trim($studentParent ?? ''));

        // NR and "Other Rank" are treated as the same category
        if ($status === 'NR') {
            return in_array($parent, ['NR', 'OTHER RANK', 'OTHER_RANK', 'NAVAL RATING']);
        }

        return $parent === $status;
    }

    private function normalizeClassGroup(string $name): ?string
    {
        $n = strtoupper(trim($name));
        $n = preg_replace('/^SSS\s+/', 'SS ', $n);
        if (preg_match('/^(JSS|SS)\s+(\d)/i', $n, $m)) {
            return strtoupper($m[1]) . ' ' . $m[2];
        }
        return null;
    }

    private function computeGroupedAnalysisData(string $session, string $term): array
    {
        $mainCol = match($term) {
            '1ST'   => 'firstterm',
            '2ND'   => 'secondterm',
            default => 'total',
        };

        $allClasses = Classes::orderBy('name')->get();

        $yearGroups = [];
        foreach ($allClasses as $class) {
            $g = $this->normalizeClassGroup($class->name);
            if ($g !== null) {
                $yearGroups[$g][] = $class->name;
            }
        }

        $sortOrder = ['JSS 1' => 1, 'JSS 2' => 2, 'JSS 3' => 3, 'SS 1' => 4, 'SS 2' => 5, 'SS 3' => 6];
        uksort($yearGroups, fn($a, $b) => ($sortOrder[$a] ?? 99) <=> ($sortOrder[$b] ?? 99));

        $groupData = [];

        foreach ($yearGroups as $groupName => $classNames) {
            $students = Students::whereIn('clas', $classNames)->orderBy('surname')->get();
            if ($students->isEmpty()) continue;

            $studentIds = $students->pluck('id')->toArray();
            $isJSS      = str_starts_with($groupName, 'JSS');
            $mc         = $mainCol;

            $allRecs = DB::table('assessment')
                ->whereIn('studentid', $studentIds)
                ->where(function ($q) use ($session) {
                    $q->where('session', $session)->orWhereNull('session');
                })->get();

            if ($allRecs->isEmpty()) continue;
            if ($term === '2ND' && $allRecs->where('secondterm', '>', 0)->isEmpty()) continue;
            if ($term === '3RD' && (
                $allRecs->where('secondterm', '>', 0)->isEmpty() ||
                $allRecs->where('total', '>', 0)->isEmpty()
            )) continue;

            $hasActualT3 = $allRecs->where('secondterm', '>', 0)->isNotEmpty()
                        && $allRecs->where('total', '>', 0)->isNotEmpty();

            $subjectRows = [];
            foreach ($allRecs->pluck('subject')->unique()->sort()->values() as $subj) {
                $sRecs = $allRecs->where('subject', $subj);
                $cnt   = $sRecs->count();
                if ($cnt === 0) continue;

                $avg        = round($sRecs->avg($mc), 1);
                $subjPassed = $sRecs->filter(fn($r) => $r->$mc >= 40)->count();

                if ($isJSS) {
                    $gradeA = $sRecs->filter(fn($r) => $r->$mc >= 70)->count();
                    $gradeB = $sRecs->filter(fn($r) => $r->$mc >= 60 && $r->$mc < 70)->count();
                } else {
                    $gradeA = $sRecs->filter(fn($r) => $r->$mc >= 75)->count();
                    $gradeB = $sRecs->filter(fn($r) => $r->$mc >= 65 && $r->$mc < 75)->count();
                }
                $boundary = $isJSS ? 60 : 65;
                $gradeC = $sRecs->filter(fn($r) => $r->$mc >= 50 && $r->$mc < $boundary)->count();
                $gradeP = $sRecs->filter(fn($r) => $r->$mc >= 40 && $r->$mc < 50)->count();
                $gradeF = $sRecs->filter(fn($r) => $r->$mc < 40)->count();
                $creditAbove = $gradeA + $gradeB + $gradeC;

                if (!$isJSS) {
                    $w_A1 = $sRecs->filter(fn($r) => $r->$mc >= 75)->count();
                    $w_B2 = $sRecs->filter(fn($r) => $r->$mc >= 70 && $r->$mc < 75)->count();
                    $w_B3 = $sRecs->filter(fn($r) => $r->$mc >= 65 && $r->$mc < 70)->count();
                    $w_C4 = $sRecs->filter(fn($r) => $r->$mc >= 60 && $r->$mc < 65)->count();
                    $w_C5 = $sRecs->filter(fn($r) => $r->$mc >= 55 && $r->$mc < 60)->count();
                    $w_C6 = $sRecs->filter(fn($r) => $r->$mc >= 50 && $r->$mc < 55)->count();
                    $w_D7 = $sRecs->filter(fn($r) => $r->$mc >= 45 && $r->$mc < 50)->count();
                    $w_E8 = $sRecs->filter(fn($r) => $r->$mc >= 40 && $r->$mc < 45)->count();
                    $w_F9 = $sRecs->filter(fn($r) => $r->$mc < 40)->count();
                } else {
                    $w_A1 = $w_B2 = $w_B3 = $w_C4 = $w_C5 = $w_C6 = $w_D7 = $w_E8 = $w_F9 = 0;
                }

                $subjectRows[] = [
                    'subject'     => $subj,
                    'students'    => $cnt,
                    'average'     => $avg,
                    'A' => $gradeA, 'B' => $gradeB, 'C' => $gradeC,
                    'P' => $gradeP, 'F' => $gradeF,
                    'creditAbove' => $creditAbove,
                    'noPass'      => $subjPassed,
                    'noFail'      => $gradeF,
                    'creditPct'   => $cnt > 0 ? round($creditAbove / $cnt * 100, 1) : 0,
                    'passPct'     => $cnt > 0 ? round($subjPassed  / $cnt * 100, 1) : 0,
                    'failPct'     => $cnt > 0 ? round($gradeF      / $cnt * 100, 1) : 0,
                    'w_A1' => $w_A1, 'w_B2' => $w_B2, 'w_B3' => $w_B3,
                    'w_C4' => $w_C4, 'w_C5' => $w_C5, 'w_C6' => $w_C6,
                    'w_D7' => $w_D7, 'w_E8' => $w_E8, 'w_F9' => $w_F9,
                    't1' => round($sRecs->avg('firstterm'), 1),
                    't2' => round($sRecs->avg('secondterm'), 1),
                    't3' => $hasActualT3 ? round($sRecs->avg('total'), 1) : 0,
                ];
            }

            if (empty($subjectRows)) continue;

            $totalSubj   = collect($subjectRows)->sum('students');
            $totalCredit = collect($subjectRows)->sum('creditAbove');
            $totalPass   = collect($subjectRows)->sum('noPass');
            $totalFail   = collect($subjectRows)->sum('noFail');

            $groupData[] = [
                'group'             => $groupName,
                'slug'              => preg_replace('/[^a-z0-9]+/', '-', strtolower($groupName)),
                'classes'           => $classNames,
                'studentCount'      => $students->count(),
                'isJSS'             => $isJSS,
                'subjects'          => $subjectRows,
                'totalSubjStudents' => $totalSubj,
                'totalCreditAbove'  => $totalCredit,
                'totalClassPass'    => $totalPass,
                'totalClassFail'    => $totalFail,
                'overallCreditPct'  => $totalSubj > 0 ? round($totalCredit / $totalSubj * 100, 1) : 0,
                'overallPassPct'    => $totalSubj > 0 ? round($totalPass   / $totalSubj * 100, 1) : 0,
                'overallFailPct'    => $totalSubj > 0 ? round($totalFail   / $totalSubj * 100, 1) : 0,
            ];
        }

        return $groupData;
    }

    private function computeAnalysisData(string $session, string $term): array
    {
        // Map selected term to the DB column that holds that term's score
        $mainCol = match($term) {
            '1ST'   => 'firstterm',
            '2ND'   => 'secondterm',
            default => 'total',   // 3RD
        };

        $allClasses = Classes::orderBy('name')->get();
        $classData  = [];

        foreach ($allClasses as $class) {
            $students = Students::where('clas', $class->name)->orderBy('surname')->get();
            if ($students->isEmpty()) continue;

            $studentIds = $students->pluck('id')->toArray();

            $allRecs = DB::table('assessment')
                ->whereIn('studentid', $studentIds)
                ->where(function ($q) use ($session) {
                    $q->where('session', $session)->orWhereNull('session');
                })->get();

            if ($allRecs->isEmpty()) continue;

            // Guard: only proceed when genuine scores exist for the requested term.
            // 2ND term needs secondterm > 0; 3RD term needs secondterm > 0 (2nd archived)
            // AND total > 0 (3rd term scores actually entered) to avoid showing stale
            // 1st-term data that's still sitting in the `total` column.
            if ($term === '2ND' && $allRecs->where('secondterm', '>', 0)->isEmpty()) continue;
            if ($term === '3RD' && (
                $allRecs->where('secondterm', '>', 0)->isEmpty() ||
                $allRecs->where('total', '>', 0)->isEmpty()
            )) continue;

            // 3rd term is only real when 2nd term has been archived AND total > 0.
            // Without this guard, `total` would show 1st-term raw scores as 3rd-term.
            $hasActualT3 = $allRecs->where('secondterm', '>', 0)->isNotEmpty()
                        && $allRecs->where('total', '>', 0)->isNotEmpty();

            $isJSS     = str_starts_with(strtoupper($class->name), 'JSS');
            $byStudent = $allRecs->groupBy('studentid');
            $mc        = $mainCol; // captured by arrow-function closures below

            $studentRows = [];
            foreach ($students as $student) {
                $recs = $byStudent->get($student->id, collect());
                if ($recs->isEmpty()) continue;

                $cnt   = $recs->count();
                $t1avg = round($recs->avg('firstterm'), 1);
                $t2avg = round($recs->avg('secondterm'), 1);
                $t3avg = $hasActualT3 ? round($recs->avg('total'), 1) : 0;

                // The score for the SELECTED term
                $termAvg = match($term) {
                    '1ST'   => $t1avg,
                    '2ND'   => $t2avg,
                    default => $t3avg,
                };

                // "Average" shown in the report:
                // 3RD term → cumulative avg of all available terms
                // 1ST / 2ND → that term's average only
                if ($term === '3RD') {
                    $divisor = ($t1avg > 0 ? 1 : 0) + ($t2avg > 0 ? 1 : 0) + 1;
                    $average = round(($t1avg + $t2avg + $t3avg) / $divisor, 1);
                } else {
                    $average = $termAvg;
                }

                $passed = $recs->where($mc, '>=', 40)->count();
                $failed = $cnt - $passed;

                $change = match($term) {
                    '1ST'   => null,
                    '2ND'   => ($t1avg > 0 ? round($t2avg - $t1avg, 1) : null),
                    default => ($t1avg > 0 ? round($t3avg - $t1avg, 1) : null),
                };

                $bestRec  = $recs->sortByDesc($mc)->first();
                $worstRec = $recs->sortBy($mc)->first();

                $studentRows[] = [
                    'id'      => $student->id,
                    'name'    => $student->surname . ' ' . $student->othername,
                    'sid'     => $student->studentid,
                    'subjects'=> $cnt,
                    'average' => $average,
                    't1'      => $t1avg,
                    't2'      => $t2avg,
                    't3'      => $t3avg,
                    'passed'  => $passed,
                    'failed'  => $failed,
                    'change'  => $change,
                    'best'    => $bestRec  ? $bestRec->subject  : '—',
                    'weakest' => $worstRec ? $worstRec->subject : '—',
                ];
            }

            if (empty($studentRows)) continue;

            usort($studentRows, fn($a, $b) => $b['average'] <=> $a['average']);

            $classAvg        = round(collect($studentRows)->avg('average'), 1);
            $totalRecs       = $allRecs->count();
            $passedRecs      = $allRecs->where($mc, '>=', 40)->count();
            $subjectPassRate = $totalRecs > 0 ? round($passedRecs / $totalRecs * 100, 1) : 0;
            $passedAll       = collect($studentRows)->where('failed', 0)->count();

            $mostImproved = collect($studentRows)
                ->filter(fn($s) => $s['change'] !== null)
                ->sortByDesc('change')->first();

            $top3 = collect($studentRows)->take(3)->values()->all();

            $subjectRows = [];
            $subjects = $allRecs->pluck('subject')->unique()->sort()->values();
            foreach ($subjects as $subj) {
                $sRecs = $allRecs->where('subject', $subj);
                $cnt   = $sRecs->count();
                if ($cnt === 0) continue;

                $avg  = round($sRecs->avg($mc), 1);
                $high = $sRecs->max($mc);
                $low  = $sRecs->min($mc);

                $highRec = $sRecs->sortByDesc($mc)->first();
                $lowRec  = $sRecs->sortBy($mc)->first();
                $highStu = $students->firstWhere('id', $highRec->studentid ?? 0);
                $lowStu  = $students->firstWhere('id', $lowRec->studentid ?? 0);

                $subjPassed = $sRecs->filter(fn($r) => $r->$mc >= 40)->count();

                if ($isJSS) {
                    $gradeA = $sRecs->filter(fn($r) => $r->$mc >= 70)->count();
                    $gradeB = $sRecs->filter(fn($r) => $r->$mc >= 60 && $r->$mc < 70)->count();
                } else {
                    $gradeA = $sRecs->filter(fn($r) => $r->$mc >= 75)->count();
                    $gradeB = $sRecs->filter(fn($r) => $r->$mc >= 65 && $r->$mc < 75)->count();
                }
                $boundary = $isJSS ? 60 : 65;
                $gradeC = $sRecs->filter(fn($r) => $r->$mc >= 50 && $r->$mc < $boundary)->count();
                $gradeP = $sRecs->filter(fn($r) => $r->$mc >= 40 && $r->$mc < 50)->count();
                $gradeF = $sRecs->filter(fn($r) => $r->$mc < 40)->count();

                $creditAbove = $gradeA + $gradeB + $gradeC;
                if (!$isJSS) {
                    $w_A1 = $sRecs->filter(fn($r) => $r->$mc >= 75)->count();
                    $w_B2 = $sRecs->filter(fn($r) => $r->$mc >= 70 && $r->$mc < 75)->count();
                    $w_B3 = $sRecs->filter(fn($r) => $r->$mc >= 65 && $r->$mc < 70)->count();
                    $w_C4 = $sRecs->filter(fn($r) => $r->$mc >= 60 && $r->$mc < 65)->count();
                    $w_C5 = $sRecs->filter(fn($r) => $r->$mc >= 55 && $r->$mc < 60)->count();
                    $w_C6 = $sRecs->filter(fn($r) => $r->$mc >= 50 && $r->$mc < 55)->count();
                    $w_D7 = $sRecs->filter(fn($r) => $r->$mc >= 45 && $r->$mc < 50)->count();
                    $w_E8 = $sRecs->filter(fn($r) => $r->$mc >= 40 && $r->$mc < 45)->count();
                    $w_F9 = $sRecs->filter(fn($r) => $r->$mc < 40)->count();
                } else {
                    $w_A1 = $w_B2 = $w_B3 = $w_C4 = $w_C5 = $w_C6 = $w_D7 = $w_E8 = $w_F9 = 0;
                }

                $subjectRows[] = [
                    'subject'     => $subj,
                    'students'    => $cnt,
                    'average'     => $avg,
                    'highest'     => $high,
                    'highName'    => $highStu ? $highStu->surname : '—',
                    'lowest'      => $low,
                    'lowName'     => $lowStu ? $lowStu->surname : '—',
                    'passRate'    => round($subjPassed / $cnt * 100, 1),
                    'A' => $gradeA, 'B' => $gradeB, 'C' => $gradeC,
                    'P' => $gradeP, 'F' => $gradeF,
                    'creditAbove' => $creditAbove,
                    'noPass'      => $subjPassed,
                    'noFail'      => $gradeF,
                    'creditPct'   => $cnt > 0 ? round($creditAbove / $cnt * 100, 1) : 0,
                    'passPct'     => $cnt > 0 ? round($subjPassed  / $cnt * 100, 1) : 0,
                    'failPct'     => $cnt > 0 ? round($gradeF      / $cnt * 100, 1) : 0,
                    'w_A1' => $w_A1, 'w_B2' => $w_B2, 'w_B3' => $w_B3,
                    'w_C4' => $w_C4, 'w_C5' => $w_C5, 'w_C6' => $w_C6,
                    'w_D7' => $w_D7, 'w_E8' => $w_E8, 'w_F9' => $w_F9,
                    't1'   => round($sRecs->avg('firstterm'), 1),
                    't2'   => round($sRecs->avg('secondterm'), 1),
                    't3'   => $hasActualT3 ? round($sRecs->avg('total'), 1) : 0,
                ];
            }

            usort($subjectRows, fn($a, $b) => $b['average'] <=> $a['average']);

            $classTotalSubjStudents = collect($subjectRows)->sum('students');
            $classTotalCreditAbove  = collect($subjectRows)->sum('creditAbove');
            $classTotalPass         = collect($subjectRows)->sum('noPass');
            $classTotalFail         = collect($subjectRows)->sum('noFail');
            $classOverallCreditPct  = $classTotalSubjStudents > 0 ? round($classTotalCreditAbove / $classTotalSubjStudents * 100, 1) : 0;
            $classOverallPassPct    = $classTotalSubjStudents > 0 ? round($classTotalPass         / $classTotalSubjStudents * 100, 1) : 0;
            $classOverallFailPct    = $classTotalSubjStudents > 0 ? round($classTotalFail         / $classTotalSubjStudents * 100, 1) : 0;

            $spread = ['<40' => 0, '40-49' => 0, '50-59' => 0, '60-69' => 0, '70-79' => 0, '80+' => 0];
            foreach ($studentRows as $sr) {
                $a = $sr['average'];
                if ($a < 40)     $spread['<40']++;
                elseif ($a < 50) $spread['40-49']++;
                elseif ($a < 60) $spread['50-59']++;
                elseif ($a < 70) $spread['60-69']++;
                elseif ($a < 80) $spread['70-79']++;
                else             $spread['80+']++;
            }

            $classData[] = [
                'class'               => $class->name,
                'slug'                => preg_replace('/[^a-z0-9]+/', '-', strtolower($class->name)),
                'studentCount'        => count($studentRows),
                'classAvg'            => $classAvg,
                'passRate'            => $subjectPassRate,
                'passedAll'           => $passedAll,
                'mostImproved'        => $mostImproved,
                'top3'                => $top3,
                'students'            => $studentRows,
                'subjects'            => $subjectRows,
                'isJSS'               => $isJSS,
                'spread'              => $spread,
                'totalSubjStudents'   => $classTotalSubjStudents,
                'totalCreditAbove'    => $classTotalCreditAbove,
                'totalClassPass'      => $classTotalPass,
                'totalClassFail'      => $classTotalFail,
                'overallCreditPct'    => $classOverallCreditPct,
                'overallPassPct'      => $classOverallPassPct,
                'overallFailPct'      => $classOverallFailPct,
            ];
        }

        $totalStudents   = collect($classData)->sum('studentCount');
        $totalClasses    = count($classData);
        $overallAvg      = $totalClasses > 0 ? round(collect($classData)->avg('classAvg'), 1) : 0;
        $overallPassRate = $totalClasses > 0 ? round(collect($classData)->avg('passRate'), 1) : 0;

        return compact('classData', 'totalStudents', 'totalClasses', 'overallAvg', 'overallPassRate');
    }

    public function resultAnalysis(Request $request)
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $defaultSession = Setting::get('session', '2025/2026');
        $defaultTerm    = Setting::get('term', '1ST');
        $session        = $request->get('session', $defaultSession);
        $currentTerm    = $request->get('term', $defaultTerm);

        $allSessions = DB::table('assessment')
            ->whereNotNull('session')
            ->distinct()->pluck('session')
            ->sortDesc()->values();
        if ($allSessions->isEmpty()) {
            $allSessions = collect([$defaultSession]);
        }

        $data      = $this->computeAnalysisData($session, $currentTerm);
        $groupData = $this->computeGroupedAnalysisData($session, $currentTerm);

        return view('dashboard.result_analysis', array_merge($data, compact(
            'session', 'currentTerm', 'allSessions', 'groupData'
        )));
    }

    public function resultAnalysisExport(Request $request)
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $defaultSession = Setting::get('session', '2025/2026');
        $defaultTerm    = Setting::get('term', '1ST');
        $session        = $request->get('session', $defaultSession);
        $currentTerm    = $request->get('term', $defaultTerm);
        $filterClass    = $request->get('class', null);

        $data      = $this->computeAnalysisData($session, $currentTerm);
        $groupData = $this->computeGroupedAnalysisData($session, $currentTerm);

        if ($filterClass) {
            $data['classData'] = array_values(
                array_filter($data['classData'], fn($cd) => $cd['class'] === $filterClass)
            );
            $data['totalClasses']    = count($data['classData']);
            $data['totalStudents']   = collect($data['classData'])->sum('studentCount');
            $data['overallAvg']      = count($data['classData']) > 0 ? round(collect($data['classData'])->avg('classAvg'), 1) : 0;
            $data['overallPassRate'] = count($data['classData']) > 0 ? round(collect($data['classData'])->avg('passRate'), 1) : 0;
            $groupData = [];
        }

        $singleClass = $filterClass && count($data['classData']) === 1;

        return view('dashboard.result_analysis_export', array_merge($data, compact(
            'session', 'currentTerm', 'singleClass', 'filterClass', 'groupData'
        )));
    }

    public function resultAnalysisComprehensiveExport(Request $request)
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $defaultSession = Setting::get('session', '2025/2026');
        $defaultTerm    = Setting::get('term', '1ST');
        $session        = $request->get('session', $defaultSession);
        $currentTerm    = $request->get('term', $defaultTerm);
        $filterClass    = $request->get('class', null);

        $data = $this->computeAnalysisData($session, $currentTerm);

        if ($filterClass) {
            $data['classData'] = array_values(
                array_filter($data['classData'], fn($cd) => $cd['class'] === $filterClass)
            );
            $data['totalClasses']    = count($data['classData']);
            $data['totalStudents']   = collect($data['classData'])->sum('studentCount');
            $data['overallAvg']      = count($data['classData']) > 0 ? round(collect($data['classData'])->avg('classAvg'), 1) : 0;
            $data['overallPassRate'] = count($data['classData']) > 0 ? round(collect($data['classData'])->avg('passRate'), 1) : 0;
        }

        $singleClass = $filterClass && count($data['classData']) === 1;

        return view('dashboard.result_analysis_comprehensive_export', array_merge($data, compact(
            'session', 'currentTerm', 'singleClass', 'filterClass'
        )));
    }

    public function resultAnalysisGroupExport(Request $request)
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $session     = $request->get('session', Setting::get('session', '2025/2026'));
        $currentTerm = $request->get('term',    Setting::get('term', '1ST'));
        $filterGroup = $request->get('group');

        $allGroupData = $this->computeGroupedAnalysisData($session, $currentTerm);

        if ($filterGroup) {
            $allGroupData = array_values(array_filter($allGroupData, fn($g) => $g['group'] === $filterGroup));
        }

        return view('dashboard.result_analysis_group_export', compact('allGroupData', 'session', 'currentTerm', 'filterGroup'));
    }

    // ---------------------------------------------------------------
    // Cumulative / Annual Analysis (cross-term average for a session)
    // ---------------------------------------------------------------

    private function computeCumulativeData(string $session): array
    {
        // Probe term availability using ONLY session-tagged records so that old
        // null-session records from previous years don't create false positives.
        // Fall back to null-session records only when no tagged records exist.
        $probe = DB::table('assessment')->where('session', $session)->get();
        if ($probe->isEmpty()) {
            $probe = DB::table('assessment')->whereNull('session')->get();
        }

        $hasT1 = $probe->where('firstterm',  '>', 0)->isNotEmpty();
        $hasT2 = $probe->where('secondterm', '>', 0)->isNotEmpty();
        $hasT3 = $hasT2 && $probe->where('total', '>', 0)->isNotEmpty();

        $canAnalyse = $hasT1 && $hasT2;
        $classData  = [];

        if ($canAnalyse) {
            $allClasses = Classes::orderBy('name')->get();

            foreach ($allClasses as $class) {
                $students = Students::where('clas', $class->name)->orderBy('surname')->get();
                if ($students->isEmpty()) continue;

                $studentIds = $students->pluck('id')->toArray();

                // Same session-exact strategy: avoid null-session contamination
                $allRecs = DB::table('assessment')
                    ->whereIn('studentid', $studentIds)
                    ->where('session', $session)
                    ->get();
                if ($allRecs->isEmpty()) {
                    $allRecs = DB::table('assessment')
                        ->whereIn('studentid', $studentIds)
                        ->whereNull('session')
                        ->get();
                }

                if ($allRecs->isEmpty()) continue;

                // Per-class term availability (uses the same clean records)
                $clsT1 = $allRecs->where('firstterm',  '>', 0)->isNotEmpty();
                $clsT2 = $allRecs->where('secondterm', '>', 0)->isNotEmpty();
                $clsT3 = $clsT2 && $allRecs->where('total', '>', 0)->isNotEmpty();

                if (!$clsT1 || !$clsT2) continue;

                $isJSS     = str_starts_with(strtoupper($class->name), 'JSS');
                $byStudent = $allRecs->groupBy('studentid');

                // Helper: cumulative average for a single record
                $cumRec = function ($r) use ($clsT3) {
                    $sum = 0; $n = 0;
                    if ($r->firstterm  > 0) { $sum += $r->firstterm;  $n++; }
                    if ($r->secondterm > 0) { $sum += $r->secondterm; $n++; }
                    if ($clsT3 && $r->total > 0) { $sum += $r->total; $n++; }
                    return $n > 0 ? $sum / $n : 0;
                };

                $studentRows = [];
                foreach ($students as $student) {
                    $recs = $byStudent->get($student->id, collect());
                    if ($recs->isEmpty()) continue;

                    $cnt   = $recs->count();
                    $t1avg = round($recs->avg('firstterm'), 1);
                    $t2avg = round($recs->avg('secondterm'), 1);
                    $t3avg = $clsT3 ? round($recs->avg('total'), 1) : null;

                    // Per-subject cumulative averages
                    $subCums = [];
                    foreach ($recs as $rec) {
                        $subCums[$rec->subject] = $cumRec($rec);
                    }

                    $cumAvg  = count($subCums) > 0 ? round(array_sum($subCums) / count($subCums), 1) : 0;
                    $passed  = count(array_filter($subCums, fn($v) => $v >= 40));
                    $failed  = count($subCums) - $passed;
                    $best    = !empty($subCums) ? array_key_first(array_filter($subCums, fn($v) => $v === max($subCums))) : '—';
                    $weakest = !empty($subCums) ? array_key_first(array_filter($subCums, fn($v) => $v === min($subCums))) : '—';

                    $change = null;
                    if ($t1avg > 0 && $clsT3 && $t3avg !== null) {
                        $change = round($t3avg - $t1avg, 1);
                    } elseif ($t1avg > 0) {
                        $change = round($t2avg - $t1avg, 1);
                    }

                    $studentRows[] = [
                        'id'      => $student->id,
                        'name'    => $student->surname . ' ' . $student->othername,
                        'sid'     => $student->studentid,
                        'subjects'=> $cnt,
                        'cumAvg'  => $cumAvg,
                        't1'      => $t1avg,
                        't2'      => $t2avg,
                        't3'      => $t3avg,
                        'passed'  => $passed,
                        'failed'  => $failed,
                        'change'  => $change,
                        'best'    => $best ?: '—',
                        'weakest' => $weakest ?: '—',
                    ];
                }

                if (empty($studentRows)) continue;

                usort($studentRows, fn($a, $b) => $b['cumAvg'] <=> $a['cumAvg']);

                $classAvg    = round(collect($studentRows)->avg('cumAvg'), 1);
                $classAvgT1  = round(collect($studentRows)->avg('t1'), 1);
                $classAvgT2  = round(collect($studentRows)->avg('t2'), 1);
                $classAvgT3  = $clsT3 ? round(collect($studentRows)->filter(fn($s) => $s['t3'] !== null)->avg('t3'), 1) : null;
                $passedAll   = collect($studentRows)->where('failed', 0)->count();

                // Pass rate based on cumulative subject averages
                $totalSub  = 0; $passedSub = 0;
                foreach ($allRecs as $rec) {
                    $cv = $cumRec($rec);
                    $totalSub++;
                    if ($cv >= 40) $passedSub++;
                }
                $passRate = $totalSub > 0 ? round($passedSub / $totalSub * 100, 1) : 0;

                $mostImproved = collect($studentRows)
                    ->filter(fn($s) => $s['change'] !== null)
                    ->sortByDesc('change')->first();

                $top3 = collect($studentRows)->take(3)->values()->all();

                // Per-subject cumulative analysis
                $subjectRows = [];
                $subjects = $allRecs->pluck('subject')->unique()->sort()->values();
                foreach ($subjects as $subj) {
                    $sRecs = $allRecs->where('subject', $subj);
                    $cnt   = $sRecs->count();
                    if ($cnt === 0) continue;

                    $cumEntries = $sRecs->map(fn($r) => [
                        'studentid' => $r->studentid,
                        'cumAvg'    => $cumRec($r),
                    ]);
                    $cumValues = $cumEntries->pluck('cumAvg');

                    $avg      = round($cumValues->avg(), 1);
                    $highItem = $cumEntries->sortByDesc('cumAvg')->first();
                    $lowItem  = $cumEntries->sortBy('cumAvg')->first();
                    $highStu  = $students->firstWhere('id', $highItem['studentid'] ?? 0);
                    $lowStu   = $students->firstWhere('id', $lowItem['studentid'] ?? 0);

                    $subjPassed = $cumValues->filter(fn($v) => $v >= 40)->count();
                    $boundary   = $isJSS ? 60 : 65;

                    if ($isJSS) {
                        $gradeA = $cumValues->filter(fn($v) => $v >= 70)->count();
                        $gradeB = $cumValues->filter(fn($v) => $v >= 60 && $v < 70)->count();
                    } else {
                        $gradeA = $cumValues->filter(fn($v) => $v >= 75)->count();
                        $gradeB = $cumValues->filter(fn($v) => $v >= 65 && $v < 75)->count();
                    }
                    $gradeC = $cumValues->filter(fn($v) => $v >= 50 && $v < $boundary)->count();
                    $gradeP = $cumValues->filter(fn($v) => $v >= 40 && $v < 50)->count();
                    $gradeF = $cumValues->filter(fn($v) => $v < 40)->count();

                    $subjectRows[] = [
                        'subject'  => $subj,
                        'students' => $cnt,
                        'cumAvg'   => $avg,
                        'highest'  => round($cumValues->max(), 1),
                        'highName' => $highStu ? $highStu->surname : '—',
                        'lowest'   => round($cumValues->min(), 1),
                        'lowName'  => $lowStu  ? $lowStu->surname  : '—',
                        'passRate' => round($subjPassed / $cnt * 100, 1),
                        'A' => $gradeA, 'B' => $gradeB, 'C' => $gradeC,
                        'P' => $gradeP, 'F' => $gradeF,
                        't1Avg' => round($sRecs->avg('firstterm'), 1),
                        't2Avg' => round($sRecs->avg('secondterm'), 1),
                        't3Avg' => $clsT3 ? round($sRecs->avg('total'), 1) : null,
                    ];
                }

                usort($subjectRows, fn($a, $b) => $b['cumAvg'] <=> $a['cumAvg']);

                $spread = ['<40' => 0, '40-49' => 0, '50-59' => 0, '60-69' => 0, '70-79' => 0, '80+' => 0];
                foreach ($studentRows as $sr) {
                    $a = $sr['cumAvg'];
                    if ($a < 40)     $spread['<40']++;
                    elseif ($a < 50) $spread['40-49']++;
                    elseif ($a < 60) $spread['50-59']++;
                    elseif ($a < 70) $spread['60-69']++;
                    elseif ($a < 80) $spread['70-79']++;
                    else             $spread['80+']++;
                }

                $classData[] = [
                    'class'        => $class->name,
                    'slug'         => preg_replace('/[^a-z0-9]+/', '-', strtolower($class->name)),
                    'hasT3'        => $clsT3,
                    'studentCount' => count($studentRows),
                    'classAvg'     => $classAvg,
                    'classAvgT1'   => $classAvgT1,
                    'classAvgT2'   => $classAvgT2,
                    'classAvgT3'   => $classAvgT3,
                    'passRate'     => $passRate,
                    'passedAll'    => $passedAll,
                    'mostImproved' => $mostImproved,
                    'top3'         => $top3,
                    'students'     => $studentRows,
                    'subjects'     => $subjectRows,
                    'isJSS'        => $isJSS,
                    'spread'       => $spread,
                ];
            }
        }

        $totalStudents   = collect($classData)->sum('studentCount');
        $totalClasses    = count($classData);
        $overallAvg      = $totalClasses > 0 ? round(collect($classData)->avg('classAvg'), 1) : 0;
        $overallPassRate = $totalClasses > 0 ? round(collect($classData)->avg('passRate'), 1) : 0;

        return compact(
            'classData', 'hasT1', 'hasT2', 'hasT3', 'canAnalyse',
            'totalStudents', 'totalClasses', 'overallAvg', 'overallPassRate'
        );
    }

    public function cumulativeAnalysis(Request $request)
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $defaultSession = Setting::get('session', '2025/2026');
        $session        = $request->get('session', $defaultSession);

        $allSessions = DB::table('assessment')
            ->whereNotNull('session')
            ->distinct()->pluck('session')
            ->sortDesc()->values();
        if ($allSessions->isEmpty()) {
            $allSessions = collect([$defaultSession]);
        }

        $data = $this->computeCumulativeData($session);

        return view('dashboard.cumulative_analysis', array_merge($data, compact('session', 'allSessions')));
    }

    public function cumulativeAnalysisExport(Request $request)
    {
        if (auth()->user()->status !== 'Admin') abort(403);

        $defaultSession = Setting::get('session', '2025/2026');
        $session        = $request->get('session', $defaultSession);
        $filterClass    = $request->get('class', null);

        $data = $this->computeCumulativeData($session);

        if ($filterClass) {
            $data['classData'] = array_values(
                array_filter($data['classData'], fn($cd) => $cd['class'] === $filterClass)
            );
            $data['totalClasses']    = count($data['classData']);
            $data['totalStudents']   = collect($data['classData'])->sum('studentCount');
            $data['overallAvg']      = count($data['classData']) > 0 ? round(collect($data['classData'])->avg('classAvg'), 1) : 0;
            $data['overallPassRate'] = count($data['classData']) > 0 ? round(collect($data['classData'])->avg('passRate'), 1) : 0;
        }

        $singleClass = $filterClass && count($data['classData']) === 1;

        return view('dashboard.cumulative_analysis_export', array_merge($data, compact(
            'session', 'filterClass', 'singleClass'
        )));
    }

    public function bulkPsycho($class_id)
    {
        $user  = auth()->user();
        $class = Classes::findOrFail($class_id);

        if ($user->status !== 'Admin') {
            $isClassTeacher = DB::table('classteach_user')
                ->where('techears', $user->id)
                ->where('ClassId', $class_id)
                ->exists();
            if (!$isClassTeacher) abort(403);
        }

        $students = Students::where('clas', $class->name)->orderBy('surname')->get();

        $existing = DB::table('psychomotor')
            ->whereIn('studentid', $students->pluck('id'))
            ->get()->keyBy('studentid');

        return view('dashboard.bulkpsycho', [
            'class'    => $class,
            'students' => $students,
            'existing' => $existing,
        ]);
    }

    public function classSubjects($id)
    {
        if (auth()->user()->status !== 'Admin') abort(403);
        $class      = Classes::findOrFail($id);
        $allSubjects = Subjects::orderBy('name')->get();
        $assigned   = DB::table('class_user')
            ->where('class_id', $id)
            ->pluck('subject')
            ->unique()
            ->map(fn($s) => strtolower(trim($s)))
            ->toArray();

        return view('dashboard.classsubjects', [
            'class'       => $class,
            'allSubjects' => $allSubjects,
            'assigned'    => $assigned,
        ]);
    }

    public function saveClassSubjects(Request $request, $id)
    {
        if (auth()->user()->status !== 'Admin') abort(403);
        $class    = Classes::findOrFail($id);
        $selected = collect($request->subjects ?? []);

        // Add newly selected subjects not already in class_user
        foreach ($selected as $subjectName) {
            $exists = DB::table('class_user')
                ->where('class_id', $id)
                ->where('subject', $subjectName)
                ->exists();
            if (!$exists) {
                DB::table('class_user')->insert([
                    'class_id'   => $id,
                    'subject'    => $subjectName,
                    'user_id'    => auth()->id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Remove deselected subjects
        $existing = DB::table('class_user')
            ->where('class_id', $id)
            ->pluck('subject')
            ->unique();

        foreach ($existing as $subjectName) {
            if (!$selected->contains($subjectName)) {
                DB::table('class_user')
                    ->where('class_id', $id)
                    ->where('subject', $subjectName)
                    ->delete();
            }
        }

        return redirect()->route('classubjects', $id)
            ->with('success', 'Subjects updated for ' . $class->name . '.');
    }
}
